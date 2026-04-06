<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    // 1. Nama Tabel
    protected $table = 'bukus';

    // 2. Daftar Kolom yang boleh diisi (Fillable)
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun',
        'stok',
        'deskripsi',
        'cover',
    ];

    // 3. Relasi ke Kategori
    public function kategoris()
    {
        return $this->belongsToMany(Kategori::class, 'buku_kategori', 'buku_id', 'kategori_id');
    }

    // 4. Relasi ke Peminjaman (PERBAIKAN UTAMA)
    // Nama fungsi diubah menjadi JAMAK (peminjamans) agar cocok dengan Controller
    public function peminjaman()
    {
        // Pastikan 'id_buku' adalah nama kolom foreign key di tabel peminjamans
        return $this->hasMany(Peminjaman::class, 'id_buku');
    }
}
