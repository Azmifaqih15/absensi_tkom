<?php

namespace App\Http\Controllers;

// Import Model
use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Jadwal;

// Import bawaan Laravel
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AbsensiController extends Controller
{
    /**
     * Menampilkan Dashboard Utama Siswa (Tampilan Ringkasan dengan Alpha)
     */
    public function index()
    {
        // 1. Cari data profil siswa berdasarkan user yang sedang login
        $siswa = Siswa::where('user_id', Auth::id())->first();

        // Jika data siswa tidak ditemukan (mencegah error)
        if (!$siswa) {
            return redirect('/')->with('error', 'Profil siswa tidak ditemukan. Silakan hubungi Admin.');
        }

        // 2. Hitung statistik kehadiran siswa ini khusus di BULAN SEKARANG
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        // Hitung total hadir masuk pagi (status: hadir)
        $hadir = Absensi::where('siswa_id', $siswa->id)
                        ->where('tipe', 'masuk')
                        ->where('status', 'hadir')
                        ->whereMonth('waktu_absen', $bulanIni)
                        ->whereYear('waktu_absen', $tahunIni)
                        ->count();

        // Hitung total Alpha (tanpa keterangan)
        $alpha = Absensi::where('siswa_id', $siswa->id)
                        ->whereIn('status', ['alpa', 'alpha'])
                        ->whereMonth('waktu_absen', $bulanIni)
                        ->whereYear('waktu_absen', $tahunIni)
                        ->count();

        // Hitung total konfirmasi izin
        $izin = Absensi::where('siswa_id', $siswa->id)
                        ->where('status', 'izin')
                        ->whereMonth('waktu_absen', $bulanIni)
                        ->whereYear('waktu_absen', $tahunIni)
                        ->count();

        // Hitung total konfirmasi sakit
        $sakit = Absensi::where('siswa_id', $siswa->id)
                        ->where('status', 'sakit')
                        ->whereMonth('waktu_absen', $bulanIni)
                        ->whereYear('waktu_absen', $tahunIni)
                        ->count();

        // 3. Tampilkan halaman dashboard siswa dengan membawa data statistik
        return view('siswa.dashboard', compact('hadir', 'alpha', 'izin', 'sakit'));
    }

    /**
     * =========================================================================
     * FUNGSI LAMA (ABSEN VIA WEB MANUAL)
     * Tetap dibiarkan agar tidak error di routes/web.php
     * =========================================================================
     */

    /**
     * 1. ABSENSI JAM MASUK (TANPA RADIUS JARAK & DENGAN WA)
     */
    public function absenMasuk(Request $request)
    {
        // Validasi koordinat dimatikan agar bebas jarak
        // $request->validate([
        //     'lat' => 'required',
        //     'lng' => 'required',
        // ]);

        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->first();
        $sekarang = Carbon::now();
        
        // Konfigurasi jam masuk (07:00)
        $jamMasukSekolah = Carbon::createFromTimeString('07:00:00');

        // Cek double absen
        $cek = Absensi::where('siswa_id', $siswa->id)
            ->whereDate('waktu_absen', Carbon::today())
            ->where('tipe', 'masuk')
            ->first();

        if ($cek) {
            return back()->with('error', 'Anda sudah melakukan absen masuk hari ini.');
        }

        $status = $sekarang->gt($jamMasukSekolah) ? 'terlambat' : 'hadir';

        Absensi::create([
            'siswa_id' => $siswa->id,
            'tipe' => 'masuk',
            'status' => $status,
            'waktu_absen' => $sekarang,
            'keterangan' => 'Absen via Mobile (Bebas Jarak)'
        ]);

        // --- KIRIM NOTIFIKASI WA FONNTE ---
        $pesan = "*NOTIFIKASI ABSENSI SMK AL-IRSYAD*\n\n";
        $pesan .= "Pemberitahuan kepada Bapak/Ibu Wali Murid,\n";
        $pesan .= "Ananda *{$siswa->nama_lengkap}* telah melakukan *ABSEN MASUK* di sekolah pada pukul *{$sekarang->format('H:i')} WIB*.\n";
        $pesan .= "Status Kehadiran: *" . strtoupper($status) . "*\n\n";
        $pesan .= "Terima kasih.\n_Sistem Informasi Absensi Otomatis_";

        $this->kirimWhatsApp($siswa->no_wa_ortu, $pesan);

        return back()->with('success', 'Absen masuk berhasil! Selamat belajar.');
    }

    /**
     * 2. ABSENSI MATA PELAJARAN (DENGAN WA)
     */
    public function absenMapel(Request $request)
    {
        $siswa = Auth::user()->siswa;
        $sekarang = Carbon::now();
        $hariIni = $sekarang->translatedFormat('l'); 

        $jadwal = Jadwal::with('mapel')->where('kelas_id', $siswa->kelas_id)
            ->where('hari', $hariIni)
            ->whereTime('jam_mulai', '<=', $sekarang->format('H:i:s'))
            ->whereTime('jam_selesai', '>=', $sekarang->format('H:i:s'))
            ->first();

        if (!$jadwal) {
            return back()->with('error', 'Tidak ada jadwal pelajaran yang aktif saat ini.');
        }

        $sudahAbsen = Absensi::where('siswa_id', $siswa->id)
            ->where('jadwal_id', $jadwal->id)
            ->whereDate('waktu_absen', Carbon::today())
            ->exists();

        if ($sudahAbsen) {
            return back()->with('error', 'Anda sudah absen di mata pelajaran ini.');
        }

        Absensi::create([
            'siswa_id' => $siswa->id,
            'jadwal_id' => $jadwal->id,
            'tipe' => 'mapel',
            'status' => 'hadir',
            'waktu_absen' => $sekarang,
        ]);

        // --- KIRIM NOTIFIKASI WA FONNTE ---
        $namaMapel = $jadwal->mapel->nama_mapel ?? 'Mata Pelajaran';
        $pesan = "*NOTIFIKASI KELAS SMK AL-IRSYAD*\n\n";
        $pesan .= "Pemberitahuan kepada Bapak/Ibu Wali Murid,\n";
        $pesan .= "Ananda *{$siswa->nama_lengkap}* telah memasuki kelas untuk mengikuti mata pelajaran *{$namaMapel}* pada pukul *{$sekarang->format('H:i')} WIB*.\n\n";
        $pesan .= "Terima kasih.\n_Sistem Informasi Absensi Otomatis_";

        $this->kirimWhatsApp($siswa->no_wa_ortu, $pesan);

        return back()->with('success', 'Absen mata pelajaran berhasil!');
    }

    /**
     * 3. ABSENSI JAM PULANG (DENGAN WA)
     */
    public function absenPulang(Request $request)
    {
        $siswa = Auth::user()->siswa;
        $sekarang = Carbon::now();

        $sudahMasuk = Absensi::where('siswa_id', $siswa->id)
            ->whereDate('waktu_absen', Carbon::today())
            ->where('tipe', 'masuk')
            ->first();

        if (!$sudahMasuk) {
            return back()->with('error', 'Anda belum absen masuk, tidak bisa absen pulang.');
        }

        $sudahPulang = Absensi::where('siswa_id', $siswa->id)
            ->whereDate('waktu_absen', Carbon::today())
            ->where('tipe', 'pulang')
            ->exists();

        if ($sudahPulang) {
            return back()->with('error', 'Anda sudah absen pulang hari ini.');
        }

        Absensi::create([
            'siswa_id' => $siswa->id,
            'tipe' => 'pulang',
            'status' => 'hadir',
            'waktu_absen' => $sekarang,
        ]);

        // --- KIRIM NOTIFIKASI WA FONNTE ---
        $pesan = "*NOTIFIKASI KEPULANGAN SMK AL-IRSYAD*\n\n";
        $pesan .= "Pemberitahuan kepada Bapak/Ibu Wali Murid,\n";
        $pesan .= "Ananda *{$siswa->nama_lengkap}* telah melakukan *ABSEN PULANG* dari sekolah pada pukul *{$sekarang->format('H:i')} WIB*.\n\n";
        $pesan .= "Mohon dipantau hingga ananda tiba di rumah dengan selamat.\n\n";
        $pesan .= "Terima kasih.\n_Sistem Informasi Absensi Otomatis_";

        $this->kirimWhatsApp($siswa->no_wa_ortu, $pesan);

        return back()->with('success', 'Absen pulang berhasil. Hati-hati di jalan!');
    }


    /**
     * =========================================================================
     * FUNGSI JEMBATAN API WHATSAPP (FONNTE)
     * =========================================================================
     */
    private function kirimWhatsApp($nomor_tujuan, $pesan)
    {
        // 1. Jika nomor ortu kosong, batalkan pengiriman agar tidak error
        if (!$nomor_tujuan) return false;

        // 2. Ambil token dari file .env
        $token = env('FONNTE_TOKEN');
        
        // 3. Tembak menggunakan cURL API ke server Fonnte
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $nomor_tujuan,
                'message' => $pesan,
                'countryCode' => '62', // Fonnte otomatis akan mengganti awalan 08 menjadi 628
            ),
            CURLOPT_HTTPHEADER => array(
                "Authorization: $token"
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        
        return $response;
    }
}