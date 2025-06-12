@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Daftar Surat Jalan</h3>
                    <p class="text-subtitle text-muted">Semua surat jalan yang telah dibuat</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Surat Jalan</h4>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No. Surat Jalan</th>
                                <th>No. Order</th>
                                <th>Customer</th>
                                <th>Tanggal Pengiriman</th>
                                <th>Driver</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deliveryOrders as $do)
                            <tr>
                                <td>{{ $do->do_number }}</td>
                                <td>{{ $do->salesOrder->order_number }}</td>
                                <td>{{ $do->salesOrder->customer->name }}</td>
                                <td>{{ $do->delivery_date->format('d M Y') }}</td>
                                <td>{{ $do->driver_name }}</td>
                               <td>
                                    @php
                                        if ($do->warehouse_status === 'delivered') {
                                            $label = 'Delivered to Customer';
                                            $color = 'success';
                                        } else {
                                            switch ($do->status) {
                                                case 'draft':
                                                    $label = 'Draft';
                                                    $color = 'secondary';
                                                    break;
                                                case 'processed':
                                                    $label = 'Processed';
                                                    $color = 'info';
                                                    break;
                                                case 'shipped':
                                                    $label = 'Shipped';
                                                    $color = 'primary';
                                                    break;
                                                default:
                                                    $label = ucfirst($do->status);
                                                    $color = 'secondary';
                                                    break;
                                            }
                                        }
                                    @endphp

                                    <span class="badge bg-{{ $color }}">{{ $label }}</span>
                                </td>

                                <td>
                                    <a href="{{ route('admin_marketing.delivery_orders.show', $do->id) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin_marketing.delivery_orders.pdf_view', $do->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $deliveryOrders->links() }}
                </div>
            </div>
        </section>
    </div>
@endsection