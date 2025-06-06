<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_number')->unique();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices');
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders');
            $table->enum('type', ['receivable', 'payable']);
            $table->decimal('amount', 15, 2);
            $table->date('payment_date');
            $table->enum('method', ['transfer', 'cash', 'cheque', 'credit_card']);
            $table->string('reference_number')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
};