<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * DEMO-ONLY store defaults — replace with real business settings in Admin Settings.
 */
class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate(
            ['business_name' => 'ILA ANJU Catering'],
            [
                'gcash_name' => 'ILA ANJU Demo Account',
                'gcash_number' => '0917 000 0000',
                'gcash_qr_image' => null,
                'contact_number' => config('ilaanju.default_contact_number', '0917-662-5430'),
                'business_address' => config('ilaanju.default_pickup_address', 'Sogod, Southern Leyte, Philippines'),
                'notification_email' => env('ILAANJU_DEMO_ADMIN_EMAIL', 'admin@ilaanju.com'),
                'checkout_policy_notice' => 'Orders are confirmed only after payment verification. Please keep your GCash reference number until your order is confirmed.',
                'max_orders_per_day' => config('ilaanju.default_max_orders_per_day', 5),
            ]
        );
    }
}
