@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <h3>Edit Customer</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Form Edit Customer</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="name">Nama</label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $customer->name) }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label for="phone">Telepon</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label for="npwp">NPWP</label>
                            <input type="text" id="npwp" name="npwp" class="form-control" value="{{ old('npwp', $customer->npwp) }}">
                        </div>

                        <div class="form-group mb-3">
                            <label for="address">Alamat</label>
                            <textarea id="address" name="address" class="form-control">{{ old('address', $customer->address) }}</textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="active" {{ $customer->status == 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ $customer->status == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
