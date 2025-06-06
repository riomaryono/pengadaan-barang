@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Input Pembayaran</h3>
                <p class="text-subtitle text-muted">Catat transaksi penerimaan/pengeluaran</p>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Pembayaran</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('finance.payments.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="type">Tipe Pembayaran</label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="">Pilih Tipe</option>
                                    <option value="receivable">Penerimaan (Customer)</option>
                                    <option value="payable">Pengeluaran (Vendor)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_date">Tanggal Pembayaran</label>
                                <input type="date" name="payment_date" id="payment_date" 
                                    class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="invoice_id" id="invoice_label">Invoice</label>
                                <select name="invoice_id" id="invoice_id" class="form-select">
                                    <option value="">Pilih Invoice</option>
                                    @foreach($invoices as $invoice)
                                    <option value="{{ $invoice->id }}">
                                        {{ $invoice->invoice_number }} - {{ $invoice->customer->name }} 
                                        (Rp {{ number_format($invoice->grand_total, 2) }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="purchase_order_id" id="po_label">Purchase Order</label>
                                <select name="purchase_order_id" id="purchase_order_id" class="form-select">
                                    <option value="">Pilih PO</option>
                                    @foreach($purchaseOrders as $po)
                                    <option value="{{ $po->id }}">
                                        {{ $po->po_number }} - {{ $po->vendor->name }} 
                                        (Rp {{ number_format($po->total_amount, 2) }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="method">Metode Pembayaran</label>
                                <select name="method" id="method" class="form-select" required>
                                    <option value="">Pilih Metode</option>
                                    <option value="transfer">Transfer Bank</option>
                                    <option value="cash">Tunai</option>
                                    <option value="cheque">Cek</option>
                                    <option value="credit_card">Kartu Kredit</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="amount">Jumlah</label>
                                <input type="number" name="amount" id="amount" 
                                    class="form-control" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="reference_number">No. Referensi</label>
                                <input type="text" name="reference_number" id="reference_number" 
                                    class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan</label>
                        <textarea name="notes" id="notes" rows="2" class="form-control"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('finance.payments.index') }}" class="btn btn-light">Batal</a>
                </form>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Toggle visibility based on payment type
        $('#type').change(function() {
            if ($(this).val() == 'receivable') {
                $('#invoice_id').parent().show();
                $('#purchase_order_id').parent().hide();
                $('#invoice_id').prop('required', true);
                $('#purchase_order_id').prop('required', false);
            } else if ($(this).val() == 'payable') {
                $('#invoice_id').parent().hide();
                $('#purchase_order_id').parent().show();
                $('#invoice_id').prop('required', false);
                $('#purchase_order_id').prop('required', true);
            } else {
                $('#invoice_id').parent().hide();
                $('#purchase_order_id').parent().hide();
            }
        }).trigger('change');

        // Auto-fill amount when invoice/PO is selected
        $('#invoice_id, #purchase_order_id').change(function() {
            if ($(this).val()) {
                const type = $(this).attr('id') == 'invoice_id' ? 'invoice' : 'po';
                const id = $(this).val();
                
                $.get(`/api/${type}-amount/${id}`, function(data) {
                    $('#amount').val(data.amount);
                });
            }
        });
    });
</script>
@endpush
@endsection