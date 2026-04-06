<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    // Opsi 1: Gunakan guarded kosong (Paling aman untuk kasus ini)
    protected $guarded = [];

    // ATAU Opsi 2: Daftarkan semua kolom di fillable
    /*
    protected $fillable = [
        'id_anggota',
        'id_buku',
        'tanggal_pinjam_dulu', // <--- Pastikan nama ini sesuai
        'tanggal_kembali_rencana',
        'tanggal_dikembalikan',
        'denda'
    ];
    */

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku');
    }
}
