<!DOCTYPE html>
<html>
<head>
    <title>Surat Jalan - {{ $deliveryOrder->do_number }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header, .footer { text-align: center; }
        .title { font-weight: bold; font-size: 18px; margin-top: 10px; }
        .info-table td { padding: 3px; vertical-align: top; }
        table.border, .border td, .border th {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
            padding: 5px;
        }
        .signature-box {
            border: 1px solid black;
            width: 100px;
            height: 80px;
            text-align: center;
            padding: 3px;
        }
        .signatures td {
            vertical-align: top;
            text-align: center;
            font-size: 11px;
        }
        .underline { text-decoration: underline; }
        .mt-2 { margin-top: 10px; }
        .logo { float: left; width: 80px; }
        .company-info { margin-left: 100px; }
    </style>
</head>
<body>

{{-- Header --}}
<div class="header">
   
       <img src="{{ public_path('header.png') }}" alt="Logo" style="width: 100%;">

</div>

<br>


<div style="text-align: center;">
    <div class="title">SURAT JALAN</div>
</div>

<br>
<br>


{{-- Info atas --}}
<table class="info-table" width="100%">
    <tr>
        <td width="50%">
            <strong>No. Surat Jalan:</strong> {{ $deliveryOrder->do_number }}<br>
            <strong>Tanggal:</strong> {{ $deliveryOrder->delivery_date->format('d-m-Y') }}<br>
            <strong>No. PO:</strong> {{ $deliveryOrder->salesOrder->order_number ?? '-' }}<br>
            <strong>Marketing:</strong> {{ $deliveryOrder->user->name ?? '-' }}<br>
            <strong>Pengiriman:</strong> Delivery<br>
        </td>
        <td>
            <strong>Customer:</strong> {{ $deliveryOrder->salesOrder->customer->name }}<br>
            <strong>Alamat:</strong> {{ $deliveryOrder->salesOrder->customer->address ?? '-' }}<br>
            <strong>Up:</strong> {{ $deliveryOrder->salesOrder->customer->contact_person ?? '-' }}<br>
            <strong>No. Telp:</strong> {{ $deliveryOrder->salesOrder->customer->phone ?? '-' }}<br>
        </td>
    </tr>
</table>

{{-- Tabel item --}}
<table class="border mt-2" width="100%">
    <thead>
        <tr>
            <th>S/N</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Qty</th>
            <th>Uom</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($deliveryOrder->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item['product_code'] ?? '-' }}</td>
                <td>{{ $item['product_name'] }}</td>
                <td>{{ $item['quantity'] }}</td>
                <td>{{ $item['unit'] ?? 'Pcs' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- Tanda tangan --}}
<table width="100%" class="mt-2 signatures">
    <tr>
        <td>
            <div class="signature-box">
                <strong><u>Diserahkan</u></strong><br><em>PIC Inventory</em><br><br><br><br>Nama Jelas
            </div>
        </td>
        <td>
            <div class="signature-box">
                <strong><u>Diketahui</u></strong><br><em>Kepala Gudang</em><br><br><br>Aji<br>Nama Jelas
            </div>
        </td>
        <td>
            <div class="signature-box">
                <strong><u>Pengemudi</u></strong><br><br><br><br>{{ $deliveryOrder->driver_name }}<br>Nama Jelas
            </div>
        </td>
        <td>
            <div class="signature-box">
                <strong><u>Security</u></strong><br><br><br><br>Hendra<br>Nama Jelas
            </div>
        </td>
        <td>
            <div class="signature-box">
                <strong><u>Disetujui</u></strong><br><br><br><br>Mario<br>Nama Jelas
            </div>
        </td>
        <td>
            <div class="signature-box">
                <strong><u>Diterima oleh</u></strong><br><br><br><br><br>Nama Jelas
            </div>
        </td>
    </tr>
</table>

</body>
</html>
