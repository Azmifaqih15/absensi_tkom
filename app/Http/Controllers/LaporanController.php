<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::all();
        $selected_kelas = $request->get('kelas_id');
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $laporan = [];

        if ($selected_kelas) {
            $siswas = Siswa::where('kelas_id', $selected_kelas)->get();

            foreach ($siswas as $siswa) {
                $laporan[] = [
                    'nama' => $siswa->nama_lengkap,
                    'nis'  => $siswa->nis,
                    'hadir'=> Absensi::where('siswa_id', $siswa->id)->whereMonth('waktu_absen', $bulan)->whereYear('waktu_absen', $tahun)->where('status', 'hadir')->count(),
                    'terlambat' => Absensi::where('siswa_id', $siswa->id)->whereMonth('waktu_absen', $bulan)->whereYear('waktu_absen', $tahun)->where('status', 'terlambat')->count(),
                    'sakit' => Absensi::where('siswa_id', $siswa->id)->whereMonth('waktu_absen', $bulan)->whereYear('waktu_absen', $tahun)->where('status', 'sakit')->count(),
                    'izin'  => Absensi::where('siswa_id', $siswa->id)->whereMonth('waktu_absen', $bulan)->whereYear('waktu_absen', $tahun)->where('status', 'izin')->count(),
                    'alpa'  => Absensi::where('siswa_id', $siswa->id)->whereMonth('waktu_absen', $bulan)->whereYear('waktu_absen', $tahun)->where('status', 'alpa')->count(),
                ];
            }
        }

        return view('admin.laporan.index', compact('kelas', 'laporan', 'bulan', 'tahun', 'selected_kelas'));
    }
}