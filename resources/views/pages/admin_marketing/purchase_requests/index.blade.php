@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Daftar Purchase Request</h3>
                    <p class="text-subtitle text-muted">Semua permintaan pembelian yang telah dibuat</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Purchase Requests</h4>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No. PR</th>
                                <th>No. Order</th>
                                <th>Customer</th>
                                <th>Tanggal Dibuat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchaseRequests as $pr)
                            <tr>
                                <td>{{ $pr->pr_number }}</td>
                                <td>{{ $pr->salesOrder->order_number }}</td>
                                <td>{{ $pr->salesOrder->customer->name }}</td>
                                <td>{{ $pr->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $pr->status == 'draft' ? 'secondary' : ($pr->status == 'submitted' ? 'info' : ($pr->status == 'approved' ? 'success' : ($pr->status == 'rejected' ? 'danger' : 'primary'))) }}">
                                        {{ ucfirst($pr->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin_marketing.purchase_requests.show', $pr->id) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $purchaseRequests->links() }}
                </div>
            </div>
        </section>
    </div>
@endsection