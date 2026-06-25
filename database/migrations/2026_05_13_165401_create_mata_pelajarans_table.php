<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel mata_pelajaran.
     */
    public function up(): void
    {
        Schema::create('tb_mata_pelajaran', function (Blueprint $table) {
            $table->id();
            
            // Kode Mata Pelajaran (Contoh: MTK-01, BIND-12)
            $table->string('kode_mapel')->unique();
            
            // Nama Mata Pelajaran (Contoh: Matematika, Bahasa Indonesia)
            $table->string('nama_mapel');
            
            // Kolom standar Laravel untuk track waktu dibuat & diubah
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi (Hapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_mata_pelajaran');
    }
};