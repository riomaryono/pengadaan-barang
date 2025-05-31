@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Sales Order #{{ $order->order_number }}</h3>
                    <p class="text-subtitle text-muted">Order details and status</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('sales.orders.index') }}">Sales Orders</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title">Order Information</h4>
                        <div>
                            <span class="badge bg-{{ $order->status == 'draft' ? 'secondary' : ($order->status == 'submitted' ? 'info' : ($order->status == 'processing' ? 'warning' : ($order->status == 'shipped' ? 'primary' : ($order->status == 'delivered' ? 'success' : 'danger')))) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Customer Information</h6>
                            <p>
                                <strong>{{ $order->customer->name }}</strong><br>
                                {{ $order->customer->address }}<br>
                                Phone: {{ $order->customer->phone }}<br>
                                Email: {{ $order->customer->email }}
                            </p>
                        </div>
                        <div class="col-md-6 text-end">
                            <h6>Order Details</h6>
                            <p>
                                <strong>Order Date:</strong> {{ $order->order_date->format('d M Y') }}<br>
                                <strong>Delivery Date:</strong> {{ $order->delivery_date?->format('d M Y') ?? '-' }}<br>
                                <strong>Sales Person:</strong> {{ $order->user->name }}
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product</th>
                                    <th>Code</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->product->code }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->unit_price, 2) }}</td>
                                    <td>{{ number_format($item->total_price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="5" class="text-end">Total Amount</th>
                                    <th>{{ number_format($order->total_amount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if($order->notes)
                    <div class="mt-3">
                        <h6>Notes:</h6>
                        <p>{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('sales.orders.index') }}" class="btn btn-light">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                        <div>
                            @if($order->status == 'draft')
                            <a href="{{ route('sales.orders.edit', $order->id) }}" class="btn btn-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('sales.orders.submit', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Submit Order
                                </button>
                            </form>
                            @endif
                            @if(in_array($order->status, ['draft', 'submitted']))
                            <form action="{{ route('sales.orders.cancel', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-x-circle"></i> Cancel Order
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection