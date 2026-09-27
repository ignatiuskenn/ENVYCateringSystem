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
    Schema::create('orders', function (Blueprint $table) {

        $table->id();

        $table->string('tracking_number');

        $table->foreignId('customer_id')
            ->constrained('users')
            ->cascadeOnDelete();

        $table->enum('delivery_type',[
            'pickup',
            'delivery'
        ]);

        $table->date('pickup_date');

        $table->time('pickup_time');

        $table->text('address')->nullable();

        $table->enum('order_type',[
            'regular',
            'reservation'
        ]);

        $table->text('notes')->nullable();

        $table->decimal('total_amount',10,2);

        $table->enum('payment_status',[
            'pending',
            'verified',
            'rejected'
        ]);

        $table->enum('order_status',[
            'new',
            'preparing',
            'ready',
            'delivery',
            'completed',
            'cancelled'
        ]);

        $table->foreignId('driver_id')
            ->nullable()
            ->constrained('drivers')
            ->nullOnDelete();

        $table->timestamp('assigned_at')->nullable();

        $table->text('rejection_reason')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
