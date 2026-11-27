<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        // 1. Akun Admin
        $admin = User::query()->firstOrNew(['email' => 'admin@supplier.test']);
        $admin->fill([
            'name' => 'Admin Supplier',
            'password' => Hash::make('password'),
        ]);
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at ??= now();
        $admin->save();

        // 2. Akun User Biasa
        $user = User::query()->firstOrNew(['email' => 'user@supplier.test']);
        $user->fill([
            'name' => 'User Supplier',
            'password' => Hash::make('password'),
        ]);
        $user->role = User::ROLE_USER;
        $user->email_verified_at ??= now();
        $user->save();
    }
}