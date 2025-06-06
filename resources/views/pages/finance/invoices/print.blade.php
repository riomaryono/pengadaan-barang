<!DOCTYPE html>
<html>
<head>
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .company-info { margin-bottom: 30px; }
        .invoice-info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .footer { margin-top: 50px; }
        .signature { display: inline-block; width: 200px; border-top: 1px solid #000; margin-top: 50px; }
        .status-badge {
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>INVOICE</h2>
        <h3>#{{ $invoice->invoice_number }}</h3>
    </div>

    <div class="company-info">
        <p>
            <strong>{{ config('app.name') }}</strong><br>
            Jl. Perusahaan No. 123<br>
            Jakarta, Indonesia<br>
            Telp: (021) 12345678 | Email: finance@company.com
        </p>
    </div>

    <div class="invoice-info">
        <table>
            <tr>
                <td width="30%"><strong>Kepada:</strong></td>
                <td>
                    {{ $invoice->customer->name }}<br>
                    {{ $invoice->customer->address }}<br>
                    Telp: {{ $invoice->customer->phone }} | Email: {{ $invoice->customer->email }}
                </td>
            </tr>
            <tr>
                <td><strong>Tanggal Invoice:</strong></td>
                <td>{{ $invoice->invoice_date->format('d F Y') }}</td>
            </tr>
            <tr>
                <td><strong>Jatuh Tempo:</strong></td>
                <td>{{ $invoice->due_date->format('d F Y') }}</td>
            </tr>
            <tr>
                <td><strong>Status:</strong></td>
                <td>
                    <span class="status-badge" style="background-color: 
                        {{ $invoice->status == 'paid' ? '#28a745' : 
                         ($invoice->status == 'overdue' ? '#dc3545' : '#17a2b8') }}; 
                        color: white;">
                        {{ strtoupper($invoice->status) }}
                    </span>
                </td>
            </tr>
            <tr>
                <td><strong>No. Delivery Order:</strong></td>
                <td>{{ $invoice->deliveryOrder->do_number }}</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Deskripsi</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->deliveryOrder->salesOrder->items as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td class="text-right">Rp {{ number_format($item->unit_price, 2) }}</td>
                <td class="text-right">Rp {{ number_format($item->total_price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-right">Subtotal</th>
                <th class="text-right">Rp {{ number_format($invoice->total_amount, 2) }}</th>
            </tr>
            <tr>
                <th colspan="4" class="text-right">Pajak ({{ number_format($invoice->tax_amount/$invoice->total_amount*100, 2) }}%)</th>
                <th class="text-right">Rp {{ number_format($invoice->tax_amount, 2) }}</th>
            </tr>
            <tr>
                <th colspan="4" class="text-right">Total</th>
                <th class="text-right">Rp {{ number_format($invoice->grand_total, 2) }}</th>
            </tr>
        </tfoot>
    </table>

    @if($invoice->notes)
    <div class="notes">
        <p><strong>Catatan:</strong> {{ $invoice->notes }}</p>
    </div>
    @endif

    <div class="footer">
        <div style="float: right; text-align: center;">
            <p>Hormat kami,</p>
            <div class="signature"></div>
            <p>Finance Department</p>
        </div>
    </div>
</body>
</html>