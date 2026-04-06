<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';

    // Izinkan mass assignment untuk kolom ini
    protected $fillable = [
        'nama_kategori',
    ];

    /**
     * Relasi ke Buku
     * MENGGUNAKAN 'belongsToMany' AGAR TIDAK ERROR 'Unknown column'
     */
    public function bukus()
    {

        return $this->belongsToMany(Buku::class, 'buku_kategori', 'kategori_id', 'buku_id');
    }
}
