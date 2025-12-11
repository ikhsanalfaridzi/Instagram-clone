<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // <-- Import User
use Illuminate\Support\Facades\Hash; // <-- Import Hash

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat 1 User Admin Khusus
        User::create([
            'name' => 'Admin Ikhsan',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'), // Ganti password ini
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}