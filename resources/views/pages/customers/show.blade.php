@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <h3>Detail Customer</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>{{ $customer->name }}</h4>
                </div>
                <div class="card-body">
                    <p><strong>Email:</strong> {{ $customer->email ?? '-' }}</p>
                    <p><strong>Telepon:</strong> {{ $customer->phone ?? '-' }}</p>
                    <p><strong>Npwp:</strong> {{ $customer->npwp ?? '-' }}</p>
                    <p><strong>Alamat:</strong> {{ $customer->address ?? '-' }}</p>
                    <p><strong>Status:</strong>
                        <span class="badge bg-{{ $customer->status == 'active' ? 'success' : 'danger' }}">
                            {{ ucfirst($customer->status) }}
                        </span>
                    </p>
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
