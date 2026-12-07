<?php

namespace Database\Seeders;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $kiloan = KategoriLayanan::where(
            'nama_kategori', 'Kiloan'
        )->firstOrFail();

        $satuan = KategoriLayanan::where(
            'nama_kategori', 'Satuan'
        )->firstOrFail();

        $data = [
            [$kiloan->id, 'Cuci + Setrika', 8000, 'kg', 48],
            [$kiloan->id, 'Cuci Kering', 6000, 'kg', 24],
            [$kiloan->id, 'Setrika Saja', 5000, 'kg', 24],
            [$kiloan->id, 'Express', 15000, 'kg', 6],
            [$satuan->id, 'Cuci Selimut', 25000, 'pcs', 48],
            [$satuan->id, 'Cuci Sepatu', 35000, 'pcs', 72],
            [$satuan->id, 'Cuci Bed Cover', 40000, 'pcs', 48],
        ];

        foreach ($data as $item) {
            Layanan::firstOrCreate(
                [
                    'kategori_layanan_id' => $item[0],
                    'nama' => $item[1],
                ],
                [
                    'tarif' => $item[2],
                    'satuan' => $item[3],
                    'estimasi_jam' => $item[4],
                    'aktif' => true,
                ]
            );
        }

        $this->command->info('Data layanan berhasil diisi.');
    }
}
