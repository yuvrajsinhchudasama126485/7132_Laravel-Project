<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed default Admin and Staff accounts.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'yuvraj123@gmail.com'],
            [
                'name' => 'Yuvraj (Admin)',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('123456'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'uv123@gmail.com'],
            [
                'name' => 'UV (Staff)',
                'role' => User::ROLE_STAFF,
                'password' => Hash::make('123456'),
                'email_verified_at' => now(),
            ]
        );
    }
}
