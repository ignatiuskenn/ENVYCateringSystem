<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Adds the simultaneous refund tracking column parameters to your orders table schema
        Schema::table('orders', function (Blueprint $blueprint) {
            $blueprint->string('refund_reference_number')->nullable()->after('rejection_reason');
            $blueprint->string('refund_receipt_image')->nullable()->after('refund_reference_number');
        });

        // Adds the capacity capacity threshold parameter directly into your global settings table
        Schema::table('settings', function (Blueprint $blueprint) {
            $blueprint->integer('max_orders_per_day')->default(5)->after('business_address');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $blueprint) {
            $blueprint->dropColumn(['refund_reference_number', 'refund_receipt_image']);
        });

        Schema::table('settings', function (Blueprint $blueprint) {
            $blueprint->dropColumn('max_orders_per_day');
        });
    }
};
