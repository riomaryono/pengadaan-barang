@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Purchase Requests</h3>
                <p class="text-subtitle text-muted">Disetujui GM & perlu diproses</p>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar PR</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No. PR</th>
                            <th>No. Order</th>
                            <th>Customer</th>
                            <th>Tanggal Disetujui</th>
                            <th>Items</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $pr)
                        <tr>
                            <td>{{ $pr->pr_number }}</td>
                            <td>{{ $pr->salesOrder->order_number }}</td>
                            <td>{{ $pr->salesOrder->customer->name }}</td>
                            {{-- <td>{{ $pr->approved_at->format('d M Y') }}</td> --}}
                            <td>
                                <ul>
                                    @foreach($pr->items as $item)
                                    <li>{{ $item['product_name'] }} ({{ $item['quantity'] }})</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                <a href="{{ route('purchasing.create', $pr->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-plus"></i> Buat PO
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $requests->links() }}
            </div>
        </div>
    </section>
</div>
@endsection