<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Appends the text file path column right after your existing driver tracking row
            if (!Schema::hasColumn('orders', 'delivery_receipt_image')) {
                $table->string('delivery_receipt_image')->nullable()->after('driver_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'delivery_receipt_image')) {
                $table->dropColumn('delivery_receipt_image');
            }
        });
    }
};
