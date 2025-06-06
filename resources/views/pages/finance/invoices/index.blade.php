@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Daftar Invoice</h3>
                <p class="text-subtitle text-muted">Tagihan kepada customer</p>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Semua Invoice</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No. Invoice</th>
                            <th>Customer</th>
                            <th>Tanggal Invoice</th>
                            <th>Jatuh Tempo</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->customer->name }}</td>
                            <td>{{ $invoice->invoice_date->format('d M Y') }}</td>
                            <td>{{ $invoice->due_date->format('d M Y') }}</td>
                            <td>Rp {{ number_format($invoice->grand_total, 2) }}</td>
                            <td>
                                <span class="badge bg-{{
                                    $invoice->status == 'draft' ? 'secondary' :
                                    ($invoice->status == 'sent' ? 'info' :
                                    ($invoice->status == 'paid' ? 'success' :
                                    ($invoice->status == 'overdue' ? 'danger' : 'warning')))
                                }}">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('finance.invoices.show', $invoice->id) }}" 
                                        class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('finance.invoices.print', $invoice->id) }}" 
                                        class="btn btn-sm btn-warning" target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $invoices->links() }}
            </div>
        </div>
    </section>
</div>
@endsection