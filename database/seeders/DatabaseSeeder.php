<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ecopulse.id'],
            ['name' => 'Anggota 1 (Admin Zona)', 'role' => 'admin', 'password' => Hash::make('password')]
        );

        User::updateOrCreate(
            ['email' => 'warga@ecopulse.id'],
            ['name' => 'Anggota 2 (Warga Pelapor)', 'role' => 'warga', 'password' => Hash::make('password')]
        );

        User::updateOrCreate(
            ['email' => 'koordinator@ecopulse.id'],
            ['name' => 'Anggota 3 (Koordinator DLH)', 'role' => 'koordinator', 'password' => Hash::make('password')]
        );

        User::updateOrCreate(
            ['email' => 'petugas@ecopulse.id'],
            ['name' => 'Anggota 4 (Petugas Lapangan)', 'role' => 'petugas', 'password' => Hash::make('password')]
        );

        $this->call([
            EcoZoneSeeder::class,
            EnvironmentalReportSeeder::class,
            CleanupTaskSeeder::class,
            RestorationLogSeeder::class,
        ]);
    }
}