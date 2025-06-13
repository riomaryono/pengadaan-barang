<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class SalesOrderController extends Controller
{

    

    public function print(SalesOrder $order)
    {
        if ($order->user_id != Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $order->load(['customer', 'user', 'items.product']);

        $pdf = Pdf::loadView('pdf.sales_order', compact('order'));
        return $pdf->stream('sales_order_' . $order->id . '.pdf');
    }

    public function index()
    {
        $query = SalesOrder::with(['customer', 'user'])->orderBy('created_at', 'desc');

        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $salesOrders = $query->paginate(10);

        return view('pages.sales.orders.index', compact('salesOrders'));
    }

    public function create()
    {
        $customers = Customer::active()->get();
        $products = Product::active()->get();

        return view('pages.sales.orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:order_date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        $order = new SalesOrder();
        $order->customer_id = $validated['customer_id'];
        $order->user_id = Auth::id();
        $order->order_date = $validated['order_date'];
        $order->delivery_date = $validated['delivery_date'];
        $order->status = 'draft';
        $order->notes = $validated['notes'];
        $order->total_amount = 0;

        $order->save();

        $totalAmount = 0;

        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);
            $itemTotal = $product->price * $item['quantity'];

            $orderItem = new SalesOrderItem();
            $orderItem->sales_order_id = $order->id;
            $orderItem->product_id = $product->id;
            $orderItem->quantity = $item['quantity'];
            $orderItem->unit_price = $product->price;
            $orderItem->total_price = $itemTotal;
            $orderItem->save();

            $totalAmount += $itemTotal;
        }

        $order->total_amount = $totalAmount;
        $order->save();

        return redirect()->route('sales.orders.show', $order->id)
            ->with('success', 'Sales order created successfully.');
    }

    public function show(SalesOrder $order)
    {
        if ($order->user_id != Auth::id()) {
            abort(403);
        }

        $order->load(['customer', 'user', 'items.product']);

        return view('pages.sales.orders.show', compact('order'));
    }

    public function edit(SalesOrder $order)
    {
        if ($order->user_id != Auth::id() || $order->status != 'draft') {
            abort(403);
        }

        $customers = Customer::active()->get();
        $products = Product::active()->get();
        $order->load('items');

        return view('pages.sales.orders.edit', compact('order', 'customers', 'products'));
    }

    public function update(Request $request, SalesOrder $order)
    {
        if ($order->user_id != Auth::id() || $order->status != 'draft') {
            abort(403);
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'delivery_date' => 'nullable|date|after_or_equal:order_date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        $order->customer_id = $validated['customer_id'];
        $order->order_date = $validated['order_date'];
        $order->delivery_date = $validated['delivery_date'];
        $order->notes = $validated['notes'];
        $order->total_amount = 0;

        // Delete existing items
        $order->items()->delete();

        $totalAmount = 0;

        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);
            $itemTotal = $product->price * $item['quantity'];

            $orderItem = new SalesOrderItem();
            $orderItem->sales_order_id = $order->id;
            $orderItem->product_id = $product->id;
            $orderItem->quantity = $item['quantity'];
            $orderItem->unit_price = $product->price;
            $orderItem->total_price = $itemTotal;
            $orderItem->save();

            $totalAmount += $itemTotal;
        }

        $order->total_amount = $totalAmount;
        $order->save();

        return redirect()->route('sales.orders.show', $order->id)
            ->with('success', 'Sales order updated successfully.');
    }

    public function submit(SalesOrder $order)
    {
        if ($order->user_id != Auth::id() || $order->status != 'draft') {
            abort(403);
        }

        $order->status = 'submitted';
        $order->save();

        return redirect()->route('sales.orders.show', $order->id)
            ->with('success', 'Sales order submitted successfully.');
    }

    public function cancel(SalesOrder $order)
    {
        if ($order->user_id != Auth::id() || !in_array($order->status, ['draft', 'submitted'])) {
            abort(403);
        }

        $order->status = 'cancelled';
        $order->save();

        return redirect()->route('sales.orders.show', $order->id)
            ->with('success', 'Sales order cancelled successfully.');
    }
}