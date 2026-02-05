<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PenggunaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pengguna::create([
            'nama' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        Pengguna::create([
            'nama' => 'Petugas',
            'username' => 'petugas',
            'email' => 'petugas@example.com',
            'password' => 'password123',
            'role' => 'petugas',
        ]);

        Pengguna::create([
            'nama' => 'User Test',
            'username' => 'user',
            'email' => 'user@example.com',
            'password' => 'password123',
            'role' => 'peminjam',
        ]);
    }
}
