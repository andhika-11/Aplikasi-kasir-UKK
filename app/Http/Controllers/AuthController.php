<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Anggota;
use App\Models\Kelas;

class AuthController extends Controller
{
    // =================================================================
    // 1. FITUR LOGIN
    // =================================================================

    // Tampilkan Form Login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses Login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        // --- CEK LOGIN ADMIN ---
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        // --- CEK LOGIN ANGGOTA ---
        if (Auth::guard('anggota')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('member.dashboard'));
        }

        // Jika gagal
        return back()->withErrors([
            'username' => 'Username atau password yang Anda masukkan salah.',
        ])->withInput();
    }

    // =================================================================
    // 2. FITUR REGISTER
    // =================================================================
    // Tampilkan Form Register
    public function showRegisterForm()
    {
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('auth.register', compact('kelas'));
    }

    // Proses Simpan Pendaftaran & AUTO LOGIN
    public function register(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nis'           => 'required|unique:anggotas,nis|min:11',
            'nama_anggota'  => 'required|string|max:255',
            'username'      => 'required|unique:anggotas,username',
            'password'      => 'required|min:8',
            'kelas'         => 'required',
            'jenis_kelamin' => 'required|in:L,P',
        ], [
            'nis.unique'      => 'NIS sudah terdaftar.',
            'username.unique' => 'Username sudah digunakan, silakan pilih yang lain.',
            'password.min'    => 'Password minimal 8 karakter.',
        ]);

        // 2. Simpan Data ke Database (Tampung ke variabel $anggota)
        $anggota = Anggota::create([
            'nis'           => $request->nis,
            'nama_anggota'  => $request->nama_anggota,
            'username'      => $request->username,
            'password'      => Hash::make($request->password),
            'kelas'         => $request->kelas,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        // 3. AUTO LOGIN (Login Otomatis)
        // Menggunakan guard 'anggota' untuk meloginkan data yang baru dibuat
        Auth::guard('anggota')->login($anggota);

        // 4. Redirect Langsung ke Dashboard Anggota
        return redirect()->route('member.dashboard')->with('success', 'Registrasi berhasil! Selamat datang di Perpustakaan.');
    }

    // =================================================================
    // 3. FITUR LOGOUT
    // =================================================================
    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('anggota')->check()) {
            Auth::guard('anggota')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
