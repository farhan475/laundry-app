<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  // Parameter untuk menampung role yang diizinkan
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek dulu apakah user sudah login
        if (!Auth::check()) {
            // Jika belum, lempar ke halaman login
            return redirect()->route('login');
        }

        // Ambil role dari user yang sedang login
        $userRole = Auth::user()->role;

        // Cek apakah role user ada di dalam daftar role yang diizinkan ($roles)
        if (in_array($userRole, $roles, true)) {
            // Jika diizinkan, lanjutkan permintaan ke halaman yang dituju
            return $next($request); 
        }

        // Jika tidak diizinkan, gagalkan permintaan dan tampilkan halaman error 403 (Forbidden)
        abort(403, 'AKSES DITOLAK: ANDA TIDAK MEMILIKI HAK UNTUK MENGAKSES HALAMAN INI.');
    }
}