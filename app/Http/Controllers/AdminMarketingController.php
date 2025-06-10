<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use App\Models\PurchaseRequest;
use App\Models\DeliveryOrder;
use App\Models\InventoryLog;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PDF;

class AdminMarketingController extends Controller
{
    // Verifikasi dan Cek Stock Barang
    public function verifyStock()
    {
        $pendingOrders = SalesOrder::with(['customer', 'items.product'])
            ->where('status', 'submitted')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.admin_marketing.verify_stock', compact('pendingOrders'));
    }

    // Proses Verifikasi Stock
    public function processVerification(Request $request, SalesOrder $order)
    {
        $order->load('items.product');
        
        $allAvailable = true;
        foreach ($order->items as $item) {
            if ($item->product->stock < $item->quantity) {
                $allAvailable = false;
                break;
            }
        }

        if ($allAvailable) {
            return redirect()->route('admin_marketing.create_delivery_order', $order->id);
        } else {
            return redirect()->route('admin_marketing.create_purchase_request', $order->id);
        }
    }

    // Buat Surat Jalan
    public function createDeliveryOrder(SalesOrder $order)
    {
        $order->load(['customer', 'items.product']);
        return view('pages.admin_marketing.delivery_orders.create', compact('order'));
    }

    public function storeDeliveryOrder(Request $request, SalesOrder $order)
    {
        $validated = $request->validate([
            'delivery_date' => 'required|date',
            'driver_name' => 'required|string|max:255',
            'vehicle_number' => 'required|string|max:20',
        ]);

        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
            ];
            
            // Update stock
            $product = Product::find($item->product_id);
            $product->stock -= $item->quantity;
            $product->save();
        }

        $deliveryOrder = new DeliveryOrder();
        $deliveryOrder->sales_order_id = $order->id;
        $deliveryOrder->user_id = Auth::id();
        $deliveryOrder->delivery_date = $validated['delivery_date'];
        $deliveryOrder->driver_name = $validated['driver_name'];
        $deliveryOrder->vehicle_number = $validated['vehicle_number'];
        $deliveryOrder->items = $items;
        $deliveryOrder->status = 'processed';
        $deliveryOrder->save();

        // Update status sales order
        $order->status = 'processing';
        $order->save();

        return redirect()->route('admin_marketing.delivery_orders.show', $deliveryOrder->id)
            ->with('success', 'Surat Jalan berhasil dibuat.');
    }

    // Input Purchase Request
    public function createPurchaseRequest(SalesOrder $order)
    {
        $order->load(['customer', 'items.product']);
        return view('pages.admin_marketing.purchase_requests.create', compact('order'));
    }

    public function storePurchaseRequest(Request $request, SalesOrder $order)
    {
        $items = [];
        foreach ($order->items as $item) {
            if ($item->product->stock < $item->quantity) {
                $items[] = [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity - $item->product->stock,
                    'unit_price' => $item->unit_price,
                ];
            }
        }

        $purchaseRequest = new PurchaseRequest();
        $purchaseRequest->sales_order_id = $order->id;
        $purchaseRequest->user_id = Auth::id();
        $purchaseRequest->items = $items;
        $purchaseRequest->status = 'submitted';
        $purchaseRequest->notes = $request->input('notes');
        $purchaseRequest->save();

        // Update status sales order
        $order->status = 'waiting_for_stock';
        $order->save();

        return redirect()->route('admin_marketing.purchase_requests.show', $purchaseRequest->id)
            ->with('success', 'Purchase Request berhasil dibuat.');
    }

    // Terima Notifikasi Barang Masuk
    public function incomingProducts()
    {
        $purchaseRequests = PurchaseRequest::with(['salesOrder.customer'])
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.admin_marketing.incoming_products', compact('purchaseRequests'));
    }

    public function processIncomingProducts(Request $request, PurchaseRequest $purchaseRequest)
    {
        foreach ($purchaseRequest->items as $item) {
            $product = Product::find($item['product_id']);
            $product->stock += $item['quantity'];
            $product->save();

            // Tambahkan log inventory
            InventoryLog::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(), // User yang sedang login (misalnya admin gudang)
                'type' => 'in', // Menandakan barang masuk
                'quantity' => $item['quantity'],
                'reference_type' => 'purchase_request',
                'reference_id' => $purchaseRequest->id,
                'notes' => 'Barang masuk dari Purchase Request #' . $purchaseRequest->id,
            ]);
        }

        $purchaseRequest->status = 'processed';
        $purchaseRequest->save();

        // Cek apakah sales order sudah bisa diproses
        $salesOrder = $purchaseRequest->salesOrder;
        $allItemsAvailable = true;

        foreach ($salesOrder->items as $item) {
            if ($item->product->stock < $item->quantity) {
                $allItemsAvailable = false;
                break;
            }
        }

        if ($allItemsAvailable) {
            $salesOrder->status = 'submitted';
            $salesOrder->save();
        }

        return redirect()->route('admin_marketing.verify_stock')
            ->with('success', 'Stok barang berhasil diupdate dan log inventory dicatat.');
    }

    // Update Status Order
   public function updateOrderStatus(SalesOrder $order, $status)
{
    $validStatuses = ['processing', 'shipped', 'delivered', 'cancelled'];
    
    if (!in_array($status, $validStatuses)) {
        return back()->with('error', 'Status tidak valid.');
    }

    // Mulai transaction untuk memastikan konsistensi data
    DB::beginTransaction();

    try {
        // Update status SalesOrder
        $order->status = $status;
        $order->save();

        // Update status DeliveryOrder yang terkait jika ada
        if ($order->deliveryOrder) {
            $deliveryStatus = match($status) {
                'processing' => 'processed',
                'shipped' => 'shipped',
                'delivered' => 'delivered',
                'cancelled' => 'cancelled',
                default => $order->deliveryOrder->status
            };

            $order->deliveryOrder->status = $deliveryStatus;
            $order->deliveryOrder->save();
        }

        DB::commit();

        return back()->with('success', 'Status order dan surat jalan berhasil diupdate.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Gagal mengupdate status: ' . $e->getMessage());
    }
}

    // List Purchase Requests
    public function purchaseRequests()
    {
        $purchaseRequests = PurchaseRequest::with(['salesOrder.customer', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.admin_marketing.purchase_requests.index', compact('purchaseRequests'));
    }

    // List Delivery Orders
    public function deliveryOrders()
    {
        $deliveryOrders = DeliveryOrder::with(['salesOrder.customer', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.admin_marketing.delivery_orders.index', compact('deliveryOrders'));
    }

    // Show Purchase Request
    public function showPurchaseRequest(PurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->load(['salesOrder.customer', 'user']);
        return view('pages.admin_marketing.purchase_requests.show', compact('purchaseRequest'));
    }

    // Show Delivery Order
    public function showDeliveryOrder(DeliveryOrder $deliveryOrder)
    {
        $deliveryOrder->load(['salesOrder.customer', 'user']);
        return view('pages.admin_marketing.delivery_orders.show', compact('deliveryOrder'));
    }



    public function showDeliveryOrderPdf(DeliveryOrder $deliveryOrder)
    {
        $deliveryOrder->load(['salesOrder.customer', 'user']);

        $pdf = PDF::loadView('pages.admin_marketing.delivery_orders.pdf', compact('deliveryOrder'));

        // Tampilkan inline di browser
        return $pdf->stream('Surat_Jalan_' . $deliveryOrder->do_number . '.pdf');
    }

}