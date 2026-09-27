<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'ILA ANJU Admin',
            'email' => 'admin@ilaanju.com',
            'phone' => '0000000000',
            'address' => 'Main Office',
            'role' => 'admin',
            'password' => Hash::make('admin12345'),
        ]);
    }
}
