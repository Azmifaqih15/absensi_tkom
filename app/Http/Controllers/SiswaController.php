<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Absensi;
use App\Models\Izin;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    /**
     * DASHBOARD SISWA
     */
    public function index()
    {
        $user = Auth::user();
        $siswa = Siswa::with('kelas')->where('user_id', $user->id)->first();
        $hariIni = Carbon::now()->translatedFormat('l');
        
        $absenMasuk = Absensi::where('siswa_id', $siswa->id)
            ->whereDate('waktu_absen', Carbon::today())
            ->where('tipe', 'masuk')
            ->first();

        $absenPulang = Absensi::where('siswa_id', $siswa->id)
            ->whereDate('waktu_absen', Carbon::today())
            ->where('tipe', 'pulang')
            ->first();

        $jadwalSekarang = Jadwal::with('mataPelajaran')
            ->where('kelas_id', $siswa->kelas_id)
            ->where('hari', $hariIni)
            ->whereTime('jam_mulai', '<=', now()->format('H:i:s'))
            ->whereTime('jam_selesai', '>=', now()->format('H:i:s'))
            ->first();

        // ==========================================
        // PERBAIKAN LOGIKA STATISTIK (SINKRON DENGAN ADMIN)
        // Tambahan variasi huruf besar/kecil agar tidak ada yang terlewat
        // ==========================================

        // 1. Hitung Hadir & Terlambat
        $totalHadir = Absensi::where('siswa_id', $siswa->id)
            ->where('tipe', 'masuk')
            ->whereIn('status', ['hadir', 'terlambat', 'Hadir', 'Terlambat']) 
            ->count();

        // 2. Hitung Alpha
        $totalAlpha = Absensi::where('siswa_id', $siswa->id)
            ->where('tipe', 'masuk')
            ->whereIn('status', ['alpha', 'alpa', 'Alpha', 'Alpa'])
            ->count();

        // 3. Hitung Izin & Sakit
        $totalIzin = Absensi::where('siswa_id', $siswa->id)
            ->where('tipe', 'masuk')
            ->whereIn('status', ['izin', 'sakit', 'Izin', 'Sakit'])
            ->count();

        return view('siswa.dashboard', compact(
            'siswa', 
            'absenMasuk', 
            'absenPulang', 
            'jadwalSekarang',
            'totalHadir',
            'totalAlpha',
            'totalIzin'
        ));
    }

    /**
     * RIWAYAT KEHADIRAN
     */
    public function riwayat()
    {
        $siswa = Auth::user()->siswa;
        $riwayat = Absensi::with('jadwal.mataPelajaran')
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->paginate(10);

        return view('siswa.riwayat', compact('riwayat'));
    }

    /**
     * FORM PENGAJUAN IZIN / SAKIT
     */
    public function createIzin()
    {
        return view('siswa.izin.create');
    }

    /**
     * SIMPAN PENGAJUAN IZIN / SAKIT
     */
    public function storeIzin(Request $request)
    {
        // 1. Validasi Inputan Form
        $request->validate([
            'jenis' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'required|string',
            // Pastikan form HTML pake 'name="foto"' atau ubah nama di sini sesuai HTML-nya
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048', 
        ]);

        $siswa = Auth::user()->siswa;
        $path = null;

        // 2. Handle Upload Foto
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('bukti_izin', 'public');
        }

        // 3. Simpan ke Database
        Izin::create([
            'siswa_id' => $siswa->id,
            'jenis' => $request->jenis,
            'tanggal_mulai' => $request->tanggal_mulai, 
            'tanggal_selesai' => $request->tanggal_selesai, 
            'keterangan' => $request->keterangan,
            'foto_surat' => $path, 
            'status_persetujuan' => 'pending',
        ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Pengajuan izin berhasil dikirim. Menunggu verifikasi admin.');
    }
}