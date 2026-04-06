<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <--- WAJIB TAMBAHKAN INI
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Sekarang Auth::guard() tidak akan error lagi
        if (!Auth::guard('admin')->check()) {
            if (Auth::guard('anggota')->check()) {
                return redirect()->route('anggota.dashboard')->with('error', 'Anda tidak memiliki hak akses Admin!');
            }
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        return $next($request);
    }
}
