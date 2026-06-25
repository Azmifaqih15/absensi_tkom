<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class WhatsappService
{
    /**
     * DUMMY SERVICE: 
     * Ini hanya untuk mencegah error di web. Nanti akan diisi dengan kode API Gateway asli.
     */
    public static function send($nomor, $pesan)
    {
        // Alih-alih mengirim WA asli, sistem hanya akan mencatat pesannya di log (storage/logs/laravel.log)
        Log::info("SIMULASI KIRIM WA KE $nomor : $pesan");
        
        return true;
    }
}