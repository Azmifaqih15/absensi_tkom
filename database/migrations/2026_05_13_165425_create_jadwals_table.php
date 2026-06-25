<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_jadwal', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel kelas (Catatan: Ubah jadi 'tb_kelas' jika nama tabel aslinya menggunakan tb_)
            $table->foreignId('kelas_id')->constrained('tb_kelas')->onDelete('cascade');

            // PERBAIKAN: Relasi ke tabel tb_mata_pelajaran
            $table->foreignId('mata_pelajaran_id')->constrained('tb_mata_pelajaran')->onDelete('cascade');

            /**
             * Menentukan hari pelajaran.
             * Menggunakan enum agar input data lebih konsisten.
             */
            $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']);

            // Jam mulai dan jam selesai pelajaran (Format: HH:MM:SS)
            $table->time('jam_mulai');
            $table->time('jam_selesai');

            // Nama Guru pengajar (Bisa dikembangkan menjadi relasi ke tabel guru jika perlu)
            $table->string('guru_pengajar');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_jadwal');
    }
};