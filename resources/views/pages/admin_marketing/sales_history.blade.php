@extends('layouts.app-vertical')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Sales Order History</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Options</h6>
        </div>
        <div class="card-body">
    <form method="GET" action="{{ route('admin_marketing.sales.history') }}">
        <div class="row g-3">
            {{-- Filter Sales Person --}}
            <div class="col-md-3">
                <label for="sales_person" class="form-label">Sales Person</label>
                <select name="sales_person" id="sales_person" class="form-select">
                    <option value="">All Sales Persons</option>
                    @foreach($salesPersons as $id => $name)
                        <option value="{{ $id }}" {{ request('sales_person') == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Status --}}
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $value => $label)
                        <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Start Date --}}
            <div class="col-md-3">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" name="start_date" id="start_date" class="form-control" 
                       value="{{ request('start_date') }}">
            </div>

            {{-- Filter End Date --}}
            <div class="col-md-3">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" name="end_date" id="end_date" class="form-control" 
                       value="{{ request('end_date') }}">
            </div>

            {{-- Tombol Filter --}}
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    Apply Filters
                </button>
                <a href="{{ route('admin_marketing.sales.history') }}" class="btn btn-secondary w-100">
                    Reset Filters
                </a>
            </div>

            {{-- Tombol Cetak --}}
            <div class="col-md-6 d-flex align-items-end">
                <a href="{{ route('admin_marketing.sales.history.print', request()->query()) }}" 
                   class="btn btn-success w-100" 
                   target="_blank">
                    <i class="fas fa-print"></i> Print Report
                </a>
            </div>
        </div>
    </form>
</div>

    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Sales Orders</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Sales Person</th>
                            <th>Status</th>
                            <th>Total Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->order_date->format('d/m/Y') }}</td>
                            <td>{{ $order->customer->name }}</td>
                            <td>{{ $order->user->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status == 'draft' ? 'secondary' : ($order->status == 'submitted' ? 'info' : ($order->status == 'processing' ? 'warning' : ($order->status == 'shipped' ? 'primary' : ($order->status == 'delivered' ? 'success' : 'danger')))) }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            <td>{{ number_format($order->total_amount, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $sales->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection