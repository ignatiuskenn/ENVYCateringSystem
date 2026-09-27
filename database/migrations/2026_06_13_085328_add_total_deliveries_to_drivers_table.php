<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            // Appends the running lifetime trip counter right after daily tallies
            if (!Schema::hasColumn('drivers', 'total_deliveries')) {
                $table->integer('total_deliveries')->default(0)->after('daily_deliveries');
            }
        });
    }

    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            if (Schema::hasColumn('drivers', 'total_deliveries')) {
                $table->dropColumn('total_deliveries');
            }
        });
    }
};
