<?php

namespace App\Notifications;

use App\Models\Reservasi;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SesiSelesaiUlasanNotification extends Notification
{
    use Queueable;

    public function __construct(public Reservasi $reservasi)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $namaStudio = $this->reservasi->studio->nama ?? $this->reservasi->studio->nama_studio ?? 'Studio Musik Positif';
        $kode = $this->reservasi->kode_booking ?? $this->reservasi->kode;

        return (new MailMessage)
            ->subject("Bagaimana pengalamanmu di {$namaStudio}? Ayo ulas kami!")
            ->greeting("Halo, {$notifiable->name}!")
            ->line("Terima kasih telah berlatih dan berkarya bersama Studio Musik Positif.")
            ->line("Sesi reservasi Anda (#{$kode}) di **{$namaStudio}** telah selesai. Bagaimana pengalaman Anda mengenai kualitas audio, peralatan, dan kenyamanan ruangan kami?")
            ->action('Ayo Ulas Kami Sekarang', route('ulasan.index'))
            ->line('Masukan dan rating bintang Anda sangat berarti untuk meningkatkan kualitas studio kami!');
    }

    public function toArray(object $notifiable): array
    {
        $namaStudio = $this->reservasi->studio->nama ?? $this->reservasi->studio->nama_studio ?? 'Studio Musik';
        $kode = $this->reservasi->kode_booking ?? $this->reservasi->kode;

        return [
            'reservasi_id' => $this->reservasi->id,
            'kode_booking' => $kode,
            'kategori' => 'ulasan',
            'ikon' => 'bi-star-fill',
            'warna' => 'warning',
            'judul' => 'Sesi Studio Selesai — Ayo Ulas Kami!',
            'pesan' => "Bagaimana pengalaman Anda di {$namaStudio} (#{$kode})? Yuk berikan rating & ulasan Anda!",
            'aksi_label' => 'Klik untuk memberi ulasan',
            'url' => route('ulasan.index'),
        ];
    }
}