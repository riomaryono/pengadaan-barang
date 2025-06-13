<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Order</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
       .header {
            display: flex;
            justify-content: center; /* Tengah secara horizontal */
            align-items: center;      /* Tengah secara vertikal */
            border-bottom: 2px solid #ccc;
            padding: 10px 0;
        }

        .logo img {
            height: 100px;
            width: 500%; /* Biarkan lebarnya menyesuaikan gambar */
            max-width: 100%; /* Responsive */
        }

        .title {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #008c44;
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
        .signature {
            display: flex;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="{{ public_path('image.png') }}" alt="Logo">
        </div>
        <div class="title">Sales Order</div>
    </div>

    <table class="no-border">
        <tr>
            <td>Nomor SO:</td>
            <td>{{ 'SO-' . str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
            <td>Nama Customer:</td>
            <td>{{ $order->customer->name }}</td>
        </tr>
        <tr>
            <td>Tanggal Order:</td>
            <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
            <td>Alamat:</td>
            <td>{{ $order->customer->address }}</td>
        </tr>
        <tr>
            <td>Nama Sales:</td>
            <td>{{ $order->user->name }}</td>
            <td>Status:</td>
            <td>{{ ucfirst($order->status) }}</td>
        </tr>
    </table>

    <h4 style="margin-top: 20px;">Detail Produk</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga Satuan</th>
                <th>Qty</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->total_price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" style="text-align: right;"><strong>Total</strong></td>
                <td><strong>{{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    @if($order->notes)
        <div class="note-box">
            <strong>Catatan:</strong> <br>
            {{ $order->notes }}
        </div>
    @endif

    <div class="signature-section">
        <div class="signature">
            <p>Sales</p><br><br><br>
            <p>( {{ $order->user->name }} )</p>
        </div>
        <div class="signature">
            <p>Customer</p><br><br><br>
            <p>( {{ $order->customer->name }} )</p>
        </div>
    </div>
</body>
</html>
