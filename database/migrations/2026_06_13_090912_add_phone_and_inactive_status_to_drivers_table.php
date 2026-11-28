<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            if (! Schema::hasColumn('drivers', 'phone_number')) {
                $table->string('phone_number')->nullable()->after('user_id');
            }
        });

        if (DB::getDriverName() === 'sqlite') {
            Schema::table('drivers', function (Blueprint $table) {
                $table->string('status')->default('inactive')->change();
            });

            return;
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE drivers DROP CONSTRAINT IF EXISTS drivers_status_check');
            DB::statement("ALTER TABLE drivers ADD CONSTRAINT drivers_status_check CHECK (status IN ('available', 'on_delivery', 'inactive'))");
            DB::statement("ALTER TABLE drivers ALTER COLUMN status SET DEFAULT 'inactive'");
        } else {
            DB::statement("ALTER TABLE drivers MODIFY COLUMN status ENUM('available', 'on_delivery', 'inactive') DEFAULT 'inactive'");
        }
    }

    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            if (Schema::hasColumn('drivers', 'phone_number')) {
                $table->dropColumn('phone_number');
            }
        });

        if (DB::getDriverName() === 'sqlite') {
            Schema::table('drivers', function (Blueprint $table) {
                $table->string('status')->default('available')->change();
            });

            return;
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE drivers DROP CONSTRAINT IF EXISTS drivers_status_check');
            DB::statement("ALTER TABLE drivers ADD CONSTRAINT drivers_status_check CHECK (status IN ('available', 'on_delivery'))");
            DB::statement("ALTER TABLE drivers ALTER COLUMN status SET DEFAULT 'available'");
        } else {
            DB::statement("ALTER TABLE drivers MODIFY COLUMN status ENUM('available', 'on_delivery') DEFAULT 'available'");
        }
    }
};
