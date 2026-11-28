<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->change();
            $table->unique('tracking_number', 'orders_tracking_number_unique');
            $table->index(['order_status', 'updated_at'], 'orders_status_updated_idx');
            $table->index(['pickup_date', 'order_status'], 'orders_pickup_status_idx');
            $table->index(['payment_status', 'created_at'], 'orders_payment_created_idx');
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (! Schema::hasColumn('order_items', 'menu_item_id')) {
                $table->foreignId('menu_item_id')
                    ->nullable()
                    ->after('order_id')
                    ->constrained('menu_items')
                    ->nullOnDelete();
            }
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->index(['user_id', 'checked_out'], 'carts_user_checked_out_idx');
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->index(['cart_id', 'menu_item_id'], 'cart_items_cart_menu_idx');
        });

        if (DB::getDriverName() === 'sqlite') {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('status')->default('pending')->change();
            });
        } elseif (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE payments DROP CONSTRAINT IF EXISTS payments_status_check');
            DB::statement("ALTER TABLE payments ADD CONSTRAINT payments_status_check CHECK (status IN ('pending', 'verified', 'rejected', 'refunded'))");
            DB::statement("ALTER TABLE payments ALTER COLUMN status SET DEFAULT 'pending'");
        } else {
            DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('pending', 'verified', 'rejected', 'refunded') DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('status')->default('pending')->change();
            });
        } elseif (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE payments DROP CONSTRAINT IF EXISTS payments_status_check');
            DB::statement("ALTER TABLE payments ADD CONSTRAINT payments_status_check CHECK (status IN ('pending', 'verified', 'rejected'))");
            DB::statement("ALTER TABLE payments ALTER COLUMN status SET DEFAULT 'pending'");
        } else {
            DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending'");
        }

        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropIndex('cart_items_cart_menu_idx');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropIndex('carts_user_checked_out_idx');
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'menu_item_id')) {
                $table->dropConstrainedForeignId('menu_item_id');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique('orders_tracking_number_unique');
            $table->dropIndex('orders_status_updated_idx');
            $table->dropIndex('orders_pickup_status_idx');
            $table->dropIndex('orders_payment_created_idx');
        });
    }
};
