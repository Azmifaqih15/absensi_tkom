<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi saat user klik tombol Login.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Ambil data user yang baru saja login
        $user = Auth::user();

        // Logika Redirect Berdasarkan Role
        if ($user->role === 'admin') {
            // Jika admin, arahkan ke dashboard admin
            return redirect()->intended(route('admin.dashboard', absolute: false));
        } elseif ($user->role === 'siswa') {
            // Jika siswa, arahkan ke dashboard siswa
            return redirect()->intended(route('siswa.dashboard', absolute: false));
        }

        // Default jika role tidak dikenali (fallback)
        return redirect()->intended('/');
    }

    /**
     * Proses Logout.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}