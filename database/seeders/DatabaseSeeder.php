<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Admin user
        User::updateOrCreate(
            ['email' => 'admin@gjirafa.com'],
            [
                'name' => 'Admin Gjirafa',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        // Seed Normal user
        User::updateOrCreate(
            ['email' => 'user@gjirafa.com'],
            [
                'name' => 'User Gjirafa',
                'password' => Hash::make('user123'),
                'is_admin' => false,
            ]
        );

        $this->call([
            ProductSeeder::class,
        ]);
    }
}
