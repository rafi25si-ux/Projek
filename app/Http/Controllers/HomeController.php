<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Studio;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        Reservasi::batalkanKedaluwarsa();
        if (method_exists(Reservasi::class, 'selesaikanOtomatisYangHabis')) {
            Reservasi::selesaikanOtomatisYangHabis();
        }

        $semuaStudio = Studio::where('status', 'aktif')->orderBy('nama')->get();

        $query = Studio::with(['fotos', 'fasilitas'])
            ->withAvg('ulasans', 'rating')
            ->withCount('ulasans')
            ->where('status', 'aktif');

        if ($request->filled('studio_id')) {
            $query->where('id', $request->studio_id);
        }

        if ($request->filled('kategori')) {
            match ($request->kategori) {
                'kecil' => $query->where('kapasitas', '<=', 4),
                'sedang' => $query->whereBetween('kapasitas', [5, 8]),
                'besar' => $query->where('kapasitas', '>=', 9),
                default => null,
            };
        }

        // 1 Pencarian Menyeluruh (Nama Studio, Deskripsi, Fasilitas, Kapasitas, Harga)
        $keyword = trim((string) ($request->q ?? $request->cari ?? ''));
        if ($keyword !== '') {
            $angka = preg_replace('/[^0-9]/', '', $keyword);

            $query->where(function ($sub) use ($keyword, $angka) {
                $sub->where('nama', 'like', '%' . $keyword . '%')
                    ->orWhere('deskripsi', 'like', '%' . $keyword . '%')
                    ->orWhereHas('fasilitas', function ($fas) use ($keyword) {
                        $fas->where('nama', 'like', '%' . $keyword . '%');
                    });

                if ($angka !== '' && is_numeric($angka)) {
                    $nilai = (int) $angka;
                    if ($nilai <= 50) {
                        $sub->orWhere('kapasitas', '>=', $nilai);
                    } else {
                        $sub->orWhere('harga_per_jam', '<=', $nilai);
                    }
                }
            });
        }

        $studios = $query->paginate(6)->withQueryString();

        // Data widget jadwal hari ini
        $studioUtama = $semuaStudio->first();
        $hariIni = Carbon::today()->toDateString();
        $jamTerisiHariIni = [];

        if ($studioUtama) {
            $reservasiHariIni = Reservasi::where('studio_id', $studioUtama->id)
                ->whereDate('tanggal', $hariIni)
                ->whereIn('status', ['Menunggu pembayaran', 'Menunggu verifikasi', 'Dikonfirmasi', 'Selesai'])
                ->get();

            foreach ($reservasiHariIni as $res) {
                $mulai = (int) substr($res->jam_mulai, 0, 2);
                $selesai = (int) substr($res->jam_selesai, 0, 2);
                for ($h = $mulai; $h < $selesai; $h++) {
                    $jamTerisiHariIni[] = sprintf('%02d:00', $h);
                }
            }
        }

        return view('public.home', compact('studios', 'semuaStudio', 'studioUtama', 'jamTerisiHariIni'));
    }

    public function detail(Request $request, Studio $studio)
    {
        Reservasi::batalkanKedaluwarsa();
        if (method_exists(Reservasi::class, 'selesaikanOtomatisYangHabis')) {
            Reservasi::selesaikanOtomatisYangHabis();
        }

        $studio->load(['fotos', 'fasilitas', 'ulasans.user']);
        $rataRating = round($studio->ulasans->avg('rating') ?? 0, 1);
        $totalUlasan = $studio->ulasans->count();

        $tanggal = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)->toDateString()
            : Carbon::today()->toDateString();

        $jamTerisi = [];
        $jadwalTerisi = Reservasi::where('studio_id', $studio->id)
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', ['Menunggu pembayaran', 'Menunggu verifikasi', 'Dikonfirmasi', 'Selesai'])
            ->orderBy('jam_mulai')
            ->get();

        foreach ($jadwalTerisi as $res) {
            $mulai = (int) substr($res->jam_mulai, 0, 2);
            $selesai = (int) substr($res->jam_selesai, 0, 2);
            for ($h = $mulai; $h < $selesai; $h++) {
                $jamTerisi[] = sprintf('%02d:00', $h);
            }
        }

        $reservasiSiapUlas = null;
        if (auth()->check() && auth()->user()->role === 'pelanggan') {
            $reservasiSiapUlas = Reservasi::where('user_id', auth()->id())
                ->where('studio_id', $studio->id)
                ->where('status', 'Selesai')
                ->doesntHave('ulasan')
                ->latest()
                ->first();
        }

        return view('public.detail', compact(
            'studio',
            'rataRating',
            'totalUlasan',
            'tanggal',
            'jamTerisi',
            'jadwalTerisi',
            'reservasiSiapUlas'
        ));
    }
}