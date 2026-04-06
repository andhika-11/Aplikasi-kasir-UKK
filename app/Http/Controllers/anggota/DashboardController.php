<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

// Models
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Favorit;
use App\Models\Pengembalian; // Tambahan: Import model Pengembalian

class DashboardController extends Controller
{
    // =================================================================
    // 1. DASHBOARD UTAMA (DISESUAIKAN UNTUK BUKU POPULER)
    // =================================================================
  public function index()
    {
        $user = Auth::guard('anggota')->user();

        // Ambil 8 Buku Terbaru
        $buku_terbaru = Buku::with('kategoris')->latest()->take(8)->get();

        // Ambil 4 Buku Terlaris (Populer)
        // Dihitung dari total buku yang sedang dipinjam (peminjamans) + yang sudah dikembalikan (pengembalians)
        $buku_terlaris = Buku::with('kategoris')
            ->select('bukus.*')
            ->selectRaw('(
                (SELECT COUNT(*) FROM peminjamans WHERE peminjamans.id_buku = bukus.id) +
                (SELECT COUNT(*) FROM pengembalians WHERE pengembalians.id_buku = bukus.id)
            ) as peminjaman_count')
            ->orderByDesc('peminjaman_count') // Urutkan dari jumlah total terbanyak
            ->take(4) // Ambil 4 teratas (untuk Ranking 1-3 + 1 tambahan)
            ->get();

        return view('auth.anggota.dashboard', compact('user', 'buku_terbaru', 'buku_terlaris'));
    }

    // =================================================================
    // 2. MANAJEMEN PROFIL & PASSWORD
    // =================================================================
    public function editProfil()
    {
        $user = Auth::guard('anggota')->user();
        return view('auth.anggota.edit-profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::guard('anggota')->user();

        $request->validate([
            'nama_anggota' => 'required|string|max:255',
            'foto'         => 'nullable|image|max:2048',
        ]);

        if ($request->filled('current_password') || $request->filled('password')) {
            $request->validate([
                'current_password' => 'required',
                'password'         => 'required|min:8',
            ], [
                'current_password.required' => 'Password lama wajib diisi.',
                'password.required'         => 'Password baru wajib diisi.',
                'password.min'              => 'Password baru minimal 8 karakter.',
            ]);

            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password lama salah.'])->withInput();
            }

            $user->password = Hash::make($request->password);
        }

        $user->nama_anggota = $request->nama_anggota;

        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $filename = time() . '.' . $request->file('foto')->getClientOriginalExtension();
            $user->foto = $request->file('foto')->storeAs('foto_anggota', $filename, 'public');
        }

        $user->save();

        return redirect()->route('member.profil')->with('success', 'Profil berhasil diperbarui!');
    }

    // =================================================================
    // 3. RIWAYAT PEMINJAMAN (DIPERBARUI)
    // =================================================================
    public function riwayatPinjam()
    {
        $user = Auth::guard('anggota')->user();

        // 1. Ambil data buku yang MASIH DIPINJAM
        $peminjaman = Peminjaman::with('buku')
                    ->where('id_anggota', $user->id)
                    ->get()
                    ->map(function ($item) {
                        $item->status_peminjaman = 'Dipinjam';
                        $item->tanggal_pengembalian = null;
                        return $item;
                    });

        // 2. Ambil data buku yang SUDAH DIKEMBALIKAN
        $pengembalian = Pengembalian::with('buku')
                    ->where('id_anggota', $user->id)
                    ->get()
                    ->map(function ($item) {
                        $item->status_peminjaman = 'Kembali';
                        return $item;
                    });

        // 3. Gabungkan kedua koleksi data menjadi satu (Merge)
        $riwayat = $peminjaman->concat($pengembalian);

        // 4. Urutkan berdasarkan transaksi terbaru (tanggal pinjam)
        $riwayat = $riwayat->sortByDesc('tanggal_pinjam')->values();

        return view('auth.anggota.riwayat', compact('user', 'riwayat'));
    }
    // =================================================================
    // 4. DAFTAR BUKU (KATALOG)
    // =================================================================
    public function daftarBuku(Request $request)
    {
        $user = Auth::guard('anggota')->user();
        $kategoris = Kategori::all();
        $query = Buku::with('kategoris');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('penulis', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('kategori') && $request->kategori != null) {
            $query->whereHas('kategoris', function($q) use ($request) {
                $q->where('kategoris.id', $request->kategori);
            });
        }

        $bukus = $query->where('stok', '>', 0)
                       ->latest()
                       ->paginate(12);

        return view('auth.anggota.buku', compact('user', 'bukus', 'kategoris'));
    }

    // =================================================================
    // 5. PROSES PINJAM BUKU
    // =================================================================
    public function pinjamBuku(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'durasi'  => 'required|integer|min:1|max:30',
        ]);

        $user = Auth::guard('anggota')->user();
        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok < 1) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        $sedangPinjam = Peminjaman::where('id_anggota', $user->id)
                            ->where('id_buku', $buku->id)
                            ->where('status_peminjaman', 'Dipinjam')
                            ->exists();

        if ($sedangPinjam) {
            return back()->with('error', 'Anda masih meminjam buku ini dan belum mengembalikannya.');
        }

        DB::beginTransaction();
        try {
            $tanggal_pinjam  = Carbon::now();
            $tanggal_kembali = Carbon::now()->addDays((int) $request->durasi);

            Peminjaman::create([
                'id_anggota'        => $user->id,
                'id_buku'           => $buku->id,
                'tanggal_pinjam'    => $tanggal_pinjam,
                'tanggal_kembali'   => $tanggal_kembali,
                'status_peminjaman' => 'Dipinjam',
                'denda'             => 0
            ]);

            $buku->decrement('stok');

            DB::commit();

            return redirect()->route('member.riwayat')
                ->with('success', 'Berhasil meminjam buku selama ' . $request->durasi . ' hari!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    // =================================================================
    // 6. FITUR BUKU FAVORIT
    // =================================================================
    public function toggleFavorit($id_buku)
    {
        $user = Auth::guard('anggota')->user();

        $cekFavorit = Favorit::where('anggota_id', $user->id)
                             ->where('buku_id', $id_buku)
                             ->first();

        if ($cekFavorit) {
            $cekFavorit->delete();
            return back()->with('success', 'Buku dihapus dari daftar favorit.');
        } else {
            Favorit::create([
                'anggota_id' => $user->id,
                'buku_id'    => $id_buku
            ]);
            return back()->with('success', 'Buku ditambahkan ke favorit!');
        }
    }

    public function daftarFavorit()
    {
        $user = Auth::guard('anggota')->user();
        $favorits = Favorit::with(['buku.kategoris'])
                           ->where('anggota_id', $user->id)
                           ->latest()
                           ->get();

        return view('auth.anggota.favorit', compact('user', 'favorits'));
    }
}
