<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_absensi', function (Blueprint $blueprint) {
            // Composite Index: Mempercepat pencarian absen siswa pada tanggal tertentu
            $blueprint->index(['siswa_id', 'waktu_absen']);
            
            // Single Index: Mempercepat filter berdasarkan status (hadir, terlambat, alpa)
            $blueprint->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('tb_absensi', function (Blueprint $blueprint) {
            // Menghapus index jika migrasi di-rollback
            $blueprint->dropIndex(['siswa_id', 'waktu_absen']);
            $blueprint->dropIndex(['status']);
        });
    }
};