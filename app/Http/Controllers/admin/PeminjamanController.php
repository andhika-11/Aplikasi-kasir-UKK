<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Buku;
use App\Models\Anggota;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // HALAMAN 1: DAFTAR PEMINJAMAN
    public function index()
    {
        $peminjaman = Peminjaman::with(['anggota', 'buku'])->latest()->get();
        return view('auth.admin.peminjaman.index', compact('peminjaman'));
    }

    // HALAMAN 2: RIWAYAT PENGEMBALIAN
    public function pengembalian()
    {
        $peminjaman = Pengembalian::with(['anggota', 'buku'])->latest()->get();
        return view('auth.admin.peminjaman.pengembalian', compact('peminjaman'));
    }

    public function create()
    {
        $bukus = Buku::where('stok', '>', 0)->get();
        $anggotas = Anggota::all();
        return view('auth.admin.peminjaman.create', compact('bukus', 'anggotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_anggota'     => 'required|exists:anggotas,id',
            'id_buku'        => 'required|array',
            'id_buku.*'      => 'exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        foreach ($request->id_buku as $bookId) {
            $buku = Buku::findOrFail($bookId);
            if ($buku->stok < 1) {
                return back()->withErrors(['stok' => "Stok buku '{$buku->judul}' habis!"])->withInput();
            }
        }

        foreach ($request->id_buku as $bookId) {
            $buku = Buku::findOrFail($bookId);
            $buku->decrement('stok');

            Peminjaman::create([
                'id_anggota'        => $request->id_anggota,
                'id_buku'           => $bookId,
                'tanggal_pinjam'    => $request->tanggal_pinjam,
                'tanggal_kembali'   => $request->tanggal_kembali,
                'status_peminjaman' => 'Dipinjam',
                'denda'             => 0
            ]);
        }

        return redirect()->route('admin.peminjaman.index')->with('success', 'Transaksi berhasil!');
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $bukus = Buku::where('stok', '>', 0)->orWhere('id', $peminjaman->id_buku)->get();
        $anggotas = Anggota::all();

        return view('auth.admin.peminjaman.edit', compact('peminjaman', 'bukus', 'anggotas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_anggota'     => 'required',
            'id_buku'        => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        if ($request->id_buku != $peminjaman->id_buku) {
            $bukuLama = Buku::find($peminjaman->id_buku);
            if ($bukuLama) $bukuLama->increment('stok');

            $bukuBaru = Buku::findOrFail($request->id_buku);
            if ($bukuBaru->stok < 1) {
                if ($bukuLama) $bukuLama->decrement('stok');
                return back()->withErrors(['stok' => 'Stok buku pengganti habis!']);
            }
            $bukuBaru->decrement('stok');
        }

        $peminjaman->update([
            'id_anggota'      => $request->id_anggota,
            'id_buku'         => $request->id_buku,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
        ]);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Data diperbarui!');
    }

    /**
     * --- PERBAIKAN UTAMA ADA DI SINI ---
     */
    public function kembalikan($id)
    {
        // 1. Cari Data Peminjaman
        $pinjam = Peminjaman::findOrFail($id);

        // 2. Hitung Denda
        $tgl_kembali_aktual = Carbon::now();
        $tgl_batas_kembali  = Carbon::parse($pinjam->tanggal_kembali);

        $denda = 0;
        if ($tgl_kembali_aktual->startOfDay()->gt($tgl_batas_kembali->startOfDay())) {
            $selisih_hari = $tgl_kembali_aktual->diffInDays($tgl_batas_kembali);
            $denda = $selisih_hari * 5000;
        }

        // 3. COPY DATA ke Tabel Pengembalian
        // PERBAIKAN: Mengganti key 'tanggal_pinjam' menjadi 'tanggal_pinjam_dulu'
        // Sesuai dengan nama kolom di database Anda yang menyebabkan error.
        Pengembalian::create([
            'id_anggota'              => $pinjam->id_anggota,
            'id_buku'                 => $pinjam->id_buku,

            // INI YANG SEBELUMNYA SALAH NAMA KOLOM
            'tanggal_pinjam_dulu'     => $pinjam->tanggal_pinjam,

            'tanggal_kembali_rencana' => $pinjam->tanggal_kembali, // Pastikan kolom ini ada di DB pengembalians
            'tanggal_dikembalikan'    => $tgl_kembali_aktual->toDateString(),
            'denda'                   => $denda
        ]);

        // 4. Kembalikan Stok Buku
        if ($pinjam->buku) {
            $pinjam->buku->increment('stok');
        }

        // 5. HAPUS Data dari Tabel Peminjaman
        $pinjam->delete();

        // 6. Redirect
        $pesan = 'Buku dikembalikan. Data dipindah ke Riwayat.';
        if ($denda > 0) {
            $pesan .= ' Denda: Rp ' . number_format($denda);
        }

        return redirect()->route('admin.peminjaman.index')->with('success', $pesan);
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();
        return back()->with('success', 'Data dihapus.');
    }
}
