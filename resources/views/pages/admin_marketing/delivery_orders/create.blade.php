@extends('layouts.app-vertical')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Buat Surat Jalan</h3>
                    <p class="text-subtitle text-muted">Untuk order #{{ $order->order_number }}</p>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Informasi Pengiriman</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin_marketing.store_delivery_order', $order->id) }}" method="POST" id="delivery-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="delivery_date">Tanggal Pengiriman</label>
                                    <input type="date" name="delivery_date" id="delivery_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="driver_name">Nama Driver</label>
                                    <input type="text" name="driver_name" id="driver_name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vehicle_number">Nomor Kendaraan</label>
                                    <input type="text" name="vehicle_number" id="vehicle_number" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h5>Items yang akan dikirim</h5>
                        <table class="table table-bordered" id="items-table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Kode</th>
                                    <th>Kuantitas Order</th>
                                    <th>Stock Tersedia</th>
                                    <th>Kuantitas Dikirim</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $index => $item)
                                <tr data-product-id="{{ $item->product_id }}">
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->product->code }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->product->stock }}</td>
                                    <td>
                                        <input type="number" 
                                               name="items[{{ $index }}][quantity]" 
                                               class="form-control quantity-input" 
                                               value="{{ $item->quantity }}"
                                               min="1" 
                                               max="{{ $item->product->stock }}"
                                               required>
                                        <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $item->product_id }}">
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning edit-item" data-index="{{ $index }}">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <button type="submit" class="btn btn-primary">Buat Surat Jalan</button>
                        <a href="{{ route('admin_marketing.verify_stock') }}" class="btn btn-light">Kembali</a>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal Edit Item -->
    <div class="modal fade" id="editItemModal" tabindex="-1" aria-labelledby="editItemModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editItemModalLabel">Edit Item Pengiriman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-item-form">
                        <input type="hidden" id="edit-item-index">
                        <div class="mb-3">
                            <label for="edit-product-name" class="form-label">Produk</label>
                            <input type="text" class="form-control" id="edit-product-name" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="edit-quantity" class="form-label">Kuantitas Dikirim</label>
                            <input type="number" class="form-control" id="edit-quantity" min="1">
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Stock tersedia: <span id="edit-stock-available"></span></small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="save-item-changes">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script>
$(document).ready(function() {
    // Edit item button click handler
    $(document).on('click', '.edit-item', function() {
        const index = $(this).data('index');
        const row = $(this).closest('tr');
        const productName = row.find('td:eq(0)').text();
        const quantity = row.find('.quantity-input').val();
        const maxStock = row.find('.quantity-input').attr('max');
        
        $('#edit-item-index').val(index);
        $('#edit-product-name').val(productName);
        $('#edit-quantity').val(quantity).attr('max', maxStock);
        $('#edit-stock-available').text(maxStock);
        
        $('#editItemModal').modal('show');
    });

    // Save item changes
    $('#save-item-changes').click(function() {
        const index = $('#edit-item-index').val();
        const newQuantity = $('#edit-quantity').val();
        const maxStock = $('#edit-quantity').attr('max');
        
        if (parseInt(newQuantity) > parseInt(maxStock)) {
            alert('Kuantitas tidak boleh melebihi stock tersedia!');
            return;
        }
        
        if (parseInt(newQuantity) < 1) {
            alert('Kuantitas minimal 1!');
            return;
        }
        
        // Update the table row
        const row = $(`#items-table tbody tr:eq(${index})`);
        row.find('.quantity-input').val(newQuantity);
        
        $('#editItemModal').modal('hide');
    });

    // Form submission validation
    $('#delivery-form').submit(function(e) {
        let valid = true;
        
        $('.quantity-input').each(function() {
            const quantity = parseInt($(this).val());
            const maxStock = parseInt($(this).attr('max'));
            
            if (quantity > maxStock) {
                alert(`Kuantitas untuk produk ${$(this).closest('tr').find('td:eq(0)').text()} melebihi stock tersedia!`);
                valid = false;
                return false;
            }
        });
        
        if (!valid) {
            e.preventDefault();
        }
    });
});
</script>
@endpush