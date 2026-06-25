<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    use HasFactory;

    // 1. Nama tabel yang benar di database
    protected $table = 'tb_jadwal';

    // 2. Kolom yang diizinkan untuk diisi
    protected $fillable = [
        'kelas_id',
        'mata_pelajaran_id',
        'guru_pengajar',
        'hari',
        'jam_mulai',
        'jam_selesai'
    ];

    /**
     * Relasi ke Model Kelas
     * Mengarah ke tabel tb_kelas
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Relasi ke Model Mata Pelajaran
     * Mengarah ke tabel tb_mata_pelajaran
     */
    public function mapel(): BelongsTo
    {
        // Parameter kedua 'mata_pelajaran_id' adalah kolom foreign key di tb_jadwal
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    /**
     * Shortcut agar tetap aman jika dipanggil dengan nama mataPelajaran
     */
    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }
}