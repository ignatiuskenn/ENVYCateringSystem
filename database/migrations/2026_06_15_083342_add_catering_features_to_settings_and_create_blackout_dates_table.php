<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations to expand settings and generate blackout rules.
     */
    public function up(): void
    {
        // 1. Expand your existing settings table schema safely
        Schema::table('settings', function (Blueprint $table) {
            // Adds your personal Gmail target recipient data column string
            $table->string('notification_email')->nullable()->after('contact_number');
            
            // Adds your live editable checkout policy conditions notice text block field
            $table->text('checkout_policy_notice')->nullable()->after('business_address');
        });

        // 2. Generate your brand-new blackout dates configuration system table
        Schema::create('blackout_dates', function (Blueprint $table) {
            $table->id();
            
            // Stores the raw date string block (e.g., "2026-12-25")
            $table->date('blockout_date')->unique();
            
            // Stores your descriptive transparency reason message (e.g., "🎉 Closed for Christmas")
            $table->string('transparency_reason')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations securely without breaking standard rollbacks.
     */
    public function down(): void
    {
        // Drops the blackout database rules table entirely
        Schema::dropIfExists('blackout_dates');

        // Removes your newly injected columns from settings cleanly
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['notification_email', 'checkout_policy_notice']);
        });
    }
};
