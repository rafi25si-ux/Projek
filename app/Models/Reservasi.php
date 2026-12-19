<?php

namespace App\Models;

use App\Notifications\AktivitasReservasiNotification;
use App\Notifications\SesiSelesaiUlasanNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasis';

    protected $fillable = [
        'kode',
        'kode_booking',
        'user_id',
        'studio_id',
        'promo_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'durasi_jam',
        'subtotal',
        'biaya_tambahan',
        'diskon',
        'total_harga',
        'total_bayar',
        'catatan',
        'reschedule_count',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class)->latestOfMany();
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class);
    }

    public function layanans()
    {
        return $this->hasMany(ReservasiLayanan::class);
    }

    public function kirimNotifikasiPelanggan(
        string $judul,
        string $pesan,
        string $kategori = 'info',
        string $ikon = 'bi-bell-fill',
        string $warna = 'info',
        string $aksiLabel = 'Lihat detail reservasi',
        ?string $url = null
    ): void {
        $this->loadMissing('user');

        if (! $this->user) {
            return;
        }

        try {
            $kode = $this->kode_booking ?? $this->kode;
            $this->user->notify(new AktivitasReservasiNotification(
                judul: $judul,
                pesan: $pesan,
                url: $url ?? route('riwayat.detail', $this),
                kategori: $kategori,
                ikon: $ikon,
                warna: $warna,
                aksiLabel: $aksiLabel,
                reservasiId: $this->id,
                kodeBooking: $kode,
            ));
        } catch (\Throwable $e) {
            Log::warning('Gagal kirim notifikasi pelanggan: ' . $e->getMessage());
        }
    }

    public function kirimNotifikasiAdmin(
        string $judul,
        string $pesan,
        string $url,
        string $kategori = 'admin_info',
        string $ikon = 'bi-bell-fill',
        string $warna = 'warning',
        string $aksiLabel = 'Buka di Panel Admin'
    ): void {
        try {
            $kode = $this->kode_booking ?? $this->kode;
            $admins = User::where('role', 'admin')->where('status', 'aktif')->get();

            foreach ($admins as $admin) {
                $admin->notify(new AktivitasReservasiNotification(
                    judul: $judul,
                    pesan: $pesan,
                    url: $url,
                    kategori: $kategori,
                    ikon: $ikon,
                    warna: $warna,
                    aksiLabel: $aksiLabel,
                    reservasiId: $this->id,
                    kodeBooking: $kode,
                ));
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal kirim notifikasi admin: ' . $e->getMessage());
        }
    }

    public static function batalkanKedaluwarsa(): void
    {
        $kedaluwarsa = self::with(['user', 'studio'])
            ->where('status', 'Menunggu pembayaran')
            ->where('created_at', '<=', Carbon::now()->subMinutes(5))
            ->get();

        foreach ($kedaluwarsa as $reservasi) {
            $reservasi->update(['status' => 'Dibatalkan']);
            $kode = $reservasi->kode_booking ?? $reservasi->kode;
            $namaStudio = $reservasi->studio->nama ?? $reservasi->studio->nama_studio ?? 'Studio Musik';
            $reservasi->kirimNotifikasiPelanggan(
                judul: 'Reservasi Kedaluwarsa',
                pesan: "Batas waktu pembayaran 5 menit untuk {$namaStudio} (#{$kode}) telah habis, pesanan dibatalkan otomatis.",
                kategori: 'dibatalkan',
                ikon: 'bi-clock-history',
                warna: 'danger',
                aksiLabel: 'Lihat riwayat reservasi'
            );
        }
    }

    public function selesaikanDanNotifikasi(): void
    {
        if ($this->status === 'Selesai') {
            return;
        }

        $this->update(['status' => 'Selesai']);

        if ($this->user) {
            try {
                $this->user->notify(new SesiSelesaiUlasanNotification($this));
            } catch (\Throwable $e) {
                Log::warning('Gagal kirim email notifikasi ulasan: ' . $e->getMessage());
            }
        }
    }

    public static function selesaikanOtomatisYangHabis(): void
    {
        $sekarang = Carbon::now();

        $kadaluarsa = self::with(['user', 'studio'])
            ->where('status', 'Dikonfirmasi')
            ->where(function ($query) use ($sekarang) {
                $query->whereDate('tanggal', '<', $sekarang->toDateString())
                      ->orWhere(function ($q) use ($sekarang) {
                          $q->whereDate('tanggal', '=', $sekarang->toDateString())
                            ->whereTime('jam_selesai', '<=', $sekarang->toTimeString());
                      });
            })
            ->get();

        foreach ($kadaluarsa as $reservasi) {
            $reservasi->selesaikanDanNotifikasi();
        }
    }
}