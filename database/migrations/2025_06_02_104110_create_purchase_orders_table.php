<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique();
            $table->foreignId('purchase_request_id')->constrained('purchase_requests');
            $table->foreignId('vendor_id')->constrained('vendors');
            $table->foreignId('user_id')->constrained('users'); // Purchasing staff
            $table->date('order_date');
            $table->date('expected_delivery_date');
            $table->text('items'); // JSON: {product_id, quantity, unit_price}
            $table->decimal('total_amount', 15, 2);
            $table->enum('status', ['draft', 'ordered', 'delivered', 'cancelled'])->default('draft');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('purchase_orders');
    }
};