<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleManager
{
    /**
     * Menangani permintaan yang masuk.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role  Peran yang diizinkan (admin atau siswa)
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. Cek apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Ambil peran pengguna yang sedang login
        $userRole = Auth::user()->role;

        /**
         * 3. Validasi Peran:
         * Jika peran pengguna TIDAK sesuai dengan parameter $role yang dikirim dari route,
         * maka mereka akan dilempar (redirect) ke dashboard masing-masing.
         */
        if ($userRole !== $role) {
            if ($userRole === 'admin') {
                return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman siswa.');
            }

            if ($userRole === 'siswa') {
                return redirect()->route('siswa.dashboard')->with('error', 'Akses ditolak! Halaman ini khusus untuk Admin.');
            }
        }

        // Jika peran sesuai, lanjutkan ke rute yang diminta
        return $next($request);
    }
}