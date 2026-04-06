<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// Import Model Favorit agar terbaca
use App\Models\Favorit;

class Anggota extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'anggotas';

    protected $fillable = [
        'nis',
        'nama_anggota',
        'username',
        'password',
        'kelas',
        'jenis_kelamin',
        'foto',
        'id_admin'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // =========================================================
    // RELASI KE FAVORIT (MODEL TERPISAH)
    // =========================================================
    public function favorits()
    {
        // Anggota bisa punya banyak data di tabel favorits
        return $this->hasMany(Favorit::class, 'anggota_id');
    }
}
