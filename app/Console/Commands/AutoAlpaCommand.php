<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use App\Models\Absensi;
use Carbon\Carbon;

class AutoAlpaCommand extends Command
{
    /**
     * Nama perintah yang dijalankan di terminal.
     * Contoh: php artisan app:auto-alpa-command
     */
    protected $signature = 'app:auto-alpa-command';

    /**
     * Deskripsi singkat perintah ini.
     */
    protected $description = 'Otomatis memberikan status ALPA bagi siswa yang tidak absen hingga batas waktu yang ditentukan';

    /**
     * Logika utama eksekusi command.
     */
    public function handle()
    {
        $hariIni = Carbon::today();
        $siswas = Siswa::all();
        $totalAlpa = 0;

        $this->info("Memulai pengecekan kehadiran otomatis untuk tanggal: " . $hariIni->toDateString());

        foreach ($siswas as $siswa) {
            // Cek apakah siswa sudah punya catatan di tabel absensi hari ini 
            // (baik itu status Hadir, Terlambat, Izin, atau Sakit)
            $sudahAdaRecord = Absensi::where('siswa_id', $siswa->id)
                ->whereDate('waktu_absen', $hariIni)
                ->exists();

            if (!$sudahAdaRecord) {
                // Jika tidak ada record sama sekali, buatkan record ALPA
                Absensi::create([
                    'siswa_id'    => $siswa->id,
                    'tipe'        => 'masuk',
                    'status'      => 'alpa',
                    'waktu_absen' => Carbon::now(),
                    'keterangan'  => 'Sistem: Tidak melakukan presensi hingga batas waktu (Auto-Alpa)'
                ]);

                $totalAlpa++;
            }
        }

        $this->info("Proses selesai. Sebanyak {$totalAlpa} siswa telah ditandai sebagai ALPA.");
        return Command::SUCCESS;
    }
}