<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel kelas.
     */
    public function up(): void
    {
        Schema::create('tb_kelas', function (Blueprint $table) {
            $table->id();
            
            // Nama Kelas (Contoh: X RPL 1, XII TKJ 2)
            $table->string('nama_kelas')->unique();
            
            // Nama Wali Kelas
            $table->string('wali_kelas');
            
            // Kolom created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi (Hapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_kelas');
    }
};