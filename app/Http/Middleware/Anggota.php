<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <--- WAJIB TAMBAHKAN INI
use Symfony\Component\HttpFoundation\Response;

class Anggota
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('anggota')->check()) {
            if (Auth::guard('admin')->check()) {
                return redirect()->route('admin.dashboard')->with('error', 'Admin tidak diizinkan masuk ke halaman Anggota!');
            }
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        return $next($request);
    }
}
