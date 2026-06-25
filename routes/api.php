<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController; // Pastikan memanggil AdminController

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini tempat mendaftarkan rute API untuk aplikasi Anda.
| Rute-rute ini otomatis mendapatkan prefix "/api".
|
*/

// Endpoint Utama untuk menerima sinkronisasi data absensi dari script Python
// Alamat URL yang ditembak Python nanti: http://[IP_LAPTOP_SERVER]:8000/api/sinkron-absen
Route::post('/sinkron-absen', [AdminController::class, 'sinkronAbsen']);

// Rute bawaan untuk cek user
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});