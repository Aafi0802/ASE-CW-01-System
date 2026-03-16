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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            // NOTE: FK added in a later migration to ensure MySQL-safe ordering.
            $table->foreignId('rdc_center_id')->index();
            $table->integer('quantity')->default(0);
            $table->integer('reorder_level')->default(10);
            $table->timestamps();

            $table->unique(['product_id', 'rdc_center_id']);
            $table->index(['rdc_center_id', 'quantity']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
