@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Purchase Requests</h3>
                <p class="text-subtitle text-muted">Menunggu persetujuan</p>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Permintaan Pembelian</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No. PR</th>
                            <th>No. Order</th>
                            <th>Customer</th>
                            <th>Dibuat Oleh</th>
                            <th>Total Items</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $pr)
                        <tr>
                            <td>{{ $pr->pr_number }}</td>
                            <td>{{ $pr->salesOrder->order_number }}</td>
                            <td>{{ $pr->salesOrder->customer->name }}</td>
                            <td>{{ $pr->user->name }}</td>
                            <td>{{ count($pr->items) }}</td>
                            <td>
                                <span class="badge bg-warning">Pending</span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" 
                                    data-bs-target="#approveModal{{ $pr->id }}">
                                    <i class="bi bi-check-circle"></i> Review
                                </button>

                                <!-- Modal -->
                                <div class="modal fade" id="approveModal{{ $pr->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Approve PR: {{ $pr->pr_number }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h6>Items:</h6>
                                                <ul>
                                                    @foreach($pr->items as $item)
                                                    <li>{{ $item['product_name'] }} ({{ $item['quantity'] }})</li>
                                                    @endforeach
                                                </ul>
                                                <form action="{{ route('gm.approve_pr', $pr->id) }}" method="POST">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label class="form-label">Status</label>
                                                        <select name="status" class="form-select" required>
                                                            <option value="approved">Approve</option>
                                                            <option value="rejected">Reject</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Catatan</label>
                                                        <textarea name="notes" class="form-control"></textarea>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Submit</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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