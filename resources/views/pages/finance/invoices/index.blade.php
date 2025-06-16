@extends('layouts.app-vertical')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">All Invoices</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Options</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('finance.invoices') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="customer_id">Customer</label>
                            <select name="customer_id" id="customer_id" class="form-control">
                                <option value="">All Customers</option>
                                @foreach($customers as $id => $name)
                                    <option value="{{ $id }}" {{ request('customer_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">All Statuses</option>
                                @foreach($statuses as $value => $label)
                                    <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="invoice_number">Invoice Number</label>
                            <input type="text" name="invoice_number" id="invoice_number" class="form-control" value="{{ request('invoice_number') }}">
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="start_date">Invoice Date From</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="end_date">Invoice Date To</label>
                            <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="due_start_date">Due Date From</label>
                            <input type="date" name="due_start_date" id="due_start_date" class="form-control" value="{{ request('due_start_date') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="due_end_date">Due Date To</label>
                            <input type="date" name="due_end_date" id="due_end_date" class="form-control" value="{{ request('due_end_date') }}">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Apply Filters</button>
                <a href="{{ route('finance.invoices') }}" class="btn btn-secondary">Reset Filters</a>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Invoice List</h6>
            {{-- <a href="{{ route('finance.invoices.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Create New Invoice
            </a> --}}
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Due Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                            <td>{{ $invoice->customer->name }}</td>
                            <td>{{ $invoice->due_date->format('d/m/Y') }}</td>
                            <td class="text-right">{{ number_format($invoice->grand_total, 2) }}</td>
                           <td>
                                @php
                                    switch ($invoice->status) {
                                        case 'paid':
                                            $label = 'Paid';
                                            $color = 'success';
                                            break;
                                        case 'overdue':
                                            $label = 'Overdue';
                                            $color = 'danger';
                                            break;
                                        case 'sent':
                                            $label = 'Sent to Customer';
                                            $color = 'primary';
                                            break;
                                        case 'draft':
                                            $label = 'Draft';
                                            $color = 'secondary';
                                            break;
                                        case 'cancelled':
                                            $label = 'Cancelled';
                                            $color = 'dark';
                                            break;
                                        default:
                                            $label = ucfirst(str_replace('_', ' ', $invoice->status));
                                            $color = 'secondary';
                                            break;
                                    }
                                @endphp

                                <span class="badge bg-{{ $color }}">{{ $label }}</span>
                            </td>

                            <td>
                                 <a href="{{ route('finance.invoices.show', $invoice->id) }}" 
                                        class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('finance.invoices.print', $invoice->id) }}" 
                                        class="btn btn-sm btn-warning" target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-3 justify-content-center">
                        {{ $invoices->links('pagination::bootstrap-5') }}
                    </div>
            </div>
        </div>
    </div>
</div>
@endsection