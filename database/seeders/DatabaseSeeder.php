<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => 'Admin12345',
                'role' => 'admin',
            ]
        );

        // Membuat akun User
        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Pengguna',
                'password' => 'User12345',
                'role' => 'user',
            ]
        );
    }
}