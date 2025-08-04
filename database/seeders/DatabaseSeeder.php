<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@carelink.com'],
            [
                'name' => 'Admin',
                'role' => 'admin',
                'phone' => '0762119014',
                'password' => 'password123',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@carelink.com'],
            [
                'name' => 'Customer User',
                'role' => 'customer',
                'phone' => '0771234567',
                'password' => 'password123',
            ]
        );

        $this->call([
            CaregiverSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
