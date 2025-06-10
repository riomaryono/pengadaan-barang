<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequest;
use App\Models\PurchaseOrder;
use App\Models\Vendor;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchasingController extends Controller
{
    // Daftar Purchase Request yang Disetujui
    public function index()
    {
        $requests = PurchaseRequest::with(['salesOrder.customer', 'user'])
            ->where('status', 'approved')
            ->whereDoesntHave('purchaseOrder') // Belum dibuat PO-nya
            ->orderBy('approved_at', 'desc')
            ->paginate(10);

        return view('pages.purchasing.index', compact('requests'));
    }

    // Form Buat Purchase Order
    public function create(PurchaseRequest $purchaseRequest)
    {
        $vendors = Vendor::active()->get();
        $products = Product::whereIn('id', 
            collect($purchaseRequest->items)->pluck('product_id')
        )->get();

        return view('pages.purchasing.create', compact('purchaseRequest', 'vendors', 'products'));
    }

    // Simpan Purchase Order
    public function store(Request $request, PurchaseRequest $purchaseRequest)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'order_date' => 'required|date',
            'expected_delivery_date' => 'required|date|after_or_equal:order_date',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        $totalAmount = collect($validated['items'])->sum(function ($item) {
            return $item['quantity'] * $item['unit_price'];
        });

        $po = PurchaseOrder::create([
            'purchase_request_id' => $purchaseRequest->id,
            'vendor_id' => $validated['vendor_id'],
            'user_id' => Auth::id(),
            'order_date' => $validated['order_date'],
            'expected_delivery_date' => $validated['expected_delivery_date'],
            'items' => $validated['items'],
            'total_amount' => $totalAmount,
            'status' => 'ordered',
            'notes' => $validated['notes']
        ]);

        return redirect()->route('purchasing.orders.show', $po->id)
            ->with('success', 'Purchase Order berhasil dibuat.');
    }

    // Daftar Purchase Order
    public function orders()
    {
        $orders = PurchaseOrder::with(['vendor', 'purchaseRequest.salesOrder'])
            ->orderBy('order_date', 'desc')
            ->paginate(10);

        return view('pages.purchasing.orders', compact('orders'));
    }

    // Detail Purchase Order
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['vendor', 'purchaseRequest.salesOrder.customer', 'user']);
        return view('pages.purchasing.show', compact('purchaseOrder'));
    }

    // Cetak PO (PDF)
    public function print(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['vendor', 'purchaseRequest.salesOrder', 'user']);
        $pdf = \PDF::loadView('pages.purchasing.print', compact('purchaseOrder'));
        return $pdf->stream('PO-' . $purchaseOrder->po_number . '.pdf');
    }

    public function updateStatus(Request $request, PurchaseOrder $purchaseOrder)
    {
        $validated = $request->validate([
            'status' => 'required|in:ordered,shipped,received,cancelled,delivered'
        ]);

        $purchaseOrder->status = $validated['status'];
        $purchaseOrder->save();

        return redirect()->back()->with('success', 'Status Purchase Order berhasil diperbarui.');
    }

}