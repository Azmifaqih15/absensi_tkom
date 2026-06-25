<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    use HasFactory;

    // UBAH BAGIAN INI: Ganti 'kelas' menjadi 'tb_kelas'
    protected $table = 'tb_kelas';

    protected $fillable = [
        'nama_kelas',
        'wali_kelas',
    ];

    // Relasi untuk mendapatkan semua siswa di kelas ini
    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }

    // Relasi untuk mendapatkan jadwal pelajaran kelas ini
    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'kelas_id');
    }
}