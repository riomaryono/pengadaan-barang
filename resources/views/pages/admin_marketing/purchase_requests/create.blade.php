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
                        
                        <!-- Customer Information Section -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Informasi Customer</h5>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <strong>Nama:</strong> {{ $order->customer->name }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Email:</strong> {{ $order->customer->email ?? '-' }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Telepon:</strong> {{ $order->customer->phone ?? '-' }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Npwp:</strong> {{ $order->customer->npwp ?? '-' }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Alamat:</strong> {{ $order->customer->address ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h5>Informasi Sales Order</h5>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <strong>Nomor Order:</strong> {{ $order->order_number }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Tanggal Order:</strong> {{ $order->order_date->format('d/m/Y') }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Tanggal Pengiriman:</strong> {{ $order->delivery_date ? $order->delivery_date->format('d/m/Y') : '-' }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Status:</strong> 
                                            <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'processing' ? 'warning' : 'primary') }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes Section -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes">Catatan</label>
                                    <textarea name="notes" id="notes" rows="3" class="form-control" placeholder="Masukkan catatan tambahan untuk purchase request..."></textarea>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Items Table Section -->
                        <h5>Items yang perlu dibeli</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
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
                                        <td class="text-danger fw-bold">{{ $item->quantity - $item->product->stock }}</td>
                                    </tr>
                                    @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Buat Purchase Request
                            </button>
                            <a href="{{ route('admin_marketing.verify_stock') }}" class="btn btn-light">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('css')
<style>
    .card {
        margin-bottom: 0;
    }
    .table th {
        background-color: #f8f9fa;
    }
    .text-danger {
        color: #dc3545 !important;
    }
</style>
@endpush