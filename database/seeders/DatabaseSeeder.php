<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Admin Pertama (Khusus role Admin tidak ada registrasi, ditambahkan via Seeder)
        User::updateOrCreate(
            ['email' => 'admin@laundrkit.com'],
            [
                'name' => 'Admin LaundryKIT',
                'password' => bcrypt('password'),
                'role' => 'Admin',
            ]
        );

        // Akun Pelanggan Contoh untuk pengujian multi-role
        User::updateOrCreate(
            ['email' => 'pelanggan@laundrkit.com'],
            [
                'name' => 'Pelanggan LaundrKIT',
                'password' => bcrypt('password'),
                'role' => 'Pelanggan',
            ]
        );

        $this->call([
            PelangganSeeder::class,
            LayananSeeder::class,
            BarangSeeder::class,
            TransaksiSeeder::class,
            TestimoniSeeder::class,
        ]);
    }
}
