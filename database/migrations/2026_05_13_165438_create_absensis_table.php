<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel absensi.
     */
    public function up(): void
    {
        // UBAH NAMA TABEL: menggunakan awalan tb_ agar konsisten
        Schema::create('tb_absensi', function (Blueprint $table) {
            $table->id();

            // PERBAIKAN 1: Relasi ke tb_siswa
            $table->foreignId('siswa_id')->constrained('tb_siswa')->onDelete('cascade');

            // PERBAIKAN 2: Relasi ke tb_jadwal
            $table->foreignId('jadwal_id')->nullable()->constrained('tb_jadwal')->onDelete('cascade');

            /**
             * Tipe Absensi
             */
            $table->enum('tipe', ['masuk', 'mapel', 'pulang']);

            /**
             * Status Kehadiran
             */
            $table->enum('status', ['hadir', 'terlambat', 'izin', 'sakit', 'alpa']);

            // Mencatat waktu persis
            $table->timestamp('waktu_absen');

            // Catatan tambahan
            $table->text('keterangan')->nullable();

            // Koordinat GPS
            $table->string('lokasi_gps')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_absensi');
    }
};