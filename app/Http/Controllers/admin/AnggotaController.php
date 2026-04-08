<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Kelas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException; // Menangani error database

class AnggotaController extends Controller
{
    // --- HALAMAN UTAMA (DAFTAR ANGGOTA) ---
    public function index(Request $request)
    {
        $query = Anggota::latest();

        // Logika Pencarian (Nama atau NIS)
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama_anggota', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
            });
        }

        // Logika Filter Kelas
        if ($request->filled('kelas') && $request->kelas !== 'Semua Kelas') {
            $query->where('kelas', $request->kelas);
        }

        $anggota = $query->get();
        $data_kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        return view('auth.admin.anggota.index', compact('anggota', 'data_kelas'));
    }

    // --- HALAMAN EDIT ---
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        $data_kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        return view('auth.admin.anggota.edit', compact('anggota', 'data_kelas'));
    }

    // --- PROSES SIMPAN DATA ANGGOTA BARU ---
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nis'           => 'required|string|min:11|unique:anggotas,nis',
            'nama_anggota'  => 'required|string|max:255',
            'username'      => 'required|unique:anggotas,username',
            'password'      => 'required|min:8', // SUDAH DISESUAIKAN: Minimal 8 Karakter
            'kelas'         => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 2. Siapkan Data untuk Disimpan
        $data = [
            'nis'           => $request->nis,
            'nama_anggota'  => $request->nama_anggota,
            'username'      => $request->username,
            'password'      => Hash::make($request->password),
            'kelas'         => $request->kelas,
            'jenis_kelamin' => $request->jenis_kelamin,
        ];

        // 3. Proses Upload Foto (Jika Ada)
        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->file('foto')->getClientOriginalExtension();
            // Simpan ke storage/app/public/foto_anggota
            $path = $request->file('foto')->storeAs('foto_anggota', $filename, 'public');
            $data['foto'] = $path;
        }

        // 4. Simpan ke Database
        Anggota::create($data);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    // --- PROSES UPDATE DATA ANGGOTA ---
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        // 1. Validasi Input (Password & Foto bersifat Nullable/Opsional)
        $request->validate([
            // PERBAIKAN: Mengubah numeric menjadi string agar bisa input Varchar/Huruf
            'nis'           => 'required|string|min:11|unique:anggotas,nis,'.$id,
            'nama_anggota'  => 'required|string|max:255',
            'username'      => 'required|unique:anggotas,username,'.$id,
            'kelas'         => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'password'      => 'nullable|string|min:8', // Minimal 8 jika diisi
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 2. Siapkan Data Dasar
        $data = [
            'nis'           => $request->nis,
            'nama_anggota'  => $request->nama_anggota,
            'username'      => $request->username,
            'kelas'         => $request->kelas,
            'jenis_kelamin' => $request->jenis_kelamin,
        ];

        // 3. Cek apakah Password diubah?
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // 4.  ganti Foto?
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada di storage
            if ($anggota->foto && Storage::disk('public')->exists($anggota->foto)) {
                Storage::disk('public')->delete($anggota->foto);
            }

            // Upload foto baru
            $filename = time() . '.' . $request->file('foto')->getClientOriginalExtension();
            $data['foto'] = $request->file('foto')->storeAs('foto_anggota', $filename, 'public');
        }

        // 5. Update Database
        $anggota->update($data);

        return redirect()->route('admin.anggota.index')->with('success', 'Data anggota diperbarui!');
    }

    // --- PROSES HAPUS DATA ANGGOTA ---
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);

        try {
            // Hapus file foto dari storage jika ada
            if ($anggota->foto && Storage::disk('public')->exists($anggota->foto)) {
                Storage::disk('public')->delete($anggota->foto);
            }

            // Coba hapus data dari database
            $anggota->delete();

            return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil dihapus!');

        } catch (QueryException $e) {
            // PERBAIKAN: Jika error constraint violation (SQLSTATE 23000), cegah error dan kirim notif
            if ($e->getCode() == "23000") {
                return back()->with('error', 'Gagal dihapus! Anggota ini masih memiliki riwayat transaksi (Peminjaman/Pengembalian).');
            }

            // Jika ada error database lain
            return back()->with('error', 'Terjadi kesalahan pada database saat menghapus.');
        }
    }

    // =================================================================
    // TAMBAHAN: PROSES SIMPAN KELAS BARU (DARI MODAL)
    // =================================================================
    public function storeKelas(Request $request)
    {
        // 1. Validasi input nama kelas agar tidak boleh kosong dan harus unik
        $request->validate([
            'nama_kelas' => 'required|string|max:255|unique:kelas,nama_kelas',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique'   => 'Nama kelas ini sudah ada di dalam sistem.',
        ]);

        // 2. Simpan kelas ke dalam database
        Kelas::create([
            'nama_kelas' => strtoupper($request->nama_kelas) // Disimpan dalam huruf kapital agar rapi
        ]);

        // 3. Kembalikan pengguna ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Kelas baru berhasil ditambahkan!');
    }
}
