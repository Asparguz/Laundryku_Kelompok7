<?php

namespace Database\Seeders;

use App\Models\KategoriLayanan;
use Illuminate\Database\Seeder;

class KategoriLayananSeeder extends Seeder
{
    public function run(): void
    {
        KategoriLayanan::firstOrCreate(
            ['nama_kategori' => 'Kiloan'],
            [
                'deskripsi' => 'Laundry berdasarkan berat.',
                'aktif' => true,
            ]
        );

        KategoriLayanan::firstOrCreate(
            ['nama_kategori' => 'Satuan'],
            [
                'deskripsi' => 'Laundry berdasarkan jumlah barang.',
                'aktif' => true,
            ]
        );

        $this->command->info('Data kategori berhasil diisi.');
    }
}
