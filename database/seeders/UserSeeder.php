<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat akun Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@arsip.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Buat akun Guru
        User::create([
            'name' => 'Guru',
            'email' => 'guru@arsip.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);
    }
}
