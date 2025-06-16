<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
        }
        .header, .footer {
            width: 100%;
            text-align: center;
        }
        .company-info {
            text-align: center;
            margin-bottom: 10px;
        }
        .invoice-title {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 10px;
        }
        .details, .items, .totals {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .details td, .items th, .items td, .totals td {
            border: 1px solid #000;
            padding: 5px;
        }
        .no-border {
            border: none;
        }
        .totals td {
            text-align: right;
        }
        .signature {
            margin-top: 30px;
            width: 100%;
        }
        .signature td {
            text-align: center;
        }
        .say {
            margin-top: 10px;
            font-style: italic;
        }
    </style>
</head>
<body>

    {{-- HEADER BUATAN SENDIRI, DIBUAT DI CONTROLLER --}}
    <div class="company-info">
       <img src="{{ public_path('header.png') }}" alt="Logo" style="width: 100%;">
       <br>
<br>
        <div class="invoice-title">INVOICE</div>
        <br>
        <br>
    </div>

    <table class="details">
        <tr>
            <td colspan="2"><strong>CUSTOMER</strong>: {{ $invoice->customer->name }}</td>
            <td><strong>INVOICE NO.</strong>: {{ $invoice->invoice_number }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>NPWP</strong>: {{ $invoice->customer->npwp ?? '-' }}</td>
            <td><strong>DATE</strong>: {{ $invoice->invoice_date->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>NO. PO</strong>: {{ $invoice->deliveryOrder->salesOrder->order_number ?? '-' }}</td>
            <td><strong>SALESMAN</strong>: {{ $invoice->deliveryOrder->salesOrder->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>ALAMAT</strong>: {{ $invoice->customer->address }}</td>
            <td><strong>PHONE</strong>: {{ $invoice->customer->phone ?? '-' }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>S/N</th>
                <th>Model/Description</th>
                <th>QTY</th>
                <th>Unit Price (Rp)</th>
                <th>Total Price (Rp)</th>
                <th>Kode</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->deliveryOrder->items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['product_name'] ?? '-' }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ number_format($item['unit_price'], 0, ',', '.') }}</td>
                    <td>{{ number_format($item['quantity'] * $item['unit_price'], 0, ',', '.') }}</td>
                    <td>{{ $item['product_code'] ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td class="no-border" colspan="5">Sub Total (Rp)</td>
            <td colspan="2">{{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="no-border" colspan="5">DPP (Dasar Pengenaan Pajak)</td>
            <td colspan="2">{{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="no-border" colspan="5">PPN</td>
            <td colspan="2">{{ number_format($invoice->tax_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="no-border" colspan="5"><strong>Total Amount</strong></td>
            <td colspan="2"><strong>{{ number_format($invoice->grand_total, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <table class="signature">
        <tr>
            <td>Bank : PT. Bank Central Asia, Tbk<br>Account : 497 366 9969 <br>Account Name : PT MITRA BANGUNAN ABADI </td>
            <td colspan="2" style="">Hormat Kami,<br>PT. Mitra Bangunan Abadi<br>Disetujui Oleh</td>

        </tr>
        <tr>
            <td>Bank : PT. Bank Mandiri, Tbk<br>Account : 103 00 258 258 33 <br>Account Name : PT MITRA BANGUNAN ABADI</td>
            <td style="padding-top: 50px;">
                ( Natalia )<br>Finance
            </td>
            <td style="padding-top: 50px;">
                ( Lin Wudang )<br>General Manager
            </td>
        </tr>
    </table>

</body>
</html>
