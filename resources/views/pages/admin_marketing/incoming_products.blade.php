@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Barang Masuk</h3>
                    <p class="text-subtitle text-muted">Daftar purchase request yang sudah diapprove dan siap diterima</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Purchase Request Approved</h4>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No. PR</th>
                                <th>No. Order</th>
                                <th>Customer</th>
                                <th>Tanggal Approve</th>
                                <th>Items</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchaseRequests as $pr)
                            <tr>
                                <td>{{ $pr->pr_number }}</td>
                                <td>{{ $pr->salesOrder->order_number }}</td>
                                <td>{{ $pr->salesOrder->customer->name }}</td>
                                <td>{{ $pr->updated_at->format('d M Y') }}</td>
                                <td>
                                    <ul>
                                        @foreach($pr->items as $item)
                                        <li>{{ $item['product_name'] }} ({{ $item['quantity'] }})</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    <form action="{{ route('admin_marketing.process_incoming', $pr->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-circle"></i> Konfirmasi Barang Masuk
                                        </button>
                                    </form>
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