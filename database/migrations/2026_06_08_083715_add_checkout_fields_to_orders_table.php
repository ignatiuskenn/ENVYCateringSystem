<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('recipient_name')->nullable();
            $table->string('recipient_contact')->nullable();
            $table->string('landmark')->nullable();
            $table->foreignId('delivery_area_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->decimal('delivery_fee', 10, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('delivery_area_id');
            $table->dropColumn([
                'recipient_name',
                'recipient_contact',
                'landmark',
                'delivery_fee',
            ]);
        });
    }
};
