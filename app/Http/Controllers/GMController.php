<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequest;
use App\Models\SalesOrder;
use App\Models\Product;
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
}