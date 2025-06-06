<!DOCTYPE html>
<html>
<head>
    <title>Purchase Order - {{ $purchaseOrder->po_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .company-info { margin-bottom: 30px; }
        .po-info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-end { text-align: right; }
        .footer { margin-top: 50px; }
        .signature { display: inline-block; width: 200px; border-top: 1px solid #000; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>PURCHASE ORDER</h2>
        <h3>No: {{ $purchaseOrder->po_number }}</h3>
    </div>

    <div class="company-info">
        <p>
            <strong>{{ config('app.name') }}</strong><br>
            Jl. Perusahaan No. 123<br>
            Jakarta, Indonesia<br>
            Telp: (021) 12345678
        </p>
    </div>

    <div class="po-info">
        <table>
            <tr>
                <td width="30%"><strong>Kepada:</strong></td>
                <td>
                    {{ $purchaseOrder->vendor->name }}<br>
                    {{ $purchaseOrder->vendor->address }}<br>
                    Telp: {{ $purchaseOrder->vendor->phone }}
                </td>
            </tr>
            <tr>
                <td><strong>Tanggal PO:</strong></td>
                <td>{{ $purchaseOrder->order_date->format('d M Y') }}</td>
            </tr>
            <tr>
                <td><strong>Batas Pengiriman:</strong></td>
                <td>{{ $purchaseOrder->expected_delivery_date->format('d M Y') }}</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchaseOrder->items as $index => $item)
            @php
                $product = \App\Models\Product::find($item['product_id']);
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->name ?? 'Produk tidak ditemukan' }}</td>
                <td>{{ $item['quantity'] }}</td>
                <td>Rp {{ number_format($item['unit_price'], 2) }}</td>
                <td>Rp {{ number_format($item['quantity'] * $item['unit_price'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">Total</th>
                <th>Rp {{ number_format($purchaseOrder->total_amount, 2) }}</th>
            </tr>
        </tfoot>
    </table>

    @if($purchaseOrder->notes)
    <div class="notes">
        <p><strong>Catatan:</strong> {{ $purchaseOrder->notes }}</p>
    </div>
    @endif

    <div class="footer">
        <div style="float: right; text-align: center;">
            <p>Hormat kami,</p>
            <div class="signature"></div>
            <p>{{ $purchaseOrder->user->name }}</p>
        </div>
    </div>
</body>
</html>