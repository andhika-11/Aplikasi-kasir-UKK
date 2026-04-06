<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar kategori.
     * Support: HTML View (Load Awal) & JSON (Live Search AJAX).
     */
    public function index(Request $request)
    {
        // 1. Siapkan Query Dasar + Hitung Jumlah Buku
        $query = Kategori::withCount('bukus');

        // 2. Logika Pencarian (Jika ada input search)
        if ($request->has('search') && $request->filled('search')) {
            $query->where('nama_kategori', 'like', '%' . $request->search . '%');
        }

        // 3. Logika Pengurutan (Berdasarkan Pilihan Dropdown)
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'terbanyak':
                    // Urutkan berdasarkan jumlah buku (banyak ke sedikit)
                    $query->orderBy('bukus_count', 'desc');
                    break;
                case 'sedikit':
                    // Urutkan berdasarkan jumlah buku (sedikit ke banyak)
                    $query->orderBy('bukus_count', 'asc');
                    break;
                case 'a-z':
                    // Urutkan Abjad A-Z
                    $query->orderBy('nama_kategori', 'asc');
                    break;
                case 'z-a':
                    // Urutkan Abjad Z-A
                    $query->orderBy('nama_kategori', 'desc');
                    break;
                default:
                    // Default: Terbaru dibuat
                    $query->latest();
                    break;
            }
        } else {
            // Default jika tidak ada filter sort
            $query->latest();
        }

        // 4. Eksekusi Query
        $kategoris = $query->get();

        // 5. Cek Request AJAX (PENTING UNTUK LIVE SEARCH)
        // Jika request dari JavaScript, kirimkan JSON (Data Mentah)
        if ($request->ajax()) {
            return response()->json($kategoris);
        }

        // Jika request biasa (reload halaman), kirimkan View HTML
        return view('auth.admin.kategori.index', compact('kategoris'));
    }

    /**
     * Menyimpan kategori baru (Support Banyak Data Sekaligus).
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori'   => 'required|array',
            'nama_kategori.*' => 'required|string|max:255',
        ], [
            'nama_kategori.required' => 'Mohon isi minimal satu kategori.',
            'nama_kategori.*.required' => 'Nama kategori tidak boleh kosong.',
        ]);

        $berhasil = 0;

        if ($request->has('nama_kategori')) {
            foreach ($request->nama_kategori as $nama) {
                $namaClean = trim($nama);
                if (!empty($namaClean)) {
                    // firstOrCreate untuk mencegah duplikat nama
                    $kategori = Kategori::firstOrCreate([
                        'nama_kategori' => $namaClean
                    ]);

                    if ($kategori->wasRecentlyCreated) {
                        $berhasil++;
                    }
                }
            }
        }

        if ($berhasil > 0) {
            return redirect()->route('admin.kategori.index')
                             ->with('success', $berhasil . ' Kategori baru berhasil ditambahkan!');
        } else {
            return redirect()->route('admin.kategori.index')
                             ->with('warning', 'Tidak ada kategori baru yang ditambahkan (mungkin nama kategori sudah ada sebelumnya).');
        }
    }

    /**
     * Menampilkan Detail Kategori & Bukunya
     */
    public function show(string $id)
    {
        $kategori = Kategori::with('bukus')->findOrFail($id);
        return view('auth.admin.kategori.show', compact('kategori'));
    }

    /**
     * Update kategori.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $id,
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori ini sudah ada.',
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('admin.kategori.index')
                         ->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Hapus kategori.
     */
    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);

        // Cek relasi buku sebelum menghapus
        if ($kategori->bukus()->count() > 0) {
            return back()->with('error', 'Gagal hapus! Kategori ini masih digunakan oleh beberapa buku.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
                         ->with('success', 'Kategori berhasil dihapus!');
    }
}
