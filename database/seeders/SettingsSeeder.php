<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'business_name' => 'ILA ANJU Catering',
            'gcash_name' => 'Kenn Ignatius Apolinario',
            'gcash_number' => '0912 573 3306',
            'gcash_qr_image' => null, // upload the real QR code through your admin panel later
            'contact_number' => '0912 573 3306',
            'business_address' => 'Sogod, Southern Leyte, Philippines',
            'notification_email' => 'ignatiuskenn23@gmail.com',
            'checkout_policy_notice' => 'Orders are confirmed only after payment verification. Please keep your GCash reference number until your order is confirmed.',
        ]);
    }
}