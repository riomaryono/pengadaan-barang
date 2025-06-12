@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Edit Sales Order</h3>
                    <p class="text-subtitle text-muted">Edit existing sales order</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('sales.orders.index') }}">Sales Orders</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit</li>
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
                    <form action="{{ route('sales.orders.update', $order->id) }}" method="POST" id="order-form">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_id">Customer</label>
                                    <select name="customer_id" id="customer_id" class="form-select" required>
                                        <option value="">Select Customer</option>
                                        @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ $order->customer_id == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="order_date">Order Date</label>
                                    <input type="date" name="order_date" id="order_date" class="form-control" value="{{ $order->order_date->format('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="delivery_date">Delivery Date</label>
                                    <input type="date" name="delivery_date" id="delivery_date" class="form-control" value="{{ $order->delivery_date ? $order->delivery_date->format('Y-m-d') : '' }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea name="notes" id="notes" rows="2" class="form-control">{{ $order->notes }}</textarea>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <h5>Order Items</h5>
                            <button type="button" class="btn btn-sm btn-primary" id="add-item">
                                <i class="bi bi-plus"></i> Add Item
                            </button>
                        </div>

                        <div id="order-items">
                            @foreach($order->items as $index => $item)
                            <div class="item-row row mb-3">
                                <div class="col-md-5">
                                    <select name="items[{{ $index }}][product_id]" class="form-select product-select" required>
                                        <option value="">Select Product</option>
                                        @foreach($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}" {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }} ({{ $product->code }}) - Stock: {{ $product->stock }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="items[{{ $index }}][quantity]" class="form-control quantity" min="1" value="{{ $item->quantity }}" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control price" placeholder="Price" value="{{ $item->price }}" readonly>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-sm btn-danger remove-item" {{ $loop->first ? 'disabled' : '' }}>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">Update Order</button>
                                <a href="{{ route('sales.orders.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                            <div class="col-md-6 text-end">
                                <h5>Total Amount: <span id="total-amount">{{ number_format($order->total_amount, 2) }}</span></h5>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            let itemCount = {{ count($order->items) }};
            
            // Add new item row
            $('#add-item').click(function() {
                const newRow = `
                    <div class="item-row row mb-3">
                        <div class="col-md-5">
                            <select name="items[${itemCount}][product_id]" class="form-select product-select" required>
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }} ({{ $product->code }}) - Stock: {{ $product->stock }}</option>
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
            
            // Initialize existing rows
            $('.product-select').each(function() {
                if ($(this).val()) {
                    const price = $(this).find(':selected').data('price');
                    $(this).closest('.item-row').find('.price').val(price);
                }
            });
            
            calculateTotal();
        });
    </script>
@endpush