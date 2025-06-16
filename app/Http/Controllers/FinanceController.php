<?php

namespace App\Http\Controllers;
use App\Models\DeliveryOrder;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class FinanceController extends Controller
{
    public function deliveryOrders()
    {
        $deliveryOrders = DeliveryOrder::with(['salesOrder.customer'])
            ->whereDoesntHave('invoice') 
            ->where('warehouse_status', 'delivered') 
            ->orderBy('delivery_date', 'desc')
            ->paginate(10);

        return view('pages.finance.delivery_orders.index', compact('deliveryOrders'));
    }

    // Proses Penerimaan Surat Jalan dan Buat Invoice
    public function acceptDeliveryOrder(DeliveryOrder $deliveryOrder)
    {
        // Validasi apakah DO sudah memiliki invoice
        if ($deliveryOrder->invoice) {
            return redirect()->route('finance.invoices.show', $deliveryOrder->invoice)
                ->with('warning', 'Invoice untuk DO ini sudah ada');
        }

        // Auto-generate invoice data
        $invoiceData = [
            'delivery_order_id' => $deliveryOrder->id,
            'customer_id' => $deliveryOrder->salesOrder->customer_id,
            'invoice_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'), // Jatuh tempo 30 hari
            'total_amount' => $deliveryOrder->salesOrder->total_amount,
            'tax_amount' => 0, // Default pajak 0, bisa diubah di form
            'grand_total' => $deliveryOrder->salesOrder->total_amount,
            'status' => 'draft'
        ];

        return view('pages.finance.invoices.create', [
            'deliveryOrder' => $deliveryOrder,
            'invoiceData' => $invoiceData
        ]);
    }

    // Simpan Invoice (Tetap sama)
    public function storeInvoice(Request $request, DeliveryOrder $deliveryOrder)
    {
        $validated = $request->validate([
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'tax_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        $invoice = Invoice::create([
            'delivery_order_id' => $deliveryOrder->id,
            'customer_id' => $deliveryOrder->salesOrder->customer_id,
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'],
            'total_amount' => $deliveryOrder->salesOrder->total_amount,
            'tax_amount' => $validated['tax_amount'],
            'grand_total' => $deliveryOrder->salesOrder->total_amount + $validated['tax_amount'],
            'notes' => $validated['notes'],
            'status' => 'sent'
        ]);

        // Update status sales order
        $deliveryOrder->salesOrder->update([
            'status' => SalesOrder::STATUS_COMPLETED,
        ]);



        return redirect()->route('finance.invoices.show', $invoice->id)
            ->with('success', 'Invoice berhasil dibuat');
    }

    public function showInvoice($invoiceId)
    {
        $invoice = Invoice::with(['deliveryOrder.salesOrder.customer', 'payments'])
            ->findOrFail($invoiceId);

        return view('pages.finance.invoices.show', compact('invoice'));
    }

    public function allInvoices(Request $request)
    {
        // Get all customers for filter dropdown
        $customers = Customer::orderBy('name')->pluck('name', 'id');
        
        // Status options
        $statuses = [
            'draft' => 'Draft',
            'sent' => 'Sent',
            'paid' => 'Paid',
            'overdue' => 'Overdue',
            'cancelled' => 'Cancelled'
        ];

        // Start building the query
        $query = Invoice::with(['deliveryOrder.salesOrder.customer', 'customer'])
            ->orderBy('invoice_date', 'desc');

        // Apply filters
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('invoice_number')) {
            $query->where('invoice_number', 'like', '%'.$request->invoice_number.'%');
        }

        if ($request->filled('start_date')) {
            $query->whereDate('invoice_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('invoice_date', '<=', $request->end_date);
        }

        if ($request->filled('due_start_date')) {
            $query->whereDate('due_date', '>=', $request->due_start_date);
        }

        if ($request->filled('due_end_date')) {
            $query->whereDate('due_date', '<=', $request->due_end_date);
        }

        $invoices = $query->paginate(10);

        return view('pages.finance.invoices.index', compact('invoices', 'customers', 'statuses'));
    }

    public function printInvoice($invoiceId)
    {
        $invoice = Invoice::with(['deliveryOrder.salesOrder.customer', 'payments'])->findOrFail($invoiceId);

        $pdf = PDF::loadView('pages.finance.invoices.print', compact('invoice'));

        // Untuk menampilkan PDF langsung di browser
        return $pdf->stream('Invoice-' . $invoice->invoice_number . '.pdf');

        // Jika kamu ingin download:
        // return $pdf->download('Invoice-' . $invoice->invoice_number . '.pdf');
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

        return view('pages.finance.sales_history', compact('sales', 'salesPersons', 'statuses'));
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

        return view('pages.finance.print_sales_history', compact('sales', 'filters'));
    }

}