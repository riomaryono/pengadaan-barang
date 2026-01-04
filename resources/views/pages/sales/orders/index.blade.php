@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Sales Orders</h3>
                    <p class="text-subtitle text-muted">List of all your sales orders</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Sales Orders</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title">All Orders</h4>
                        <a href="{{ route('sales.orders.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Create New
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-striped" id="orders-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Order Date</th>
                                <th>Delivery Date</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($salesOrders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->customer->name ?? '-'}}</td>
                                <td>{{ $order->order_date->format('d M Y') }}</td>
                                <td>{{ $order->delivery_date?->format('d M Y') ?? '-' }}</td>
                                <td>{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status == 'draft' ? 'secondary' : ($order->status == 'submitted' ? 'info' : ($order->status == 'processing' ? 'warning' : ($order->status == 'shipped' ? 'primary' : ($order->status == 'delivered' ? 'success' : 'danger')))) }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('sales.orders.show', $order->id) }}" class="btn btn-sm btn-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        {{-- Tombol Print --}}
                                        <a href="{{ route('sales.orders.print', $order->id) }}" class="btn btn-sm btn-secondary" title="Print" target="_blank">
                                            <i class="bi bi-printer"></i>
                                        </a>

                                        @if($order->status == 'draft')
                                        <a href="{{ route('sales.orders.edit', $order->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('sales.orders.submit', $order->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Submit">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                        </form>
                                        @endif

                                        @if(in_array($order->status, ['draft', 'submitted']))
                                        <form action="{{ route('sales.orders.cancel', $order->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" title="Cancel">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3 justify-content-center">
                        {{ $salesOrders->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        // Any additional JS for the index page
    </script>
@endpush