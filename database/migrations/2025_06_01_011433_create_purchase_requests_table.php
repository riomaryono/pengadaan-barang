<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::create('purchase_requests', function (Blueprint $table) {
            $table->id();
            $table->string('pr_number')->unique();
            $table->foreignId('sales_order_id')->constrained('sales_orders');
            $table->foreignId('user_id')->constrained('users'); // Admin marketing yang membuat
            $table->text('items'); // JSON atau relasi terpisah
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected', 'processed'])->default('draft');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_requests');
    }
};
