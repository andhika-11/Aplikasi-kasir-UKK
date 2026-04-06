<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Buku;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'durasi'  => 'required|integer|min:1|max:30',
        ]);

        $user = Auth::guard('anggota')->user();
        $buku = Buku::findOrFail($request->buku_id);

        // 2. Cek Stok Buku
        if ($buku->stok < 1) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        // 3. Cek apakah user sedang meminjam buku yang SAMA
        $sedangPinjam = Peminjaman::where('id_anggota', $user->id)
                            ->where('id_buku', $buku->id)
                            ->where('status_peminjaman', 'Dipinjam')
                            ->exists();

        if ($sedangPinjam) {
            return back()->with('error', 'Anda masih meminjam buku ini dan belum mengembalikannya.');
        }

        // 4. Proses Simpan
        DB::beginTransaction();
        try {
            // PERBAIKAN DI SINI: Tambahkan (int) agar terbaca sebagai angka
            $tanggal_pinjam  = Carbon::now();
            $tanggal_kembali = Carbon::now()->addDays((int) $request->durasi);

            // A. Simpan ke tabel peminjaman
            Peminjaman::create([
                'id_anggota'        => $user->id,
                'id_buku'           => $buku->id,
                'tanggal_pinjam'    => $tanggal_pinjam,
                'tanggal_kembali'   => $tanggal_kembali,
                'status_peminjaman' => 'Dipinjam',
                'denda'             => 0
            ]);

            // B. Kurangi Stok Buku
            $buku->decrement('stok');

            DB::commit();

            return redirect()->route('member.riwayat')
                ->with('success', 'Berhasil meminjam buku selama ' . $request->durasi . ' hari! Harap ambil buku di perpustakaan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}
