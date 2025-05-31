@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Buat Surat Jalan</h3>
                    <p class="text-subtitle text-muted">Untuk order #{{ $order->order_number }}</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Informasi Pengiriman</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin_marketing.store_delivery_order', $order->id) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="delivery_date">Tanggal Pengiriman</label>
                                    <input type="date" name="delivery_date" id="delivery_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="driver_name">Nama Driver</label>
                                    <input type="text" name="driver_name" id="driver_name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vehicle_number">Nomor Kendaraan</label>
                                    <input type="text" name="vehicle_number" id="vehicle_number" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h5>Items yang akan dikirim</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Kuantitas</th>
                                    <th>Stock Tersedia</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->product->stock }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <button type="submit" class="btn btn-primary">Buat Surat Jalan</button>
                        <a href="{{ route('admin_marketing.verify_stock') }}" class="btn btn-light">Kembali</a>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection