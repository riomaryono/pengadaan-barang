<!DOCTYPE html>
<html>
<head>
    <title>Sales Order History Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin-bottom: 5px; }
        .header p { margin: 0; color: #555; }
        .filters { margin-bottom: 20px; }
        .filters p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .footer { margin-top: 30px; font-size: 12px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Sales Order History Report</h1>
        <p>Generated on: {{ date('d M Y H:i:s') }}</p>
    </div>

    <div class="filters">
        <h3>Filters Applied:</h3>
        <p><strong>Sales Person:</strong> {{ $filters['sales_person'] }}</p>
        <p><strong>Status:</strong> {{ $filters['status'] }}</p>
        <p><strong>Date Range:</strong> {{ $filters['date_range'] }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Sales Person</th>
                <th>Status</th>
                <th class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->order_date->format('d/m/Y') }}</td>
                <td>{{ $order->customer->name }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td class="text-right">{{ number_format($order->total_amount, 2) }}</td>
            </tr>
            @endforeach
            @if($sales->count() > 0)
            <tr>
                <td colspan="5" style="text-align: right;"><strong>Total:</strong></td>
                <td class="text-right"><strong>{{ number_format($sales->sum('total_amount'), 2) }}</strong></td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Printed by: {{ Auth::user()->name }}
    </div>

    <script>
        // Auto-print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
                // Optionally close after printing
                // window.close();
            }, 200);
        };
    </script>
</body>
</html>