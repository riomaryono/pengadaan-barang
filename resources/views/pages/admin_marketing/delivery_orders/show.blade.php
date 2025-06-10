@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Surat Jalan #{{ $deliveryOrder->do_number }}</h3>
                    <p class="text-subtitle text-muted">Detail surat jalan</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title">Informasi Pengiriman</h4>
                        <span class="badge bg-{{ $deliveryOrder->status == 'draft' ? 'secondary' : ($deliveryOrder->status == 'processed' ? 'info' : ($deliveryOrder->status == 'shipped' ? 'primary' : 'success')) }}">
                            {{ ucfirst($deliveryOrder->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Informasi Order</h6>
                            <p>
                                <strong>No. Order:</strong> {{ $deliveryOrder->salesOrder->order_number }}<br>
                                <strong>Customer:</strong> {{ $deliveryOrder->salesOrder->customer->name }}<br>
                                <strong>Tanggal Order:</strong> {{ $deliveryOrder->salesOrder->order_date->format('d M Y') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Informasi Pengiriman</h6>
                            <p>
                                <strong>Tanggal Pengiriman:</strong> {{ $deliveryOrder->delivery_date->format('d M Y') }}<br>
                                <strong>Driver:</strong> {{ $deliveryOrder->driver_name }}<br>
                                <strong>No. Kendaraan:</strong> {{ $deliveryOrder->vehicle_number }}
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Produk</th>
                                    <th>Kuantitas</th>
                                    <th>Harga Satuan</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deliveryOrder->items as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item['product_name'] }}</td>
                                    <td>{{ $item['quantity'] }}</td>
                                    <td>{{ number_format($item['unit_price'], 2) }}</td>
                                    <td>{{ number_format($item['quantity'] * $item['unit_price'], 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        @if($deliveryOrder->status == 'processed')
                        <form action="{{ route('admin_marketing.update_order_status', ['order' => $deliveryOrder->salesOrder->id, 'status' => 'shipped']) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-truck"></i> Konfirmasi Pengiriman
                            </button>
                        </form>
                        @endif

                        <a href="{{ route('admin_marketing.delivery_orders.pdf_view', $deliveryOrder->id) }}"
                        class="btn btn-sm btn-primary"
                        target="_blank">
                            Lihat PDF
                        </a>



                        <a href="{{ route('admin_marketing.delivery_orders.index') }}" class="btn btn-light">
                            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection