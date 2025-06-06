@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Invoice #{{ $invoice->invoice_number }}</h3>
                <p class="text-subtitle text-muted">Detail tagihan</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first text-end">
                <a href="{{ route('finance.invoices.print', $invoice->id) }}" 
                    class="btn btn-warning" target="_blank">
                    <i class="bi bi-printer"></i> Cetak Invoice
                </a>
                <a href="{{ route('finance.invoices') }}" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Informasi Invoice</h4>
                    <span class="badge bg-{{
                        $invoice->status == 'draft' ? 'secondary' :
                        ($invoice->status == 'sent' ? 'info' :
                        ($invoice->status == 'paid' ? 'success' :
                        ($invoice->status == 'overdue' ? 'danger' : 'warning')))
                    }}">
                        {{ ucfirst($invoice->status) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Customer</h6>
                        <p>
                            <strong>{{ optional($invoice->customer)->name }}</strong><br>
                            {{ optional($invoice->customer)->address }}<br>
                            Telp: {{ optional($invoice->customer)->phone }}<br>
                            Email: {{ optional($invoice->customer)->email }}
                        </p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h6>Detail Invoice</h6>
                        <p>
                            <strong>No. Invoice:</strong> {{ $invoice->invoice_number }}<br>
                            <strong>Tanggal Invoice:</strong> {{ $invoice->invoice_date->format('d M Y') }}<br>
                            <strong>Jatuh Tempo:</strong> {{ $invoice->due_date->format('d M Y') }}<br>
                            <strong>No. DO:</strong> {{ optional($invoice->deliveryOrder)->do_number }}
                        </p>
                    </div>
                </div>

                <hr>

                <h5>Items</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->deliveryOrder->salesOrder->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->quantity * $item->unit_price  , 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total</th>
                            <th>
                                Rp {{ number_format($invoice->deliveryOrder->salesOrder->items->sum(function($item) {
                                    return $item->unit_price * $item->quantity;
                                }), 0, ',', '.') }}
                            </th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Pajak</th>
                            <th>Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Grand Total</th>
                            <th>Rp {{ number_format($invoice->grand_total, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>

                @if($invoice->notes)
                <div class="mt-4">
                    <h6>Catatan</h6>
                    <p>{{ $invoice->notes }}</p>
                </div>
                @endif
            </div>

        </div>
    </section>
</div>
@endsection
