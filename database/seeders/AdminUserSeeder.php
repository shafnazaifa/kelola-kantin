<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'username' => 'admin'
        ], [
            'name' => 'Administrator',
            'password' => Hash::make('admin123'),
            'role' => 'administrator'
        ]);
        User::updateOrCreate([
            'username' => 'toko'
        ], [
            'name' => 'kantin',
            'password' => Hash::make('12345678'),
            'role' => 'toko'
        ]);
        User::updateOrCreate([
            'username' => 'siswa'
        ], [
            'name' => 'siswa',
            'password' => Hash::make('12345678'),
            'role' => 'siswa'
        ]);
        User::updateOrCreate([
            'username' => 'bank'
        ], [
            'name' => 'bank',
            'password' => Hash::make('12345678'),
            'role' => 'bankmini'
        ]);
    }
}
