<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('orders')->where('order_status', 'active')->update([
            'order_status' => 'processing',
        ]);

        DB::table('orders')->where('order_status', 'completed')->update([
            'order_status' => 'delivered',
        ]);

        DB::table('orders')->where('order_status', 'cancelled')->update([
            'order_status' => 'canceled',
        ]);
    }

    public function down(): void
    {
        DB::table('orders')->where('order_status', 'processing')->update([
            'order_status' => 'active',
        ]);

        DB::table('orders')->where('order_status', 'delivered')->update([
            'order_status' => 'completed',
        ]);

        DB::table('orders')->where('order_status', 'canceled')->update([
            'order_status' => 'cancelled',
        ]);
    }
};
