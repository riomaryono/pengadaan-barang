@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Riwayat Inventory</h3>
                <p class="text-subtitle text-muted">Log barang masuk & keluar</p>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Transaksi</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Referensi</th>
                            <th>Staff</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $log->product->name }}</td>
                            <td>
                                <span class="badge bg-{{ $log->type == 'in' ? 'success' : 'danger' }}">
                                    {{ $log->type == 'in' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td>{{ $log->quantity }}</td>
                            <td>
                                @if($log->reference_type == 'delivery_order')
                                    DO-{{ $log->reference_id }}
                                @elseif($log->reference_type == 'purchase_request')
                                    PR-{{ $log->reference_id }}
                                @else
                                    Manual
                                @endif
                            </td>
                            <td>{{ $log->user->name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $logs->links() }}
            </div>
        </div>
    </section>
</div>
@endsection