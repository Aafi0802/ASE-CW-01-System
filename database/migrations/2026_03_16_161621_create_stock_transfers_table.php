<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('from_rdc_center_id')->constrained('rdc_centers')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('to_rdc_center_id')->constrained('rdc_centers')->cascadeOnUpdate()->restrictOnDelete();
            $table->integer('quantity');
            $table->enum('status', ['Pending', 'Approved', 'Dispatched', 'Received', 'Cancelled'])->default('Pending');
            $table->foreignId('requested_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'from_rdc_center_id', 'to_rdc_center_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transfers');
    }
};
