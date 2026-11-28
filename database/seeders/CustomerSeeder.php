<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DEMO-ONLY seed data — DO NOT USE IN PRODUCTION.
 */
class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::updateOrCreate(
            ['email' => env('ILAANJU_DEMO_CUSTOMER_EMAIL', 'customer@ilaanju.com')],
            [
                'name' => 'ILA ANJU Customer (Demo)',
                'phone' => '09171234567',
                'address' => 'Brgy. Zone V, Sogod, Southern Leyte',
                'landmark' => 'Near Municipal Plaza',
                'role' => UserRole::Customer->value,
                'password' => Hash::make(env('ILAANJU_DEMO_CUSTOMER_PASSWORD', 'customer12345')),
            ]
        );

        // email_verified_at is not in User::$fillable; forceFill guarantees verified access to /customer even outside SeedCommand::unguarded
        if ($customer->email_verified_at === null) {
            $customer->forceFill(['email_verified_at' => now()])->save();
        }
    }
}
