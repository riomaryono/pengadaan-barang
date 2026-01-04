@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Daftar Purchase Order</h3>
                <p class="text-subtitle text-muted">Semua PO yang telah dibuat</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first text-end">
                <a href="{{ route('purchasing.index') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Buat PO Baru
                </a>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Purchase Orders</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No. PO</th>
                            <th>Vendor</th>
                            <th>No. PR</th>
                            <th>Tanggal PO</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $po)
                        <tr>
                            <td>{{ $po->po_number }}</td>
                           <td>{{ $po->vendor?->name ?? '-' }}</td>

                            <td>{{ $po->purchaseRequest->pr_number }}</td>
                            <td>{{ $po->order_date->format('d M Y') }}</td>
                            <td>Rp {{ number_format($po->total_amount, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ 
                                    $po->status == 'draft' ? 'secondary' : 
                                    ($po->status == 'ordered' ? 'info' : 
                                    ($po->status == 'delivered' ? 'success' : 'danger')) 
                                }}">
                                    {{ ucfirst($po->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('purchasing.orders.show', $po->id) }}" 
                                        class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('purchasing.orders.print', $po->id) }}" 
                                        class="btn btn-sm btn-warning" title="Cetak" target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $orders->links() }}
            </div>
        </div>
    </section>
</div>
@endsection