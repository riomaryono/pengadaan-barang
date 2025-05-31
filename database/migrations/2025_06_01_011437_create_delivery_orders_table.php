<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('delivery_orders', function (Blueprint $table) {
            $table->id();
            $table->string('do_number')->unique();
            $table->foreignId('sales_order_id')->constrained('sales_orders');
            $table->foreignId('user_id')->constrained('users'); // Admin marketing yang membuat
            $table->date('delivery_date');
            $table->string('driver_name');
            $table->string('vehicle_number');
            $table->text('items'); // JSON atau relasi terpisah
            $table->enum('status', ['draft', 'processed', 'shipped', 'delivered'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('delivery_orders');
    }
};