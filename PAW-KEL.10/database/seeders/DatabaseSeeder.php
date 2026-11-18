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

        $admin = User::query()->firstOrNew(['email' => 'admin@restoran.test']);
        $admin->fill([
            'name'     => 'Admin Restoran',
            'password' => Hash::make('password123'),
        ]);
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at ??= now();
        $admin->save();

        $user = User::query()->firstOrNew(['email' => 'user@restoran.test']);
        $user->fill([
            'name'     => 'Pengunjung Staff',
            'password' => Hash::make('password123'),
        ]);
        $user->role = User::ROLE_USER;
        $user->email_verified_at ??= now();
        $user->save();

        $this->call(StaffSeeder::class);
    }
}