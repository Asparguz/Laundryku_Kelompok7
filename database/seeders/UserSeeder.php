<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where(
            'nama_role', 'admin'
        )->firstOrFail();

        $pelangganRole = Role::where(
            'nama_role', 'pelanggan'
        )->firstOrFail();

        User::firstOrCreate(
            ['email' => 'admin@laundryku.test'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Admin LaundryKu',
                'password' => Hash::make('LaundryDemo123!'),
                'aktif' => true,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'pelanggan@laundryku.test'],
            [
                'role_id' => $pelangganRole->id,
                'name' => 'Budi Santoso',
                'password' => Hash::make('LaundryDemo123!'),
                'aktif' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
