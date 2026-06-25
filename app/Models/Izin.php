<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'jenis',
        'tanggal_mulai',   // <-- Tambahan baru
        'tanggal_selesai', // <-- Tambahan baru
        'keterangan',
        'foto_surat',
        'status_persetujuan'
    ];

    // Relasi balik ke Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}