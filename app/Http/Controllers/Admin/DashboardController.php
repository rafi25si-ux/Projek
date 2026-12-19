<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\Studio;
use App\Models\Ulasan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        if (method_exists(Reservasi::class, 'batalkanKedaluwarsa')) {
            Reservasi::batalkanKedaluwarsa();
        }
        if (method_exists(Reservasi::class, 'selesaikanOtomatisYangHabis')) {
            Reservasi::selesaikanOtomatisYangHabis();
        }

        $totalStudio = Studio::count();
        $totalPelanggan = User::where('role', 'pelanggan')->count();
        $totalReservasi = Reservasi::count();
        $totalPendapatan = Reservasi::whereIn('status', ['Dikonfirmasi', 'Selesai'])->sum('total_bayar');

        $perluVerifikasi = Pembayaran::where('status', 'Menunggu verifikasi')->count();
        $reservasiTerbaru = Reservasi::with(['user', 'studio', 'pembayaran'])
            ->latest()
            ->take(8)
            ->get();

        $totalUlasan = Ulasan::count();
        $rataRataRating = $totalUlasan > 0 ? round((float) Ulasan::avg('rating'), 1) : 0;
        $ulasanTerbaru = Ulasan::with(['user', 'studio'])
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudio',
            'totalPelanggan',
            'totalReservasi',
            'totalPendapatan',
            'perluVerifikasi',
            'reservasiTerbaru',
            'totalUlasan',
            'rataRataRating',
            'ulasanTerbaru'
        ));
    }
}