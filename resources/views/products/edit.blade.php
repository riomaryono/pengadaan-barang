@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Edit Product</h3>
                    <p class="text-subtitle text-muted">Update product information</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Product: {{ $product->name }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="code">Product Code</label>
                                    <input type="text" class="form-control" id="code" name="code"
                                        value="{{ $product->code }}" required>
                                    <small class="text-muted">Unique identifier for the product</small>
                                </div>

                                <div class="form-group">
                                    <label for="name">Product Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ $product->name }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="price">Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" step="0.01"
                                            class="form-control @error('price') is-invalid @enderror" id="price"
                                            name="price" value="{{ old('price', $product->price) }}" required>
                                    </div>
                                    @error('price')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stock">Stock</label>
                                    <input type="number" class="form-control" id="stock" name="stock"
                                        value="{{ $product->stock }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="unit">Unit</label>
                                    <select class="form-select" id="unit" name="unit" required>
                                        <option value="pcs" {{ $product->unit == 'pcs' ? 'selected' : '' }}>Pcs</option>
                                        <option value="kg" {{ $product->unit == 'kg' ? 'selected' : '' }}>Meter</option>
                                        <!--
                                        <option value="g" {{ $product->unit == 'g' ? 'selected' : '' }}>Gram</option>
                                        <option value="l" {{ $product->unit == 'l' ? 'selected' : '' }}>Liter</option>
                                        <option value="ml" {{ $product->unit == 'ml' ? 'selected' : '' }}>Milliliter</option>
                                        !-->
                                        <option value="box" {{ $product->unit == 'box' ? 'selected' : '' }}>Roll</option>
                                        <option value="pack" {{ $product->unit == 'pack' ? 'selected' : '' }}>Pack</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>
                                            Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control" id="description" name="description"
                                        rows="3">{{ $product->description }}</textarea>
                                </div>
                            </div>

                            <div class="col-12 d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-primary me-2">Update</button>
                                <a href="{{ route('products.index') }}" class="btn btn-light-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection