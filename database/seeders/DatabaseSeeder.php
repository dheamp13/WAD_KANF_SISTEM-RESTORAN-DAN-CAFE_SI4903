<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
{
    \App\Models\User::create([
        'name' => 'Admin Restoran',
        'email' => 'admin@restaurant.com',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]);

    $this->call([
        StaffSeeder::class,
    ]);
}
}
