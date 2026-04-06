<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /**
     * Menampilkan daftar buku
     */
    public function index(Request $request)
    {
        $query = Buku::with('kategoris')->latest();

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->whereHas('kategoris', function ($q) use ($request) {
                $q->where('kategoris.id', $request->category);
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $buku = $query->get();
        $kategori_list = Kategori::all();

        return view('auth.admin.buku.index', compact('buku', 'kategori_list'));
    }

    /**
     * Simpan Buku Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'penulis'   => 'required|string|max:255',
            'penerbit'  => 'required|string|max:255',
            'tahun'     => 'required|numeric',
            'stok'      => 'required|numeric',
            'deskripsi' => 'nullable|string',
            // UBAH DARI 'required' KE 'nullable'
            'cover'     => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
            'kategoris' => 'required|array|min:1',
        ], [
            'cover.max' => 'Ukuran cover tidak boleh lebih dari 10 MB!',
        ]);

        $path = null;

        // Cek apakah ada file cover yang diupload
        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('buku', 'public');
        }

        $buku = Buku::create([
            'cover'     => $path, // Akan berisi path gambar atau null
            'judul'     => $request->judul,
            'penulis'   => $request->penulis,
            'penerbit'  => $request->penerbit,
            'tahun'     => $request->tahun,
            'stok'      => $request->stok,
            'deskripsi' => $request->deskripsi
        ]);

        $buku->kategoris()->attach($request->kategoris);

        return redirect()->route('admin.buku.index')->with(['success' => 'Buku Berhasil Disimpan!']);
    }

    /**
     * Tampilkan Form Edit
     */
    public function edit($id)
    {
        $buku = Buku::with('kategoris')->findOrFail($id);
        $kategori_list = Kategori::all();
        return view('auth.admin.buku.edit', compact('buku', 'kategori_list'));
    }

    /**
     * Update Buku
     */
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'judul'     => 'required|string|max:255',
            'penulis'   => 'required|string|max:255',
            'penerbit'  => 'required|string|max:255',
            'tahun'     => 'required|numeric',
            'stok'      => 'required|numeric',
            'deskripsi' => 'nullable|string',
            // Tetap nullable untuk update
            'cover'     => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
            'kategoris' => 'required|array|min:1',
        ], [
            'cover.max' => 'Ukuran cover tidak boleh lebih dari 10 MB!',
        ]);

        $data = $request->except(['cover', 'kategoris']);

        if ($request->hasFile('cover')) {
            // Hapus gambar lama jika ada
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }
            // Simpan gambar baru
            $data['cover'] = $request->file('cover')->store('buku', 'public');
        }

        $buku->update($data);
        $buku->kategoris()->sync($request->kategoris);

        return redirect()->route('admin.buku.index')->with(['success' => 'Buku Berhasil Diupdate!']);
    }

    /**
     * Hapus Buku
     */
   public function destroy($id)
{
    $buku = Buku::findOrFail($id);

    // Hapus data anak-anaknya dulu (Manual Delete di tabel berelasi)
    // Pastikan Anda mengimport DB di atas: use Illuminate\Support\Facades\DB;

    // 1. Hapus riwayat pengembalian buku ini
    \Illuminate\Support\Facades\DB::table('pengembalians')->where('id_buku', $id)->delete();

    // 2. Hapus riwayat peminjaman buku ini
    \Illuminate\Support\Facades\DB::table('peminjamans')->where('id_buku', $id)->delete();

    // 3. Baru hapus bukunya
    $buku->delete();

    return redirect()->route('admin.buku.index')->with('success', 'Buku dan seluruh riwayatnya berhasil dihapus!');
}
}
