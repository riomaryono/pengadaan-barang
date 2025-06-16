@extends('layouts.app-vertical')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Buat Invoice Baru</h3>
                <p class="text-subtitle text-muted">
                    Untuk Surat Jalan #{{ $deliveryOrder->do_number }}
                </p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first text-end">
                <a href="{{ route('finance.delivery_orders') }}" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar DO
                </a>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Invoice</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('finance.invoices.store', $deliveryOrder->id) }}" method="POST">
                    @csrf

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Informasi Customer</h6>
                            <p>
                                <strong>{{ $deliveryOrder->salesOrder->customer->name }}</strong><br>
                                {{ $deliveryOrder->salesOrder->customer->address }}<br>
                                Telp: {{ $deliveryOrder->salesOrder->customer->phone }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Detail Pengiriman</h6>
                            <p>
                                <strong>No. DO:</strong> {{ $deliveryOrder->do_number }}<br>
                                <strong>Tanggal Kirim:</strong> {{ $deliveryOrder->delivery_date->format('d M Y') }}<br>
                                <strong>No. Order:</strong> {{ $deliveryOrder->salesOrder->order_number }}
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="invoice_date">Tanggal Invoice</label>
                                <input type="date" name="invoice_date" id="invoice_date" 
                                    class="form-control" value="{{ $invoiceData['invoice_date'] }}" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="due_date">Jatuh Tempo</label>
                                <input type="date" name="due_date" id="due_date" 
                                    class="form-control" value="{{ $invoiceData['due_date'] }}" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tax_percentage">Pajak (%)</label>
                                <input type="number" name="tax_percentage" id="tax_percentage" 
                                    class="form-control" value="{{ $invoiceData['tax_percentage'] ?? 0 }}" min="0" max="100" step="0.01" required>
                                <input type="hidden" name="tax_amount" id="tax_amount" value="{{ $invoiceData['tax_amount'] }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="grand_total">Total (Rp)</label>
                                <input type="text" id="grand_total_display" class="form-control" 
                                    value="{{ number_format($deliveryOrder->salesOrder->total_amount + $invoiceData['tax_amount'], 2) }}" readonly>
                                <input type="hidden" name="grand_total" id="grand_total" value="{{ $deliveryOrder->salesOrder->total_amount + $invoiceData['tax_amount'] }}">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mt-4">
                        <table class="table table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="5%">#</th>
                                    <th>Produk</th>
                                    <th width="15%">Qty</th>
                                    <th width="20%">Harga Satuan</th>
                                    <th width="20%">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deliveryOrder->salesOrder->items as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }} {{ $item->product->unit }}</td>
                                    <td>Rp {{ number_format($item->unit_price, 2) }}</td>
                                    <td>Rp {{ number_format($item->total_price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end">Subtotal</th>
                                    <th id="subtotal-display">Rp {{ number_format($deliveryOrder->salesOrder->total_amount, 2) }}</th>
                                </tr>
                                <tr>
                                    <th colspan="4" class="text-end">Pajak (<span id="tax-percentage-display">{{ $invoiceData['tax_percentage'] ?? 0 }}</span>%)</th>
                                    <th id="tax-display">Rp {{ number_format($invoiceData['tax_amount'], 2) }}</th>
                                </tr>
                                <tr>
                                    <th colspan="4" class="text-end">Total</th>
                                    <th id="grand-total-display">Rp {{ number_format($deliveryOrder->salesOrder->total_amount + $invoiceData['tax_amount'], 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="form-group mt-4">
                        <label for="notes">Catatan Invoice</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Invoice
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

@push('js')
<script>
    $(document).ready(function() {
        // Debug: Log ketika dokumen siap
        console.log('Document ready');
        
        // Dapatkan subtotal dari PHP dengan lebih aman
        const subtotal = parseFloat("{{ $deliveryOrder->salesOrder->total_amount }}") || 0;
        console.log('Subtotal:', subtotal);
        
        // Format number to Indonesian currency format
        function formatCurrency(amount) {
            return 'Rp ' + parseFloat(amount).toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // Calculate tax and update display
        function calculateTax() {
            console.log('Calculating tax...');
            
            const taxPercentage = parseFloat($('#tax_percentage').val()) || 0;
            console.log('Tax Percentage:', taxPercentage);
            
            const taxAmount = subtotal * (taxPercentage / 100);
            const grandTotal = subtotal + taxAmount;
            
            console.log('Tax Amount:', taxAmount);
            console.log('Grand Total:', grandTotal);
            
            // Update hidden inputs
            $('#tax_amount').val(taxAmount.toFixed(2));
            $('#grand_total').val(grandTotal.toFixed(2));
            
            // Update displays
            $('#tax-percentage-display').text(taxPercentage.toFixed(2));
            $('#tax-display').text(formatCurrency(taxAmount));
            $('#grand-total-display').text(formatCurrency(grandTotal));
            $('#grand_total_display').val(formatCurrency(grandTotal));
            
            console.log('Calculation complete');
        }

        // Debug: Pastikan elemen tax_percentage ada
        if ($('#tax_percentage').length) {
            console.log('Tax percentage element found');
            
            // Realtime calculate when tax percentage changes
            $('#tax_percentage').on('input', function() {
                console.log('Tax percentage changed:', $(this).val());
                calculateTax();
            });
            
            // Initial calculation
            calculateTax();
        } else {
            console.error('Tax percentage element not found!');
        }
    });
</script>
@endpush
@endsection