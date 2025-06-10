<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Purchase Order</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ccc;
            padding-bottom: 10px;
        }
        .header-left img {
            height: 50px;
        }
        .header-right {
            text-align: right;
            color: #008c44;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: center;
        }
        .no-border td {
            border: none;
            padding: 3px 6px;
        }
        .section-title {
            margin-top: 20px;
            font-weight: bold;
        }
        .note-box {
            border: 1px solid #999;
            padding: 10px;
            margin-top: 10px;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .bank-info {
            width: 48%;
            font-size: 11px;
        }
        .signed {
            text-align: center;
        }
        .signed img {
            height: 80px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('purchase.png') }}" alt="Logo" style="width: 100%;">
    </div>

    <table class="no-border">
        <tr>
            <td>Nomor PO:</td>
            <td><div style="border-bottom: 1px solid #1a191979; display: inline-block; width: 100%;">{{ $purchaseOrder->po_number }}</div></td>
            <td>Nama Perusahaan:</td>
            <td><div style="border-bottom: 1px solid #1a191979; display: inline-block; width: 100%;">{{ $purchaseOrder->vendor->name }}</div></td>
        </tr>
        <tr>
            <td>Tanggal PO:</td>
            <td><div style="border-bottom: 1px solid #1a191979; display: inline-block; width: 100%;">{{ $purchaseOrder->order_date->format('d M Y') }}</div></td>
            <td>Alamat:</td>
            <td><div style="border-bottom: 1px solid #1a191979; display: inline-block; width: 100%;">{{ $purchaseOrder->vendor->address }}</div></td>
        </tr>
        <tr>
            <td>Marketing:</td>
            <td><div style="border-bottom: 1px solid #1a191979; display: inline-block; width: 100%;">{{ $purchaseOrder->user->name }}</div></td>
            <td>PIC:</td>
            <td><div style="border-bottom: 1px solid #1a191979; display: inline-block; width: 100%;">{{ $purchaseOrder->vendor->pic_name }}</div></td>
        </tr>
        <tr>
            <td>Nomor Telepon:</td>
            <td><div style="border-bottom: 1px solid #1a191979; display: inline-block; width: 100%;">{{ $purchaseOrder->user->phone }}</div></td>
            <td>Nomor PIC:</td>
            <td><div style="border-bottom: 1px solid #1a191979; display: inline-block; width: 100%;">{{ $purchaseOrder->vendor->pic_phone }}</div></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td ><div style="border-bottom: 1px solid #1a191979; display: inline-block; width: 100%;">{{ $purchaseOrder->user->email }}</div></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Quantity</th>
                <th>Unit</th>
                <th>Harga Satuan</th>
                <th>Total</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchaseOrder->items as $item)
             @php
                $product = \App\Models\Product::find($item['product_id']);
            @endphp
                <tr>
                    <td>1</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $item['quantity'] }} Pcs</td>
                    <td>{{ $item['unit'] ?? 'Pcs' }}</td>
                    <td>Rp {{ number_format($item['unit_price'], 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item['quantity'] * $item['unit_price'], 0, ',', '.') }}</td>
                    <td>{{ $item['note'] ?? '' }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="5" style="text-align: right; font-weight: bold;">Total</td>
                <td colspan="2">Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="note-box">
        <p><strong>Term & Condition</strong></p>
        <p>Harga sudah termasuk PPN 11%<br>
        Franco gudang tangerang<br>
        Payment 2 Weeks After Invoice Received</p>
    </div>

    <div class="signature-section">
        <div class="bank-info">
            <p><strong>Account Bank:</strong><br>
            Bank: PT Bank Central Asia Tbk.<br>
            Nomor A/C: 497 366 9969<br>
            Nama A/C: PT MITRA BANGUNAN ABADI</p>
        </div>
        <div class="bank-info">
            <p><strong>&nbsp;</strong><br>
            Bank: PT Bank Mandiri (Persero) Tbk.<br>
            Nomor A/C: 103 00 258 258 33<br>
            Nama A/C: PT MITRA BANGUNAN ABADI</p>
        </div>

         <div class="">
            <br>
            <br>
        <img src="{{ public_path('stamp.png') }}" alt="Stamp"><br>
        <br>
        <br>
        <strong>(Maria)</strong><br>
        Marketing Sales
    </div>
    </div>
</body>
</html>
