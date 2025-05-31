<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // 2025_05_31_011420
    public function up()
    {
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('user_id')->constrained('users'); // Sales person
            $table->date('order_date');
            $table->date('delivery_date')->nullable();
            $table->enum('status', [
                'draft',
                'submitted',
                'processing',
                'shipped',
                'delivered',
                'cancelled'
            ])->default('draft');
            $table->text('notes')->nullable();
            $table->decimal('total_amount', 15, 2);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales_orders');
    }
};