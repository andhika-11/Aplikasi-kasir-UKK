<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Kategori;
use App\Models\Kelas; // Pastikan model Kelas ada jika ingin seed kelas

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. SEED ADMIN
        Admin::firstOrCreate(
            ['username' => 'admin'], // Cek jika username admin sudah ada
            [
                'password' => Hash::make('123admin'),
                'nama_lengkap' => 'Administrator Utama',
            ]
        );

    }
}
