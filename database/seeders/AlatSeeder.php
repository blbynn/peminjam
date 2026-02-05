<?php

namespace Database\Seeders;

use App\Models\Alat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Alat::create([
            'kode_alat' => 'A001',
            'nama_alat' => 'Bor Listrik',
            'id_kategori' => 1,
            'stok' => 10,
        ]);

        Alat::create([
            'kode_alat' => 'A002',
            'nama_alat' => 'Gergaji Mesin',
            'id_kategori' => 2,
            'stok' => 5,
        ]);

        Alat::create([
            'kode_alat' => 'A003',
            'nama_alat' => 'Vacuum Cleaner',
            'id_kategori' => 3,
            'stok' => 8,
        ]);
    }
}
