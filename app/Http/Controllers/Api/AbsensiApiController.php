<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Absensi;
use App\Models\Jadwal;
use Carbon\Carbon;

class AbsensiApiController extends Controller
{
    public function sinkron(Request $request)
    {
        // 1. Validasi data
        $request->validate([
            'nama' => 'required|string', 
            'waktu_absen' => 'required|date_format:Y-m-d H:i:s', 
            'tipe' => 'required|in:masuk,mapel,pulang',
            'jadwal_id' => 'required_if:tipe,mapel', 
            'nama_mapel' => 'nullable|string'       
        ]);

        // 2. Cari Siswa berdasarkan nama (Pastikan kolom di tb_siswa memang bernama 'nama')
        $nama_bersih = trim($request->nama);
        // Kita cari di kolom 'nama_lengkap' sesuai dengan struktur database kamu
$siswa = Siswa::where('nama_lengkap', 'LIKE', "%{$nama_bersih}%")->first();
        
        if (!$siswa) {
            return response()->json([
                'status' => 'error',
                'message' => "Siswa dengan nama '{$nama_bersih}' tidak ditemukan."
            ], 404);
        }

        $waktuAbsenAlat = Carbon::parse($request->waktu_absen);
        $tanggalAbsen = $waktuAbsenAlat->toDateString();

        // 3. Cek Duplikat Absen
        $queryCek = Absensi::where('siswa_id', $siswa->id)
            ->whereDate('waktu_absen', $tanggalAbsen)
            ->where('tipe', $request->tipe);

        if ($request->tipe == 'mapel') {
            $queryCek->where('jadwal_id', $request->jadwal_id);
        }

        if ($queryCek->exists()) {
            return response()->json([
                'status' => 'warning', 
                'message' => 'Data absen sudah ada untuk hari ini.'
            ], 200);
        }

        // 4. Tentukan Status & Keterangan
        $statusAbsen = 'hadir';
        $jadwalId = ($request->tipe == 'mapel') ? $request->jadwal_id : null;
        $keterangan = $request->nama_mapel ?? 'Sinkronisasi dari Raspberry Pi';

        if ($request->tipe == 'masuk') {
            if ($waktuAbsenAlat->gt(Carbon::parse($tanggalAbsen . ' 07:00:00'))) {
                $statusAbsen = 'terlambat';
            }
        }

        // 5. Simpan ke Database
        Absensi::create([
            'siswa_id' => $siswa->id,
            'jadwal_id' => $jadwalId,
            'tipe' => $request->tipe,
            'status' => $statusAbsen,
            'waktu_absen' => $request->waktu_absen, 
            'keterangan' => $keterangan
        ]);

        return response()->json([
            'status' => 'success', 
            'message' => 'Berhasil absen untuk ' . $siswa->nama 
        ], 201);
    }
}