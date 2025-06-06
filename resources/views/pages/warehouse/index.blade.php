@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Daftar Surat Jalan</h3>
                <p class="text-subtitle text-muted">Persiapan pengiriman barang</p>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Surat Jalan Pending</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No. DO</th>
                            <th>Customer</th>
                            <th>Tanggal</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($deliveryOrders as $do)
                        <tr>
                            <td>{{ $do->do_number }}</td>
                            <td>{{ $do->salesOrder->customer->name }}</td>
                            <td>{{ $do->delivery_date->format('d M Y') }}</td>
                            <td>
                                <ul>
                                    @foreach($do->items as $item)
                                    <li>{{ $item['product_name'] }} ({{ $item['quantity'] }})</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                            @php
                                $status = $do->warehouse_status;
                                $badgeColors = [
                                    'pending' => 'bg-warning',
                                    'prepared' => 'bg-info',
                                    'shipped' => 'bg-primary',
                                    'delivered' => 'bg-success',
                                ];
                                $labels = [
                                    'pending' => 'Pending',
                                    'prepared' => 'Prepared',
                                    'shipped' => 'Shipped',
                                    'delivered' => 'Delivered',
                                ];
                            @endphp

                            <span class="badge {{ $badgeColors[$status] ?? 'bg-secondary' }}">
                                {{ $labels[$status] ?? ucfirst($status) }}
                            </span>
                            </td>
                            <td>
                                @if ($do->warehouse_status == 'pending')
                                    <form action="{{ route('warehouse.prepare', $do->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="bi bi-check-circle"></i> Siapkan Barang
                                        </button>
                                    </form>
                                @elseif ($do->warehouse_status == 'prepared')
                                    <form action="{{ route('warehouse.deliver', $do->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-truck"></i> Serahkan ke Customer
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $deliveryOrders->links() }}
            </div>
        </div>
    </section>
</div>
@endsection