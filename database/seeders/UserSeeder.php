<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat Admin
        User::create([
            'name' => 'Admin SmartFlood',
            'email' => 'admin@smartflood.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Buat User Biasa
        User::create([
            'name' => 'User Test',
            'email' => 'user@smartflood.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
