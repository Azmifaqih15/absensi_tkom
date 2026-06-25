<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    use HasFactory;

    // Menggunakan awalan tb_ agar terhindar dari tabel hantu SQLite
    protected $table = 'tb_mata_pelajaran';

    // Kolom yang diizinkan untuk diisi secara massal
    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
    ];

    /**
     * Relasi ke model Jadwal.
     * Satu Mata Pelajaran bisa memiliki banyak jadwal kelas.
     */
    public function jadwal(): HasMany
    {
        // Pastikan nama foreign key sesuai dengan yang ada di tabel jadwal (misal: mata_pelajaran_id atau mapel_id)
        return $this->hasMany(Jadwal::class, 'mata_pelajaran_id'); 
    }
}