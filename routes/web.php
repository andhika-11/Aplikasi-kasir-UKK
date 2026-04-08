<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// --- Controller Baru untuk Landing Page ---
use App\Http\Controllers\PublicController;

// --- Admin Controllers ---
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjaman;
use App\Http\Controllers\Admin\KategoriController; // <--- [PENTING] Tambahkan ini

// --- Anggota Controllers ---
use App\Http\Controllers\Anggota\DashboardController as AnggotaDashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ====================================================
// 1. HALAMAN UTAMA (LANDING PAGE)
// ====================================================
Route::get('/', [PublicController::class, 'index'])->name('landing');


// ====================================================
// 2. ROUTE TAMU (Hanya bisa diakses jika BELUM login)
// ====================================================
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Register (Daftar Akun)
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Logout (Bisa diakses oleh siapapun yang login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ====================================================
// 3. GROUP ADMIN (Hanya bisa diakses Admin)
// ====================================================
Route::middleware(['auth:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Manajemen Kategori
        Route::resource('kategori', KategoriController::class);

        // Manajemen Buku
        Route::resource('buku', BukuController::class);

        // Manajemen Anggota
        Route::resource('anggota', AnggotaController::class);

        // [BARU] Route Tambah Kelas (Ditangani oleh AnggotaController)
        Route::post('/kelas/store', [AnggotaController::class, 'storeKelas'])->name('kelas.store');

        // Custom Route Peminjaman Admin (Pengembalian)
        Route::get('/peminjaman/pengembalian', [AdminPeminjaman::class, 'pengembalian'])
             ->name('peminjaman.pengembalian');

        Route::put('/peminjaman/{id}/kembalikan', [AdminPeminjaman::class, 'kembalikan'])
             ->name('peminjaman.kembalikan');

        // Resource Peminjaman (CRUD Utama)
        Route::resource('peminjaman', AdminPeminjaman::class);
});


// ====================================================
// 4. GROUP ANGGOTA (Hanya bisa diakses Member)
// ====================================================
Route::middleware(['auth:anggota'])
    ->prefix('portal')
    ->name('member.') // Prefix nama route jadi 'member.'
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AnggotaDashboard::class, 'index'])->name('dashboard');

        // Profil & Password
        Route::get('/profil', [AnggotaDashboard::class, 'editProfil'])->name('profil');
        Route::put('/profil', [AnggotaDashboard::class, 'updateProfil'])->name('profil.update');

        // Fitur Lain
        Route::get('/riwayat', [AnggotaDashboard::class, 'riwayatPinjam'])->name('riwayat');

        // Halaman Buku (Versi Member/Logged In)
        Route::get('/buku', [AnggotaDashboard::class, 'daftarBuku'])->name('buku');

        // Proses Pinjam Buku
        Route::post('/pinjam', [AnggotaDashboard::class, 'pinjamBuku'])->name('pinjam.store');

        // ==========================================
        //  FITUR FAVORIT
        // ==========================================

        // 1. Aksi Klik Tombol Love (Toggle)
        Route::post('/buku/{id}/favorit', [AnggotaDashboard::class, 'toggleFavorit'])->name('favorit.toggle');

        // 2. Halaman List Favorit Saya
        Route::get('/favorit-saya', [AnggotaDashboard::class, 'daftarFavorit'])->name('favorit.index');

});
