<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use App\Models\Absensi;
use Carbon\Carbon;

class TutupAbsensiSiswa extends Command
{
    /**
     * Nama perintah yang akan dipanggil oleh sistem penjadwal
     */
    protected $signature = 'app:tutup-absensi-siswa';

    /**
     * Deskripsi tugas perintah ini
     */
    protected $description = 'Otomatis mengubah siswa yang tidak absen/izin menjadi Alpa setiap sore';

    public function handle()
    {
        // PENCEGAHAN UTAMA: Jika hari ini Sabtu atau Minggu, hentikan operasi! (Siswa tidak akan di-Alpha)
        if (now()->isWeekend()) {
            $this->info('Hari libur akhir pekan. Operasi otomatisasi Alpha dibatalkan.');
            return Command::SUCCESS;
        }

        $hariIni = Carbon::today();
        $semuaSiswa = Siswa::all();
        $jumlahAlpha = 0;

        foreach ($semuaSiswa as $siswa) {
            // Cek apakah siswa sudah melakukan absen masuk atau izin/sakit hari ini
            $sudahAdaData = Absensi::where('siswa_id', $siswa->id)
                                ->where('tipe', 'masuk')
                                ->whereDate('waktu_absen', $hariIni)
                                ->exists();

            // Jika tidak ada rekam jejak, tembak status Alpa!
            if (!$sudahAdaData) {
                Absensi::create([
                    'siswa_id' => $siswa->id,
                    'tipe' => 'masuk',
                    'jadwal_id' => null,
                    'waktu_absen' => Carbon::now()->setTime(15, 30, 0), // Set waktu rekam ke 15:30 sore
                    'status' => 'alpa'
                ]);
                $jumlahAlpha++;
            }
        }

        $this->info("Sukses! Total $jumlahAlpha siswa tanpa keterangan otomatis tercatat Alpa hari ini.");
        return Command::SUCCESS;
    }
}