<?php

namespace App\Observers;

use App\Models\Spk;
use App\Models\User;
use App\Notifications\NewSPK;

class SPKObserver
{
    public function created(Spk $spk)
    {
        // Notifikasi SPK (Produksi vs Pengrajin) sudah dikirim secara aman
        // di SpkController::storeSPK() dan storeDariInvoice() sesuai role penerima,
        // agar SPK Pengrajin tidak salah terkirim ke Produksi dan tidak gagal
        // saat layanan broadcast (Pusher) sedang offline/tidak terjangkau.
    }
}
