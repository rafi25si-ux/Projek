<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AktivitasReservasiNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $judul,
        public string $pesan,
        public string $url,
        public string $kategori = 'info',
        public string $ikon = 'bi-bell-fill',
        public string $warna = 'warning',
        public string $aksiLabel = 'Lihat detail',
        public ?int $reservasiId = null,
        public ?string $kodeBooking = null,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'reservasi_id' => $this->reservasiId,
            'kode_booking' => $this->kodeBooking,
            'kategori' => $this->kategori,
            'ikon' => $this->ikon,
            'warna' => $this->warna,
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'aksi_label' => $this->aksiLabel,
            'url' => $this->url,
        ];
    }
}
