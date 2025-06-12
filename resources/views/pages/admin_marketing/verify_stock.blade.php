@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Verifikasi Stock</h3>
                    <p class="text-subtitle text-muted">Daftar order yang perlu diverifikasi stoknya</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Order Pending</h4>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Nama Sales</th>
                                <th>Customer</th>
                                <th>Tanggal Order</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingOrders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td>{{ $order->customer->name }}</td>
                                <td>{{ $order->order_date->format('d M Y') }}</td>
                                <td>
                                    <ul>
                                        @foreach($order->items as $item)
                                        <li>
                                            {{ $item->product->name }} ({{ $item->quantity }})
                                            @if($item->product->stock < $item->quantity)
                                                <span class="badge bg-danger">Stock kurang: {{ $item->product->stock }}</span>
                                            @else
                                                <span class="badge bg-success">Stock cukup</span>
                                            @endif
                                        </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <a href="{{ route('admin_marketing.process_verification', $order->id) }}" class="btn btn-sm btn-primary">
                                        Proses Verifikasi
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $pendingOrders->links() }}
                </div>
            </div>
        </section>
    </div>
@endsection