<?php

namespace App\Http\Controllers;
use App\Models\DeliveryOrder;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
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

    public function allInvoices()
    {
        $invoices = Invoice::with(['deliveryOrder.salesOrder.customer'])
            ->orderBy('invoice_date', 'desc')
            ->paginate(10);

        return view('pages.finance.invoices.index', compact('invoices'));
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

}