<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // Tambahkan ini agar tidak error di bagian 'user'

// Import Semua Controller
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\LaporanController;
use App\Models\Absensi;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. ROUTE UMUM (Guest)
Route::get('/', function () {
    return redirect()->route('login');
});

// Route Autentikasi bawaan Laravel Breeze
require __DIR__.'/auth.php';

// 2. ROUTE TERPROTEKSI (Harus Login)
Route::middleware(['auth'])->group(function () {

    /**
     * TRAFFIC CONTROLLER
     * Mengatasi error 'Route [dashboard] not defined'
     */
    Route::get('/dashboard', function () {
        $user = Auth::user(); // Menggunakan Facade Auth agar lebih aman dari error

        if ($user && $user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('siswa.dashboard');
    })->name('dashboard');

    /**
     * GRUP RUTE KHUSUS ADMIN
     */
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        
        // Dashboard & Ringkasan
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

        // Manajemen Siswa
        Route::get('/siswa', [AdminController::class, 'siswaIndex'])->name('admin.siswa');
        Route::get('/siswa/tambah', [AdminController::class, 'create'])->name('admin.siswa.create');
        Route::post('/siswa/simpan', [AdminController::class, 'store'])->name('admin.siswa.store');
        
        // Fitur Hapus Siswa
        Route::delete('/siswa/hapus/{id}', [AdminController::class, 'destroy'])->name('admin.siswa.destroy');
        
        // Fitur Edit & Update Siswa (Termasuk Password)
        Route::get('/siswa/edit/{id}', [AdminController::class, 'edit'])->name('admin.siswa.edit');
        Route::put('/siswa/update/{id}', [AdminController::class, 'update'])->name('admin.siswa.update');
        
        // Pengaturan Profil Admin
        Route::get('/profil', [AdminController::class, 'profile'])->name('admin.profile');
        Route::put('/profil/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
        
        // ==========================================
        // DATA MASTER (Kelas, Mapel, Jadwal)
        // ==========================================
        Route::get('/kelas', [AdminController::class, 'kelas'])->name('admin.kelas');
        
        // CRUD Mata Pelajaran
        Route::get('/mapel', [AdminController::class, 'mapel'])->name('admin.mapel');
        Route::post('/mapel/simpan', [AdminController::class, 'storeMapel'])->name('admin.mapel.store');
        Route::delete('/mapel/hapus/{id}', [AdminController::class, 'destroyMapel'])->name('admin.mapel.destroy');

        // CRUD Jadwal Pelajaran
        Route::get('/jadwal', [AdminController::class, 'jadwal'])->name('admin.jadwal');
        Route::post('/jadwal/simpan', [AdminController::class, 'storeJadwal'])->name('admin.jadwal.store');
        Route::delete('/jadwal/hapus/{id}', [AdminController::class, 'destroyJadwal'])->name('admin.jadwal.destroy');
        // ==========================================

        // Monitoring & Rekapitulasi
        Route::get('/rekap', [AdminController::class, 'rekap'])->name('admin.rekap');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
        
        // Fitur Ekspor
        Route::get('/export-excel', [AdminController::class, 'exportExcel'])->name('admin.export.excel');
        Route::get('/export-pdf', [AdminController::class, 'exportPdf'])->name('admin.export.pdf');

        // Verifikasi Izin/Sakit (Tahap 8)
        Route::get('/verifikasi-izin', [AdminController::class, 'izinIndex'])->name('admin.izin.index');
        Route::post('/verifikasi-izin/update/{id}', [AdminController::class, 'izinUpdate'])->name('admin.izin.update');

        /**
         * API Monitoring Real-time (Tahap 10)
         * Digunakan untuk Dashboard AJAX Polling
         */
        Route::get('/api/latest-scan', function() {
            return Absensi::with('siswa.kelas')
                    ->whereNotNull('foto_scan')
                    ->latest()
                    ->take(4)
                    ->get()
                    ->map(function($item) {
                        // Menambahkan format waktu agar mudah dibaca JavaScript
                        $item->waktu_absen_format = $item->waktu_absen->format('H:i:s');
                        return $item;
                    });
        })->name('api.latest.scan');
    });

    /**
     * GRUP RUTE KHUSUS SISWA
     */
    Route::middleware(['role:siswa'])->prefix('siswa')->group(function () {
        
        // Dashboard Siswa (Menampilkan statistik pribadi) - SUDAH DIPERBAIKI DI SINI
        Route::get('/dashboard', [SiswaController::class, 'index'])->name('siswa.dashboard');

        // Aksi Presensi (GPS & Geofencing)
        Route::post('/absen/masuk', [AbsensiController::class, 'absenMasuk'])->name('absen.masuk');
        Route::post('/absen/mapel', [AbsensiController::class, 'absenMapel'])->name('absen.mapel');
        Route::post('/absen/pulang', [AbsensiController::class, 'absenPulang'])->name('absen.pulang');

        // Fitur Izin/Sakit
        Route::get('/izin/ajukan', [IzinController::class, 'create'])->name('siswa.izin.create');
        Route::post('/izin/simpan', [IzinController::class, 'store'])->name('siswa.izin.store');

        // Riwayat Kehadiran Pribadi
        Route::get('/riwayat', [SiswaController::class, 'riwayat'])->name('siswa.riwayat');
    });

});