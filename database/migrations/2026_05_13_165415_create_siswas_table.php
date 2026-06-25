<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel siswa.
     */
    public function up(): void
    {
        // 1. UBAH NAMA TABEL MENJADI tb_siswa
        Schema::create('tb_siswa', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel users (untuk login)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // 2. UBAH RELASI KELAS MENGARAH KE tb_kelas
            $table->foreignId('kelas_id')->constrained('tb_kelas')->onDelete('cascade');
            
            // Nomor Induk Siswa (Harus unik)
            $table->string('nis', 20)->unique();
            
            $table->string('nama_lengkap');
            
            // Jenis Kelamin
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            
            /** * Nomor WhatsApp Orang Tua
             */
            $table->string('no_wa_ortu', 20);
            
            // Alamat (nullable artinya boleh dikosongkan)
            $table->text('alamat')->nullable();
            
            // Foto Profil Siswa
            $table->string('foto')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi (Hapus tabel).
     */
    public function down(): void
    {
        // 3. UBAH NAMA TABEL SAAT DIHAPUS
        Schema::dropIfExists('tb_siswa');
    }
};