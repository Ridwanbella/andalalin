<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Dishub Sulteng
        User::firstOrCreate(
            ['email' => 'admin@dishub.sulteng.go.id'],
            [
                'name'     => 'Admin Dishub Sulteng',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
                'no_hp'    => '08114301234',
                'instansi' => 'Dinas Perhubungan Provinsi Sulawesi Tengah',
                'jabatan'  => 'Administrator Sistem',
            ]
        );

        // Penilai Teknis
        User::firstOrCreate(
            ['email' => 'penilai@dishub.sulteng.go.id'],
            [
                'name'     => 'Ir. Budi Santoso, M.T.',
                'password' => Hash::make('penilai123'),
                'role'     => 'penilai',
                'no_hp'    => '08114309876',
                'instansi' => 'Dinas Perhubungan Provinsi Sulawesi Tengah',
                'jabatan'  => 'Penilai Teknis Andalalin',
            ]
        );

        // Contoh Pemohon
        User::firstOrCreate(
            ['email' => 'pemohon@example.com'],
            [
                'name'     => 'PT. Maju Bersama Sulteng',
                'password' => Hash::make('pemohon123'),
                'role'     => 'pemohon',
                'no_hp'    => '08114305678',
                'instansi' => 'PT. Maju Bersama Sulteng',
                'jabatan'  => 'Direktur',
            ]
        );
    }
}
