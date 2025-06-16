<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use App\Models\PurchaseRequest;
use App\Models\DeliveryOrder;
use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\User;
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
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1'
        ]);

        $items = [];
        foreach ($request->items as $itemData) {
            $product = Product::findOrFail($itemData['product_id']);
            
            // Validasi stock
            if ($product->stock < $itemData['quantity']) {
                return back()->withErrors([
                    'items' => 'Kuantitas untuk produk '.$product->name.' melebihi stock tersedia'
                ])->withInput();
            }

            $items[] = [
                'product_id' => $product->id,
                'product_code' => $product->code,
                'product_name' => $product->name,
                'quantity' => $itemData['quantity'], // Menggunakan quantity dari form
                'unit_price' => $product->price, // Atau ambil dari order item jika perlu
            ];
            
            // Update stock
            $product->stock -= $itemData['quantity'];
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
        // Hitung total amount dari items delivery order
        $totalAmount = collect($deliveryOrder->items)->sum(function ($item) {
            return $item['quantity'] * $item['unit_price'];
        });

        // Update sales order
        $order->total_amount = $totalAmount;
      $totalQuantity = collect($deliveryOrder->items)->sum('quantity');

// Pilih salah satu:
$order->items()->update(['quantity' => $totalQuantity]); // Lebih cepat
// ATAU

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
                    'product_code' => $item->product_code,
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

    public function salesHistory(Request $request)
    {
        // Get all sales persons for filter dropdown
        $salesPersons = User::whereHas('salesOrders')->pluck('name', 'id');
        
        // Get all possible statuses for filter dropdown
        $statuses = [
            'pending' => 'Pending',
            'processing' => 'Processing',
            'delivered' => 'Delivered',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled'
        ];

        // Start building the query
        $query = SalesOrder::with(['customer', 'user', 'items.product'])
            ->orderBy('order_date', 'desc');

        // Apply filters if they exist in the request
        if ($request->filled('sales_person')) {
            $query->where('user_id', $request->sales_person);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('order_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('order_date', '<=', $request->end_date);
        }

        $sales = $query->paginate(15);

        return view('pages.admin_marketing.sales_history', compact('sales', 'salesPersons', 'statuses'));
    }

    public function printSalesHistory(Request $request)
    {
        // Get all possible statuses for the header
        $statuses = [
            'pending' => 'Pending',
            'processing' => 'Processing',
            'delivered' => 'Delivered',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled'
        ];

        // Start building the query (same as salesHistory method)
        $query = SalesOrder::with(['customer', 'user', 'items.product'])
            ->orderBy('order_date', 'desc');

        // Apply filters (same as salesHistory method)
        if ($request->filled('sales_person')) {
            $query->where('user_id', $request->sales_person);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('order_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('order_date', '<=', $request->end_date);
        }

        // Get all results (no pagination for printing)
        $sales = $query->get();
        
        // Get filter values for the report header
        $filters = [
            'sales_person' => $request->sales_person ? User::find($request->sales_person)->name : 'All',
            'status' => $request->status ? $statuses[$request->status] : 'All',
            'date_range' => ($request->start_date && $request->end_date) 
                ? date('d M Y', strtotime($request->start_date)).' - '.date('d M Y', strtotime($request->end_date))
                : 'All Dates'
        ];

        return view('pages.admin_marketing.print_sales_history', compact('sales', 'filters'));
    }

}