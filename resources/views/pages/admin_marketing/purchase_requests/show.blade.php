@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Purchase Request #{{ $purchaseRequest->pr_number }}</h3>
                    <p class="text-subtitle text-muted">Detail permintaan pembelian</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title">Informasi Purchase Request</h4>
                        <span class="badge bg-{{ $purchaseRequest->status == 'draft' ? 'secondary' : ($purchaseRequest->status == 'submitted' ? 'info' : ($purchaseRequest->status == 'approved' ? 'success' : ($purchaseRequest->status == 'rejected' ? 'danger' : 'primary'))) }}">
                            {{ ucfirst($purchaseRequest->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Informasi Order</h6>
                            <p>
                                <strong>No. Order:</strong> {{ $purchaseRequest->salesOrder->order_number }}<br>
                                <strong>Customer:</strong> {{ $purchaseRequest->salesOrder->customer->name }}<br>
                                <strong>Tanggal Order:</strong> {{ $purchaseRequest->salesOrder->order_date->format('d M Y') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Informasi Pembuat</h6>
                            <p>
                                <strong>Dibuat oleh:</strong> {{ $purchaseRequest->user->name }}<br>
                                <strong>Tanggal Dibuat:</strong> {{ $purchaseRequest->created_at->format('d M Y') }}<br>
                                <strong>Catatan:</strong> {{ $purchaseRequest->notes ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Produk</th>
                                    <th>Kuantitas Dibutuhkan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($purchaseRequest->items as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item['product_name'] }}</td>
                                    <td>{{ $item['quantity'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('admin_marketing.purchase_requests.index') }}" class="btn btn-light">
                            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection