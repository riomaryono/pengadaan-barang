<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use App\Models\InventoryLog;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WarehouseController extends Controller
{
    // Daftar Surat Jalan yang Perlu Diproses
    public function index()
    {
        $deliveryOrders = DeliveryOrder::with(['salesOrder.customer', 'salesOrder.items.product'])
            ->whereIn('warehouse_status', ['pending', 'prepared']) // menampilkan pending dan prepared
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.warehouse.index', compact('deliveryOrders'));
    }

    // Konfirmasi Penyerahan Barang ke Customer
    public function deliverToCustomer(DeliveryOrder $deliveryOrder)
    {
        // Pastikan status sebelumnya adalah 'shipped'
        if ($deliveryOrder->warehouse_status !== 'prepared') {
            return back()->with('error', 'Barang belum dikirim, tidak dapat ditandai sebagai delivered.');
        }

        $deliveryOrder->warehouse_status = 'delivered';
        $deliveryOrder->delivered_at = now(); // pastikan kolom ini ada di tabel delivery_orders
        $deliveryOrder->save();

        return back()->with('success', 'Barang berhasil diserahkan ke customer.');
    }


    // Input Barang Masuk (Purchase Request -> Gudang)
    public function createIncoming()
    {
        $products = Product::all();
        return view('pages.warehouse.incoming.create', compact('products'));
    }

    public function storeIncoming(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reference_type' => 'nullable|string',
            'reference_id' => 'nullable|integer',
            'notes' => 'nullable|string'
        ]);

        DB::transaction(function () use ($validated) {
            // Update stok produk
            $product = Product::find($validated['product_id']);
            $product->stock += $validated['quantity'];
            $product->save();

            // Catat log inventory
            InventoryLog::create([
                'product_id' => $validated['product_id'],
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $validated['quantity'],
                'reference_type' => $validated['reference_type'],
                'reference_id' => $validated['reference_id'],
                'notes' => $validated['notes']
            ]);
        });

        return redirect()->route('warehouse.index')
            ->with('success', 'Barang masuk berhasil dicatat.');
    }

    // Proses Penyiapan Barang (Surat Jalan)
    public function prepareDelivery(DeliveryOrder $deliveryOrder)
    {
        DB::transaction(function () use ($deliveryOrder) {
            // Update status DO
            $deliveryOrder->warehouse_status = 'prepared';
            $deliveryOrder->prepared_at = now();
            $deliveryOrder->save();

            // Catat pengurangan stok
            foreach ($deliveryOrder->items as $item) {
                $product = Product::find($item['product_id']);
                $product->stock -= $item['quantity'];
                $product->save();

                InventoryLog::create([
                    'product_id' => $item['product_id'],
                    'user_id' => Auth::id(),
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'reference_type' => 'delivery_order',
                    'reference_id' => $deliveryOrder->id,
                    'notes' => 'Pengiriman ' . $deliveryOrder->do_number
                ]);
            }
        });

        return back()->with('success', 'Barang berhasil disiapkan.');
    }

    // Konfirmasi Pengiriman Barang
    public function shipDelivery(DeliveryOrder $deliveryOrder)
    {
        $deliveryOrder->warehouse_status = 'shipped';
        $deliveryOrder->shipped_at = now();
        $deliveryOrder->save();

        return back()->with('success', 'Status pengiriman berhasil diperbarui.');
    }

    // Riwayat Inventory
    public function inventoryLogs()
    {
        $logs = InventoryLog::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('pages.warehouse.logs', compact('logs'));
    }
}