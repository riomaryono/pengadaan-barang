<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('delivery_orders', function (Blueprint $table) {
            $table->enum('warehouse_status', ['pending', 'prepared', 'shipped', 'delivered', 'cancelled'])
                  ->default('pending')
                  ->after('status');
            $table->timestamp('prepared_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('delivery_orders', function (Blueprint $table) {
            $table->dropColumn(['warehouse_status', 'prepared_at', 'shipped_at', 'delivered_at']);
        });
    }
};