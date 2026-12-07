<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where(
            'email', 'pelanggan@laundryku.test'
        )->firstOrFail();

        Pelanggan::firstOrCreate(
            ['user_id' => $user->id],
            [
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Melati No. 12, Surabaya',
            ]
        );

        $this->command->info('Data pelanggan berhasil diisi.');
    }
}
