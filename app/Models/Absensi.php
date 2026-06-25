<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    use HasFactory;

    /**
     * PERBAIKAN: Menyesuaikan dengan nama tabel di migrasi (tb_absensi)
     */
    protected $table = 'tb_absensi';

    protected $fillable = [
        'siswa_id',
        'jadwal_id',
        'tipe',
        'status',
        'waktu_absen',
        'keterangan',
        'lokasi_gps',
    ];

    /**
     * Casting format kolom.
     * Mengubah string dari database menjadi objek Carbon (DateTime)
     */
    protected $casts = [
        'waktu_absen' => 'datetime',
    ];

    /**
     * Relasi ke model Siswa.
     * Mengacu ke tabel tb_siswa melalui foreign key siswa_id.
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    /**
     * Relasi ke model Jadwal.
     * Mengacu ke tabel tb_jadwal melalui foreign key jadwal_id.
     */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }
}