<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth; // PENTING: Wajib ada untuk cek login

class PublicController extends Controller
{
    public function index(Request $request)
    {
        // =================================================================
        // 1. CEK STATUS LOGIN (REDIRECT PAKSA)
        // =================================================================

        // Cek: Apakah yang mengakses adalah ADMIN?
        if (Auth::guard('admin')->check()) {
            // Jika ya, tendang ke Dashboard Admin
            return redirect()->route('admin.dashboard');
        }

        // Cek: Apakah yang mengakses adalah ANGGOTA?
        if (Auth::guard('anggota')->check()) {
            // Jika ya, tendang ke Dashboard Anggota
            return redirect()->route('member.dashboard');
        }

        // =================================================================
        // 2. LOGIKA HALAMAN DEPAN (HANYA UNTUK TAMU)
        // =================================================================
        // Kode di bawah ini hanya akan jalan jika pengguna BELUM LOGIN (Tamu)

        $kategoris = Kategori::all();

        $query = Buku::with('kategoris');

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('penulis', 'like', '%' . $request->search . '%');
        }

        if ($request->has('kategori') && $request->kategori != null) {
            $query->whereHas('kategoris', function($q) use ($request) {
                $q->where('kategoris.id', $request->kategori);
            });
        }

        $bukus = $query->latest()->paginate(12);

        return view('landing', compact('bukus', 'kategoris'));
    }
}
