<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@resto.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Akun Manager
        User::create([
            'name' => 'Manager Resto',
            'email' => 'manager@resto.com',
            'password' => Hash::make('password123'),
            'role' => 'manager',
        ]);

        // Akun Staff / Kasir
        User::create([
            'name' => 'Staff Kasir',
            'email' => 'staff@resto.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
        ]);
    }
}
