@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Create Sales Order</h3>
                    <p class="text-subtitle text-muted">Create a new sales order</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('sales.orders.index') }}">Sales Orders</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Create</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Order Information</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('sales.orders.store') }}" method="POST" id="order-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_id">Customer</label>
                                    <select name="customer_id" id="customer_id" class="form-select" required>
                                        <option value="">Select Customer</option>
                                        @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="order_date">Order Date</label>
                                    <input type="date" name="order_date" id="order_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="delivery_date">Delivery Date</label>
                                    <input type="date" name="delivery_date" id="delivery_date" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea name="notes" id="notes" rows="2" class="form-control"></textarea>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <h5>Order Items</h5>
                            <button type="button" class="btn btn-sm btn-primary" id="add-item">
                                <i class="bi bi-plus"></i> Add Item
                            </button>
                        </div>

                        <div id="order-items">
                            <div class="item-row row mb-3">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <select name="items[0][product_id]" class="form-select product-select" required>
                                            <option value="">Select Product</option>
                                            @foreach($products as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                                {{ $product->name }} - Stock: {{ $product->stock }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="items[0][quantity]" class="form-control quantity" min="1" value="1" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control price" placeholder="Price" readonly>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-sm btn-danger remove-item" disabled>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">Save as Draft</button>
                                <a href="{{ route('sales.orders.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                            <div class="col-md-6 text-end">
                                <h5>Total Amount: <span id="total-amount">0.00</span></h5>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single {
            height: 38px;
            padding-top: 5px;
            border: 1px solid #ced4da;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }
    </style>
@endpush

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            let itemCount = 1;
            
            // Initialize Select2 for the first product select
            $('.product-select').select2({
                placeholder: "Search product...",
                allowClear: false,
                width: '100%'
            });
            
            // Add new item row
            $('#add-item').click(function() {
                const newRow = `
                    <div class="item-row row mb-3">
                        <div class="col-md-5">
                            <select name="items[${itemCount}][product_id]" class="form-select product-select" required>
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                    {{ $product->name }} - Stock: {{ $product->stock }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="items[${itemCount}][quantity]" class="form-control quantity" min="1" value="1" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control price" placeholder="Price" readonly>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-sm btn-danger remove-item">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
                $('#order-items').append(newRow);
                
                // Initialize Select2 for the new select element
                $('#order-items .item-row:last-child .product-select').select2({
                    placeholder: "Search product...",
                    allowClear: false,
                    width: '100%'
                });
                
                itemCount++;
                
                // Enable remove buttons if more than one row
                if ($('.item-row').length > 1) {
                    $('.remove-item').prop('disabled', false);
                }
            });
            
            // Remove item row
            $(document).on('click', '.remove-item', function() {
                $(this).closest('.item-row').remove();
                calculateTotal();
                
                // Disable remove button if only one row left
                if ($('.item-row').length <= 1) {
                    $('.remove-item').prop('disabled', true);
                }
            });
            
            // Product selection change
            $(document).on('change', '.product-select', function() {
                const price = $(this).find(':selected').data('price');
                $(this).closest('.item-row').find('.price').val(price);
                calculateTotal();
            });
            
            // Quantity change
            $(document).on('change', '.quantity', function() {
                calculateTotal();
            });
            
            // Calculate total amount
            function calculateTotal() {
                let total = 0;
                
                $('.item-row').each(function() {
                    const price = parseFloat($(this).find('.price').val()) || 0;
                    const quantity = parseInt($(this).find('.quantity').val()) || 0;
                    total += price * quantity;
                });
                
                $('#total-amount').text(total.toFixed(2));
            }
            
            // Initialize first row
            $('.product-select').first().trigger('change');
        });
    </script>
@endpush