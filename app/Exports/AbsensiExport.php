<?php

namespace App\Exports;

use App\Models\Siswa;
use App\Models\Absensi;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AbsensiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithCustomStartCell
{
    protected $tgl_awal;
    protected $tgl_akhir;

    public function __construct($tgl_awal, $tgl_akhir)
    {
        $this->tgl_awal = Carbon::parse($tgl_awal)->startOfDay();
        $this->tgl_akhir = Carbon::parse($tgl_akhir)->endOfDay();
    }

    public function collection()
    {
        return Siswa::with('kelas')->orderBy('kelas_id')->orderBy('nama_lengkap')->get();
    }

    // Memulai tabel dari baris ke-4 agar baris 1-2 bisa diisi judul
    public function startCell(): string
    {
        return 'A4';
    }

    public function headings(): array
    {
        return [
            ['REKAP PRESENSI SMK AL-IRSYAD TEGAL'], // Baris 1
            ['Periode: ' . $this->tgl_awal->format('d F Y') . ' s.d ' . $this->tgl_akhir->format('d F Y')], // Baris 2
            [''], // Baris 3 (Kosong)
            ['No', 'Nama Siswa', 'Kelas', 'Total Hadir', 'Total Izin', 'Total Sakit', 'Total Alpha', 'Persentase Kehadiran'] // Baris 4
        ];
    }

    public function map($siswa): array
    {
        static $no = 1;

        $absenMasuk = Absensi::where('siswa_id', $siswa->id)
            ->where('tipe', 'masuk')
            ->whereBetween('waktu_absen', [$this->tgl_awal, $this->tgl_akhir])
            ->get();

        // Tambahkan variasi huruf untuk memastikan hitungan akurat
        $hadir = $absenMasuk->whereIn('status', ['hadir', 'terlambat', 'Hadir', 'Terlambat'])->count();
        $izin = $absenMasuk->whereIn('status', ['izin', 'Izin'])->count();
        $sakit = $absenMasuk->whereIn('status', ['sakit', 'Sakit'])->count();
        $alpha = $absenMasuk->whereIn('status', ['alpa', 'alpha', 'Alpa', 'Alpha'])->count();

        $totalHariTercatat = $hadir + $izin + $sakit + $alpha;
        $persentase = $totalHariTercatat > 0 ? round(($hadir / $totalHariTercatat) * 100, 1) . '%' : '0%';

        return [
            $no++,
            $siswa->nama_lengkap,
            $siswa->kelas->nama_kelas ?? '-',
            $hadir > 0 ? $hadir : '-', // Munculkan '-' jika 0
            $izin > 0 ? $izin : '-',
            $sakit > 0 ? $sakit : '-',
            $alpha > 0 ? $alpha : '-',
            $persentase
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            4 => ['font' => ['bold' => true]], // Baris 4 (Header tabel) ditebalkan
            1 => ['font' => ['bold' => true, 'size' => 14]], // Judul utama ditebalkan
        ];
    }
}