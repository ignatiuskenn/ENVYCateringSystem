<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DEMO-ONLY seed data — DO NOT USE IN PRODUCTION.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ILAANJU_DEMO_ADMIN_EMAIL', 'admin@ilaanju.com')],
            [
                'name' => 'ILA ANJU Admin (Demo)',
                'phone' => '0000000000',
                'address' => 'Main Office',
                'role' => UserRole::Admin->value,
                'email_verified_at' => now(),
                'password' => Hash::make(env('ILAANJU_DEMO_ADMIN_PASSWORD', 'admin12345')),
            ]
        );
    }
}
