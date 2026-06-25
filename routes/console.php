<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

// Perintah bawaan untuk menginspirasi
Artisan::command('inspire', function () {
    $this->comment(Illuminate\Foundation\Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * PENJADWALAN OTOMATIS (TASK SCHEDULING)
 * Bagian ini mengatur kapan perintah Auto-Alpha dijalankan.
 */

// Menjalankan sapu bersih Alpha otomatis setiap hari pada jam 16:00 sore
// (Komandan bisa mengubah angka '16:00' menyesuaikan jam pulang sekolah)
Schedule::command('app:tutup-absensi-siswa')->dailyAt('15.30');

/**
 * Opsional: Jika Anda ingin menjalankan pembersihan log setiap minggu
 * (Dimatikan sementara agar tidak error jika command logs:clear belum dibuat)
 */
// Schedule::command('logs:clear')->weekly();