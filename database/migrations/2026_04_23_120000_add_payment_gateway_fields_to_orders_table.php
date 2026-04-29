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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_gateway')->nullable()->after('payment_method');
            $table->string('payment_reference')->nullable()->after('payment_gateway');
            $table->string('gateway_transaction_id')->nullable()->after('payment_reference');
            $table->json('gateway_payload')->nullable()->after('cart_payload');
            $table->timestamp('paid_at')->nullable()->after('gateway_payload');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_gateway',
                'payment_reference',
                'gateway_transaction_id',
                'gateway_payload',
                'paid_at',
            ]);
        });
    }
};
