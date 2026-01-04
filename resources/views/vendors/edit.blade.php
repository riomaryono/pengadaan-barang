@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Vendor</h3>
                <p class="text-subtitle text-muted">Update vendor information</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('vendors.index') }}">Vendors</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Vendor: {{ $vendor->name }}</h4>
            </div>
            <div class="card-body">

                {{-- Error Notification --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mt-2 mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('vendors.update', $vendor->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        {{-- LEFT --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Vendor Name</label>
                                <input type="text" id="name" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $vendor->name) }}" required>
                                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $vendor->email) }}"
                                    placeholder="contoh: email@gmail.com"
                                    pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$">
                                @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="text" id="phone" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', $vendor->phone) }}">
                                @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- RIGHT --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tax_id">Tax ID (NPWP)</label>
                                <input type="text" id="tax_id" name="tax_id"
                                    class="form-control @error('tax_id') is-invalid @enderror"
                                    value="{{ old('tax_id', $vendor->tax_id) }}">
                                @error('tax_id') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status"
                                    class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="active" {{ old('status', $vendor->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $vendor->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- ADDRESS --}}
                        <div class="col-12">
                            <div class="form-group">
                                <label for="address">Address</label>
                                <textarea id="address" name="address"
                                    class="form-control @error('address') is-invalid @enderror"
                                    rows="3">{{ old('address', $vendor->address) }}</textarea>
                                @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- BUTTONS --}}
                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary me-2">Update</button>
                            <a href="{{ route('vendors.index') }}" class="btn btn-light-secondary">Cancel</a>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </section>
</div>
@endsection
