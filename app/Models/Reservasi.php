<?php

namespace App\Models;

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
        'diskon',
        'total_harga',
        'total_bayar',
        'catatan',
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

    public static function batalkanKedaluwarsa(): void
    {
        self::where('status', 'Menunggu pembayaran')
            ->where('created_at', '<=', Carbon::now()->subMinutes(5))
            ->update(['status' => 'Dibatalkan']);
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