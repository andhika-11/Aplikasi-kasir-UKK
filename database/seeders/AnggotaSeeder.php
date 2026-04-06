<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;
use App\Models\Kelas;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Menggunakan locale Indonesia

        // Ambil ID Admin pertama untuk relasi id_admin
        $adminId = Admin::first()->id ?? 1;

        // Ambil semua nama kelas yang tersedia di database
        $daftarKelas = Kelas::pluck('nama_kelas')->toArray();

        // Jika tabel kelas kosong, gunakan default
        if (empty($daftarKelas)) {
            $daftarKelas = ['X RPL 1', 'X TKJ 1'];
        }

        for ($i = 1; $i <= 20; $i++) {
            $jk = $faker->randomElement(['L', 'P']);
            $nama = ($jk == 'L') ? $faker->name('male') : $faker->name('female');

            Anggota::create([
                'nis'           => '12345' . $faker->unique()->numerify('######'), // Total 11 digit
                'nama_anggota'  => $nama,
                'username'      => 'user' . $i,
                'password'      => Hash::make('password'), // Password default: password
                'kelas'         => $faker->randomElement($daftarKelas),
                'jenis_kelamin' => $jk,
                'id_admin'      => $adminId,

            ]);
        }
          $this->command->info('Seeder berhasil: 20 Anggota telah ditambahkan!');
    }
}
