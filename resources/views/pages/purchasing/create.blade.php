@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Buat Purchase Order</h3>
                <p class="text-subtitle text-muted">Untuk PR: {{ $purchaseRequest->pr_number }}</p>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form PO</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('purchasing.store', $purchaseRequest->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vendor_id">Vendor</label>
                                <select name="vendor_id" id="vendor_id" class="form-select" required>
                                    <option value="">Pilih Vendor</option>
                                    @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="order_date">Tanggal PO</label>
                                <input type="date" name="order_date" id="order_date" class="form-control" 
                                    value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="expected_delivery_date">Estimasi Tiba</label>
                                <input type="date" name="expected_delivery_date" id="expected_delivery_date" 
                                    class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h5>Items</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kuantitas</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchaseRequest->items as $index => $item)
                            @php
                                $product = $products->firstWhere('id', $item['product_id']);
                            @endphp
                            <tr>
                                <td>
                                    {{ $product->name }}
                                    <input type="hidden" name="items[{{ $index }}][product_id]" 
                                        value="{{ $item['product_id'] }}">
                                </td>
                                <td>
                                    {{ $item['quantity'] }}
                                    <input type="hidden" name="items[{{ $index }}][quantity]" 
                                        class="item-qty" value="{{ $item['quantity'] }}">
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][unit_price]" 
                                        class="form-control unit-price" min="0" step="0.01" required>
                                </td>
                                <td>
                                    <span class="subtotal item-subtotal">0.00</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th><span id="total-amount">0.00</span></th>
                            </tr>
                        </tfoot>
                    </table>

                    <div class="form-group">
                        <label for="notes">Catatan</label>
                        <textarea name="notes" id="notes" rows="2" class="form-control"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Buat PO</button>
                    <a href="{{ route('purchasing.index') }}" class="btn btn-light">Kembali</a>
                </form>
            </div>
        </div>
    </section>
</div>

{{-- Include jQuery if not yet loaded --}}
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    $(function() {
        $('.unit-price').on('change', function() {
            let $row = $(this).closest('tr');
            let quantity = parseFloat($row.find('.item-qty').val()) || 0;
            let unitPrice = parseFloat($(this).val()) || 0;
            let subtotal = quantity * unitPrice;

            $row.find('.item-subtotal').html(subtotal.toFixed(2));

            updateTotal();
        });

        function updateTotal() {
            let total = 0;
            $('.item-subtotal').each(function() {
                let val = parseFloat($(this).text()) || 0;
                total += val;
            });
            $('#total-amount').text(total.toFixed(2));
        }
    });
</script>
@endpush
@endsection