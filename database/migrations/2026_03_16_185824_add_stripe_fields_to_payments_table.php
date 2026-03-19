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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('currency', 10)->default('usd')->after('amount');
            $table->string('stripe_checkout_session_id')->nullable()->unique()->after('reference');
            $table->string('stripe_payment_intent_id')->nullable()->unique()->after('stripe_checkout_session_id');
            $table->timestamp('checkout_started_at')->nullable()->after('paid_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('currency');
            $table->dropColumn('checkout_started_at');
            $table->dropColumn('stripe_payment_intent_id');
            $table->dropColumn('stripe_checkout_session_id');
        });
    }
};
