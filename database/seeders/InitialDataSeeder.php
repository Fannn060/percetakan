<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Layanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin Percetakan',
            'email' => 'admin@percetakan.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'no_telepon' => '081234567890',
        ]);

        // Create Customer Sample
        User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.com',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
            'no_telepon' => '081234567891',
            'alamat' => 'Jl. Test No. 123',
        ]);

        // Create Layanan Sample
        Layanan::create([
            'nama_layanan' => 'Cetak Dokumen A4',
            'satuan' => 'lembar',
            'harga_per_unit' => 500,
            'keterangan' => 'Hitam putih, kertas HVS 80gsm',
        ]);

        Layanan::create([
            'nama_layanan' => 'Cetak Banner',
            'satuan' => 'meter',
            'harga_per_unit' => 25000,
            'keterangan' => 'Bahan flexy China, termasuk finishing',
        ]);

        Layanan::create([
            'nama_layanan' => 'Cetak Kaos',
            'satuan' => 'pcs',
            'harga_per_unit' => 75000,
            'keterangan' => 'Sablon DTF, bahan cotton combed 30s',
        ]);

        Layanan::create([
            'nama_layanan' => 'Cetak Kartu Nama',
            'satuan' => 'box',
            'harga_per_unit' => 50000,
            'keterangan' => '1 box = 100 pcs, kertas art carton 310gsm',
        ]);
    }
}