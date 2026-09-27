<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_order_status_check");
            DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_order_status_check CHECK (order_status IN ('new', 'preparing', 'ready', 'delivery', 'completed', 'cancelled', 'rejected'))");
            DB::statement("ALTER TABLE orders ALTER COLUMN order_status SET DEFAULT 'new'");
        } else {
            DB::statement("ALTER TABLE orders MODIFY COLUMN order_status ENUM('new', 'preparing', 'ready', 'delivery', 'completed', 'cancelled', 'rejected') DEFAULT 'new'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_order_status_check");
            DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_order_status_check CHECK (order_status IN ('new', 'preparing', 'ready', 'delivery', 'completed', 'cancelled'))");
            DB::statement("ALTER TABLE orders ALTER COLUMN order_status SET DEFAULT 'new'");
        } else {
            DB::statement("ALTER TABLE orders MODIFY COLUMN order_status ENUM('new', 'preparing', 'ready', 'delivery', 'completed', 'cancelled') DEFAULT 'new'");
        }
    }
};