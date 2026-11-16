<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\JenisSampah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (username: admin, password: admin12345)
        User::updateOrCreate(
            ['name' => 'admin'],
            [
                'email'    => 'admin@banksampah.local',
                'password' => Hash::make('admin12345'),
                'role'     => 'admin',
                'saldo'    => 0,
            ]
        );

        // 2. Data awal jenis sampah (bila belum ada)
        if (JenisSampah::count() === 0) {
            JenisSampah::create(['nama' => 'Botol Plastik PET', 'harga_per_kg' => 3500]);
            JenisSampah::create(['nama' => 'Kardus Bekas', 'harga_per_kg' => 2000]);
            JenisSampah::create(['nama' => 'Kaleng Aluminium', 'harga_per_kg' => 12000]);
            JenisSampah::create(['nama' => 'Kaca / Botol Kaca', 'harga_per_kg' => 1000]);
            JenisSampah::create(['nama' => 'Minyak Jelantah', 'harga_per_kg' => 6000]);
        }
    }
}
