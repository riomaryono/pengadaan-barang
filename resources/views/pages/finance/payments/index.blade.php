@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Daftar Pembayaran</h3>
                <p class="text-subtitle text-muted">Riwayat transaksi keuangan</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first text-end">
                <a href="{{ route('finance.payments.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Input Pembayaran
                </a>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Semua Pembayaran</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No. Pembayaran</th>
                            <th>Tanggal</th>
                            <th>Tipe</th>
                            <th>Referensi</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Dibuat Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                        <tr>
                            <td>{{ $payment->payment_number }}</td>
                            <td>{{ $payment->payment_date->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $payment->type == 'receivable' ? 'success' : 'danger' }}">
                                    {{ $payment->type == 'receivable' ? 'Penerimaan' : 'Pengeluaran' }}
                                </span>
                            </td>
                            <td>
                                @if($payment->invoice)
                                    Invoice #{{ $payment->invoice->invoice_number }}
                                @elseif($payment->purchaseOrder)
                                    PO #{{ $payment->purchaseOrder->po_number }}
                                @else
                                    Manual
                                @endif
                            </td>
                            <td>{{ ucfirst($payment->method) }}</td>
                            <td>Rp {{ number_format($payment->amount, 2) }}</td>
                            <td>{{ $payment->user->name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $payments->links() }}
            </div>
        </div>
    </section>
</div>
@endsection