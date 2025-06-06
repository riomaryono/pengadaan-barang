@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Detail Purchase Order</h3>
                <p class="text-subtitle text-muted">No. PO: {{ $purchaseOrder->po_number }}</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first text-end">
                <a href="{{ route('purchasing.orders.print', $purchaseOrder->id) }}" 
                    class="btn btn-warning" target="_blank">
                    <i class="bi bi-printer"></i> Cetak PO
                </a>
                <a href="{{ route('purchasing.orders') }}" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Informasi PO</h4>
                    <span class="badge bg-{{ 
                        $purchaseOrder->status == 'draft' ? 'secondary' : 
                        ($purchaseOrder->status == 'ordered' ? 'info' : 
                        ($purchaseOrder->status == 'delivered' ? 'success' : 'danger')) 
                    }}">
                        {{ ucfirst($purchaseOrder->status) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Vendor</h6>
                        <p>
                            <strong>{{ $purchaseOrder->vendor->name }}</strong><br>
                            {{ $purchaseOrder->vendor->address }}<br>
                            Telp: {{ $purchaseOrder->vendor->phone }}<br>
                            Email: {{ $purchaseOrder->vendor->email }}
                        </p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h6>Detail PO</h6>
                        <p>
                            <strong>No. PO:</strong> {{ $purchaseOrder->po_number }}<br>
                            <strong>Tanggal PO:</strong> {{ $purchaseOrder->order_date->format('d M Y') }}<br>
                            <strong>Estimasi Tiba:</strong> {{ $purchaseOrder->expected_delivery_date->format('d M Y') }}<br>
                            <strong>Dibuat oleh:</strong> {{ $purchaseOrder->user->name }}
                        </p>
                    </div>
                </div>

                <hr>

                <h5>Items</h5>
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
                <div class="mt-3">
                    <h6>Catatan:</h6>
                    <p>{{ $purchaseOrder->notes }}</p>
                </div>
                @endif
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <span>
                        @if($purchaseOrder->status == 'ordered')
                        <form action="{{ route('purchasing.orders.update-status', $purchaseOrder->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="delivered">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Konfirmasi Barang Diterima
                            </button>
                        </form>
                        @endif
                    </span>
                    <span>
                        <a href="{{ route('purchasing.orders.print', $purchaseOrder->id) }}" 
                            class="btn btn-warning" target="_blank">
                            <i class="bi bi-printer"></i> Cetak PO
                        </a>
                        <a href="{{ route('purchasing.orders') }}" class="btn btn-light">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </span>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection