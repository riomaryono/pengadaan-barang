@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Buat Purchase Request</h3>
                    <p class="text-subtitle text-muted">Untuk order #{{ $order->order_number }}</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Informasi Purchase Request</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin_marketing.store_purchase_request', $order->id) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes">Catatan</label>
                                    <textarea name="notes" id="notes" rows="3" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h5>Items yang perlu dibeli</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Kuantitas Order</th>
                                    <th>Stock Tersedia</th>
                                    <th>Kuantitas Dibutuhkan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                @if($item->product->stock < $item->quantity)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->product->stock }}</td>
                                    <td>{{ $item->quantity - $item->product->stock }}</td>
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>

                        <button type="submit" class="btn btn-primary">Buat Purchase Request</button>
                        <a href="{{ route('admin_marketing.verify_stock') }}" class="btn btn-light">Kembali</a>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection