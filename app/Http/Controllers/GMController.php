<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequest;
use App\Models\SalesOrder;
use App\Models\Product;
use App\Models\User;
use App\Models\InventoryLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GMController extends Controller
{
    // Dashboard GM
    public function dashboard()
    {
        $pendingPRs = PurchaseRequest::where('status', 'submitted')->count();
        $totalSales = SalesOrder::where('status', 'delivered')->sum('total_amount');
        $inventoryValue = Product::sum(DB::raw('price * stock'));

        return view('pages.gm.dashboard', compact('pendingPRs', 'totalSales', 'inventoryValue'));
    }

    // Daftar Purchase Request yang Perlu Approval
    public function purchaseRequests()
    {
        $requests = PurchaseRequest::with(['salesOrder.customer', 'user'])
            ->where('status', 'submitted')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.gm.purchase_requests', compact('requests'));
    }

    // Approve/Reject Purchase Request
    public function approvePurchaseRequest(Request $request, PurchaseRequest $purchaseRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'notes' => 'nullable|string'
        ]);

        $purchaseRequest->update([
            'status' => $validated['status'],
            'approver_id' => Auth::id(),
            'approved_at' => now(),
            'approval_notes' => $validated['notes']
        ]);

        return back()->with('success', 'Purchase Request telah di' . $validated['status']);
    }

    // Laporan Penjualan
    public function salesReport()
    {
        $sales = SalesOrder::with(['customer', 'items.product'])
            ->where('status', 'delivered')
            ->orderBy('delivery_date', 'desc')
            ->paginate(15);

        return view('pages.gm.sales_report', compact('sales'));
    }

    // Laporan Inventory
    public function inventoryReport()
    {
        $products = Product::with(['salesOrderItems'])
            ->orderBy('stock', 'desc')
            ->paginate(20);

        return view('pages.gm.inventory_report', compact('products'));
    }

    // Add this to your GMController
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

        return view('pages.gm.sales_history', compact('sales', 'salesPersons', 'statuses'));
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

        return view('pages.gm.print_sales_history', compact('sales', 'filters'));
    }
}