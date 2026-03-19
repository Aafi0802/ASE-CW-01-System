<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('collected_by_id')->nullable()->constrained('users');
            $table->string('collection_method')->nullable();
            $table->string('cheque_number')->nullable();
            $table->text('collection_notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['collected_by_id']);
            $table->dropColumn(['collected_by_id', 'collection_method', 'cheque_number', 'collection_notes']);
        });
    }
};
