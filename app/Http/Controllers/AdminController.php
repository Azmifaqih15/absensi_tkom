<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Jadwal;
use App\Models\Absensi;
use App\Models\Izin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; 
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AbsensiExport;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // --- API SINKRONISASI OTOMATIS (LOGIKA BARU CERDAS + WA) ---
    public function sinkronAbsen(Request $request)
    {
        // 1. CARI SISWA BERDASARKAN NAMA_LENGKAP
        $siswa = Siswa::where('nama_lengkap', $request->nama)->first();
        if (!$siswa) return response()->json(['message' => 'Siswa tidak ditemukan: ' . $request->nama], 404);

        $now = Carbon::now();
        $jam = $now->format('H:i:s');
        $hari = $now->locale('id')->dayName;

        // 2. CEK APAKAH SISWA SUDAH ABSEN MASUK HARI INI?
        $absenMasuk = Absensi::where('siswa_id', $siswa->id)
            ->where('tipe', 'masuk')
            ->whereDate('waktu_absen', Carbon::today())
            ->first();

        // JIKA BELUM ABSEN MASUK, MAKA WAJIB DICATAT SEBAGAI ABSEN MASUK DULU
        if (!$absenMasuk) {
            // Jika datang lebih dari 07:15, catat sebagai terlambat
            $statusMasuk = ($jam > '07:15:00') ? 'terlambat' : 'hadir';

            Absensi::create([
                'siswa_id' => $siswa->id,
                'tipe' => 'masuk',
                'jadwal_id' => null,
                'waktu_absen' => $now,
                'status' => $statusMasuk
            ]);

            // --- KIRIM WA ABSEN MASUK ---
            $pesan = "*NOTIFIKASI ABSENSI SMK AL-IRSYAD*\n\n";
            $pesan .= "Pemberitahuan kepada Bapak/Ibu Wali Murid,\n";
            $pesan .= "Ananda *{$siswa->nama_lengkap}* telah melakukan *ABSEN MASUK* via Face Recognition pada pukul *{$now->format('H:i')} WIB*.\n";
            $pesan .= "Status Kehadiran: *" . strtoupper($statusMasuk) . "*\n\n";
            $pesan .= "Terima kasih.\n_Sistem Informasi Absensi Otomatis_";
            
            $this->kirimWhatsApp($siswa->no_wa_ortu, $pesan);

            return response()->json(['message' => 'Berhasil absen masuk (' . $statusMasuk . ') untuk ' . $siswa->nama_lengkap]);
        }

        // 3. JIKA SUDAH ABSEN MASUK, ATUR LOGIKA JAM PULANG BERDASARKAN HARI
        // Ambil nama hari sistem dalam bahasa Inggris (Monday, Friday, etc.)
        $hariSistem = $now->format('l'); 

        if ($hariSistem == 'Friday') {
            // Batas khusus hari Jumat (Pulang jam 11:30)
            $jamMulaiPulang   = '11:30:00';
            $jamSelesaiPulang = '13:30:00';
        } else {
            // Batas normal hari Senin - Kamis (Pulang jam 15:30)
            $jamMulaiPulang   = '15:30:00';
            $jamSelesaiPulang = '17:00:00';
        }

        // Jika waktu saat ini masuk dalam rentang jam pulang yang sudah ditentukan
        if ($jam >= $jamMulaiPulang && $jam <= $jamSelesaiPulang) {
            return $this->prosesSimpan($siswa, 'pulang', null);
        }

        // 4. JIKA BUKAN WAKTU PULANG, CEK JADWAL MAPEL SAAT INI
        $jadwal = Jadwal::where('hari', $hari)
            ->where('jam_mulai', '<=', $jam)
            ->where('jam_selesai', '>=', $jam)
            ->where('kelas_id', $siswa->kelas_id)
            ->first();

        if ($jadwal) {
            return $this->prosesSimpan($siswa, 'mapel', $jadwal->id);
        }

        return response()->json(['message' => 'Sudah absen masuk. Tidak ada jadwal mapel atau rentang waktu pulang saat ini.'], 400);
    }

    private function prosesSimpan($siswa, $tipe, $jadwal_id)
    {
        $sudahAbsen = Absensi::where('siswa_id', $siswa->id)
            ->where('tipe', $tipe)
            ->when($jadwal_id, fn($q) => $q->where('jadwal_id', $jadwal_id))
            ->whereDate('waktu_absen', Carbon::today())
            ->exists();

        if ($sudahAbsen) return response()->json(['message' => 'Sudah absen ' . $tipe]);

        Absensi::create([
            'siswa_id' => $siswa->id,
            'tipe' => $tipe,
            'jadwal_id' => $jadwal_id,
            'waktu_absen' => Carbon::now(),
            'status' => 'hadir'
        ]);

        // --- KIRIM WA UNTUK MAPEL / PULANG ---
        $jamFormat = Carbon::now()->format('H:i');
        if ($tipe == 'pulang') {
            $pesan = "*NOTIFIKASI KEPULANGAN SMK AL-IRSYAD*\n\n";
            $pesan .= "Bapak/Ibu Wali Murid,\nAnanda *{$siswa->nama_lengkap}* telah terdeteksi melakukan *ABSEN PULANG* via Face Recognition pada pukul *{$jamFormat} WIB*.\n\n";
            $pesan .= "Mohon pantau kepulangan ananda hingga tiba di rumah.";
        } else {
            $namaMapel = Jadwal::find($jadwal_id)->mapel->nama_mapel ?? 'Mata Pelajaran';
            $pesan = "*NOTIFIKASI KELAS SMK AL-IRSYAD*\n\n";
            $pesan .= "Ananda *{$siswa->nama_lengkap}* telah terdeteksi masuk kelas dan mengikuti pelajaran *{$namaMapel}* pada pukul *{$jamFormat} WIB*.";
        }

        $this->kirimWhatsApp($siswa->no_wa_ortu, $pesan);

        return response()->json(['message' => 'Berhasil absen ' . $tipe]);
    }

    // --- DASHBOARD ---
    public function index()
    {
        $stats = [
            'total_siswa'     => Siswa::count(),
            'total_kelas'     => Kelas::count(),
            'hadir_hari_ini'  => Absensi::whereDate('waktu_absen', Carbon::today())->where('tipe', 'masuk')->whereIn('status', ['hadir', 'terlambat'])->count(),
            'izin_pending'    => Izin::where('status_persetujuan', 'pending')->count(),
            'terlambat_today' => Absensi::whereDate('waktu_absen', Carbon::today())->where('status', 'terlambat')->count(),
        ];
        $recent_absensi = Absensi::with('siswa.kelas')->latest()->take(10)->get();
        return view('admin.dashboard', compact('stats', 'recent_absensi'));
    }

    // --- MANAJEMEN SISWA (PERBAIKAN JALUR FOLDER) ---
    public function siswaIndex() { $siswas = Siswa::with(['kelas', 'user'])->get(); return view('siswa.index', compact('siswas')); }
    public function create() { $kelas = Kelas::all(); return view('siswa.create', compact('kelas')); }
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:8',
            'nis'          => 'required|unique:tb_siswa,nis', 
            'kelas_id'     => 'required',
            'no_wa'        => 'required',
            'jk'           => 'required'
        ]);

        $jk = in_array($request->jk, ['L', 'Laki-Laki', 'Laki-laki']) ? 'Laki-laki' : 'Perempuan';

        $user = User::create([
            'name'     => $request->nama_lengkap,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'siswa',
        ]);

        Siswa::create([
            'user_id'       => $user->id,
            'kelas_id'      => $request->kelas_id,
            'nis'           => $request->nis,
            'nama_lengkap'  => $request->nama_lengkap,
            'no_wa_ortu'    => $request->no_wa,
            'jenis_kelamin' => $jk, 
        ]);

        return redirect()->route('admin.siswa')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = User::find($siswa->user_id);
        if ($user) { $user->delete(); } else { $siswa->delete(); }
        return redirect()->route('admin.siswa')->with('success', 'Data berhasil dihapus!');
    }

    public function edit($id) { $siswa = Siswa::with('user')->findOrFail($id); $kelas = Kelas::all(); return view('siswa.edit', compact('siswa', 'kelas')); }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = User::findOrFail($siswa->user_id);
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'nis'          => 'required|unique:tb_siswa,nis,' . $siswa->id,
            'kelas_id'     => 'required',
            'no_wa'        => 'required',
            'jk'           => 'required',
            'password'     => 'nullable|min:8' 
        ]);

        $jk = in_array($request->jk, ['L', 'Laki-Laki', 'Laki-laki']) ? 'Laki-laki' : 'Perempuan';

        $user->update([
            'name'  => $request->nama_lengkap,
            'email' => $request->email,
            'password' => $request->filled('password') ? Hash::make($request->password) : $user->password,
        ]);

        $siswa->update([
            'kelas_id'      => $request->kelas_id,
            'nis'           => $request->nis,
            'nama_lengkap'  => $request->nama_lengkap,
            'no_wa_ortu'    => $request->no_wa,
            'jenis_kelamin' => $jk, 
        ]);

        return redirect()->route('admin.siswa')->with('success', 'Data diperbarui!');
    }

    // --- DATA MASTER ---
    public function kelas() { $kelas = Kelas::withCount('siswa')->get(); return view('admin.master.kelas', compact('kelas')); }
    public function mapel() { $mapels = MataPelajaran::latest()->get(); return view('admin.master.mapel', compact('mapels')); }
    public function storeMapel(Request $request) { $request->validate(['kode_mapel' => 'required', 'nama_mapel' => 'required']); MataPelajaran::create($request->all()); return back()->with('success', 'Mapel ditambahkan!'); }
    public function destroyMapel($id) { MataPelajaran::findOrFail($id)->delete(); return back()->with('success', 'Berhasil dihapus!'); }

    public function jadwal() { $jadwals = Jadwal::with(['mapel', 'kelas'])->get(); $mapels = MataPelajaran::all(); $kelas = Kelas::all(); return view('admin.master.jadwal', compact('jadwals', 'mapels', 'kelas')); }
    public function storeJadwal(Request $request) { Jadwal::create($request->all()); return back()->with('success', 'Jadwal ditambahkan!'); }
    public function destroyJadwal($id) { Jadwal::findOrFail($id)->delete(); return back()->with('success', 'Jadwal dihapus!'); }

    // --- REKAP & EXPORT ---
    public function rekap(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());
        $absensis = Absensi::with(['siswa.kelas', 'jadwal.mapel'])->whereDate('waktu_absen', $tanggal)->latest()->paginate(20);
        return view('admin.rekap.index', compact('absensis', 'tanggal'));
    }

    public function exportExcel(Request $request) { 
        $awal = $request->get('tgl_awal', Carbon::now()->startOfMonth()->toDateString());
        $akhir = $request->get('tgl_akhir', Carbon::today()->toDateString());
        
        return Excel::download(new AbsensiExport($awal, $akhir), "Rekap-Kehadiran-$awal-sampai-$akhir.xlsx"); 
    }
    
    public function exportPdf(Request $request) 
    { 
        $awal = $request->get('tgl_awal', Carbon::now()->startOfMonth()->toDateString());
        $akhir = $request->get('tgl_akhir', Carbon::today()->toDateString());

        $mulai = Carbon::parse($awal)->startOfDay();
        $sampai = Carbon::parse($akhir)->endOfDay();

        $siswas = Siswa::with('kelas')->orderBy('kelas_id')->orderBy('nama_lengkap')->get();
        
        // AMBIL SEMUA MATA PELAJARAN AKTIF UNTUK KOLOM HEADER PDF
        $allMapel = MataPelajaran::orderBy('nama_mapel')->get();

        $rekapData = [];

        foreach ($siswas as $siswa) {
            // 1. Ambil data Absen Masuk (Harian)
            $absenMasuk = Absensi::where('siswa_id', $siswa->id)
                ->where('tipe', 'masuk')
                ->whereBetween('waktu_absen', [$mulai, $sampai])
                ->get();

            // 2. Ambil data Absen Kelas Mata Pelajaran
            $absenMapel = Absensi::with('jadwal.mapel')
                ->where('siswa_id', $siswa->id)
                ->where('tipe', 'mapel')
                ->whereBetween('waktu_absen', [$mulai, $sampai])
                ->get();

            // 3. Hitung jumlah kehadiran (hadir) untuk tiap mata pelajaran
            $rekapMapelSiswa = [];
            foreach ($allMapel as $mapel) {
                $jumlahHadirMapel = $absenMapel->filter(function($absen) use ($mapel) {
                    return $absen->jadwal && $absen->jadwal->mata_pelajaran_id == $mapel->id && $absen->status == 'hadir';
                })->count();

                $rekapMapelSiswa[$mapel->id] = $jumlahHadirMapel;
            }

            // 4. Hitung Persentase Kehadiran Harian (Hadir + Terlambat)
            $totalHari = $absenMasuk->count();
            $totalHadirPagi = $absenMasuk->whereIn('status', ['hadir', 'terlambat'])->count();
            $persentase = $totalHari > 0 ? round(($totalHadirPagi / $totalHari) * 100) . '%' : '0%';

            $rekapData[] = [
                'nama_lengkap' => $siswa->nama_lengkap,
                'kelas'        => $siswa->kelas->nama_kelas ?? 'Tanpa Kelas',
                'hadir'        => $totalHadirPagi,
                'izin'         => $absenMasuk->where('status', 'izin')->count(),
                'sakit'        => $absenMasuk->where('status', 'sakit')->count(),
                'alpha'        => $absenMasuk->whereIn('status', ['alpa', 'alpha'])->count(),
                'persentase'   => $persentase,
                'rekap_mapel'  => $rekapMapelSiswa // Menyimpan array [id_mapel => jumlah_hadir]
            ];
        }

        $periode = Carbon::parse($awal)->translatedFormat('d F Y') . ' s.d ' . Carbon::parse($akhir)->translatedFormat('d F Y');

        // Menggunakan ukuran 'a3' landscape agar tidak terpotong akibat banyaknya kolom mapel
        return Pdf::loadView('admin.rekap.pdf', compact('rekapData', 'periode', 'allMapel'))
                  ->setPaper('a3', 'landscape')
                  ->download("Laporan-Kehadiran-$awal-sampai-$akhir.pdf");
    }

    // --- IZIN & PROFILE ---
    public function izinIndex() { $izins = Izin::with('siswa.kelas')->latest()->get(); return view('admin.izin.index', compact('izins')); }
    
    public function izinUpdate(Request $request, $id) 
    { 
        $izin = Izin::findOrFail($id); 
        $izin->update(['status_persetujuan' => $request->status]); 

        if ($request->status == 'disetujui') {
            $mulai = $izin->tanggal_mulai ? Carbon::parse($izin->tanggal_mulai) : Carbon::parse($izin->created_at);
            $selesai = $izin->tanggal_selesai ? Carbon::parse($izin->tanggal_selesai) : Carbon::parse($izin->created_at);
            $jenis = $izin->jenis; 

            for ($date = $mulai->copy(); $date->lte($selesai); $date->addDay()) {
                $tanggalLoop = $date->toDateString();

                $cekAbsen = Absensi::where('siswa_id', $izin->siswa_id)
                    ->whereDate('waktu_absen', $tanggalLoop)
                    ->where('tipe', 'masuk')
                    ->first();

                if (!$cekAbsen) {
                    Absensi::create([
                        'siswa_id' => $izin->siswa_id,
                        'tipe' => 'masuk',
                        'jadwal_id' => null,
                        'waktu_absen' => Carbon::parse($tanggalLoop)->setTime(7, 0, 0),
                        'status' => $jenis
                    ]);
                } else {
                    $cekAbsen->update([
                        'status' => $jenis
                    ]);
                }
            }
        }

        return back()->with('success', 'Status izin diperbarui dan masuk ke rekap absensi!'); 
    }

    public function profile() { return view('admin.profile', ['user' => Auth::user()]); }
    public function updateProfile(Request $request) {
        $user = User::findOrFail(Auth::id());
        $user->update($request->only(['name', 'email']));
        if($request->filled('password')) $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Profil diperbarui!');
    }

    private function kirimWhatsApp($nomor_tujuan, $pesan)
    {
        if (!$nomor_tujuan) return false;
        $token = env('FONNTE_TOKEN');
        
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
                'countryCode' => '62',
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