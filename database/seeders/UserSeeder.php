<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Readera',
            'email' => 'admin@readera.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        User::create([
            'name' => 'Petugas Readera',
            'email' => 'petugas@readera.com',
            'password' => Hash::make('12345678'),
            'role' => 'petugas',
            'phone' => '081987654321',
        ]);

        User::create([
            'name' => 'User Readera',
            'email' => 'user@readera.com',
            'password' => Hash::make('12345678'),
            'role' => 'user',
            'phone' => '081112223334',
        ]);
    }
}