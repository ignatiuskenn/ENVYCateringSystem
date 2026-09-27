<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            // Postgres: drop the old check constraint (if one exists) and add a new one
            // allowing the expanded set of payment_status values.
            DB::statement("ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_payment_status_check");
            DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_payment_status_check CHECK (payment_status IN ('pending', 'verified', 'rejected', 'paid', 'refund_pending', 'refunded', 'fraud_denied'))");
            DB::statement("ALTER TABLE orders ALTER COLUMN payment_status SET DEFAULT 'pending'");
        } else {
            // MySQL: alter the native ENUM column definition directly.
            DB::statement("ALTER TABLE orders MODIFY COLUMN payment_status ENUM('pending', 'verified', 'rejected', 'paid', 'refund_pending', 'refunded', 'fraud_denied') DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_payment_status_check");
            DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_payment_status_check CHECK (payment_status IN ('pending', 'verified', 'rejected', 'paid'))");
            DB::statement("ALTER TABLE orders ALTER COLUMN payment_status SET DEFAULT 'pending'");
        } else {
            DB::statement("ALTER TABLE orders MODIFY COLUMN payment_status ENUM('pending', 'verified', 'rejected', 'paid') DEFAULT 'pending'");
        }
    }
};