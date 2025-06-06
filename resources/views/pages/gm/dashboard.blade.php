@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>GM Dashboard</h3>
                <p class="text-subtitle text-muted">Overview bisnis</p>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6>Purchase Request Pending</h6>
                        <h2>{{ $pendingPRs }}</h2>
                        <a href="{{ route('gm.purchase_requests') }}" class="btn btn-sm btn-primary">Lihat</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6>Total Penjualan</h6>
                        <h2>Rp {{ number_format($totalSales, 2) }}</h2>
                        <a href="{{ route('gm.sales_report') }}" class="btn btn-sm btn-success">Detail</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6>Nilai Inventory</h6>
                        <h2>Rp {{ number_format($inventoryValue, 2) }}</h2>
                        <a href="{{ route('gm.inventory_report') }}" class="btn btn-sm btn-info">Stok</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection