<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun contoh untuk pengembangan lokal saja
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin RT', 'password' => Hash::make('password123')]
        );
    }
}
