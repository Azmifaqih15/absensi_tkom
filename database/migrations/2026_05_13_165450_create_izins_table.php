<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('izins', function (Blueprint $table) {
            $table->id();
            
            // PERBAIKAN: Relasi diubah mengarah ke tb_siswa
            $table->foreignId('siswa_id')->constrained('tb_siswa')->onDelete('cascade');
            
            // Detail Izin
            $table->enum('jenis', ['izin', 'sakit']);
            $table->text('keterangan');
            $table->string('foto_surat')->nullable(); // Foto bukti surat dokter/izin
            
            // Status Persetujuan
            $table->enum('status_persetujuan', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izins');
    }
};