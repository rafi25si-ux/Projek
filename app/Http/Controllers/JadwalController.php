<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Studio;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect()->route('admin.jadwal.index', $request->query());
        }

        if (method_exists(Reservasi::class, 'batalkanKedaluwarsa')) {
            Reservasi::batalkanKedaluwarsa();
        }
        if (method_exists(Reservasi::class, 'selesaikanOtomatisYangHabis')) {
            Reservasi::selesaikanOtomatisYangHabis();
        }

        $tanggalInput = $request->input('tanggal');
        try {
            $tanggal = $tanggalInput ? Carbon::parse($tanggalInput)->toDateString() : now()->toDateString();
        } catch (\Throwable $e) {
            $tanggal = now()->toDateString();
        }

        $studios = Studio::where('status', 'aktif')->orderBy('nama')->get();
        $reservasis = Reservasi::whereDate('tanggal', $tanggal)
            ->whereNotIn('status', ['Dibatalkan'])
            ->get()
            ->groupBy('studio_id');

        $isHariIni = $tanggal === now()->toDateString();
        $isMasaLalu = Carbon::parse($tanggal)->startOfDay()->lt(now()->startOfDay());
        $jamSaatIni = (int) now()->format('H');
        $hours = range(9, 21);

        $matrix = [];
        foreach ($studios as $studio) {
            $studioRes = $reservasis->get($studio->id, collect());
            $slots = [];
            foreach ($hours as $h) {
                $hourStr = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
                $hStartMin = $h * 60;
                $hEndMin = $hStartMin + 60;

                $booked = $studioRes->first(function ($r) use ($hStartMin, $hEndMin) {
                    $rStart = ((int) substr($r->jam_mulai, 0, 2)) * 60 + ((int) substr($r->jam_mulai, 3, 2));
                    $rEnd = ((int) substr($r->jam_selesai, 0, 2)) * 60 + ((int) substr($r->jam_selesai, 3, 2));
                    return $hStartMin < $rEnd && $hEndMin > $rStart;
                });

                if ($booked) {
                    $state = 'booked';
                } elseif ($isMasaLalu || ($isHariIni && $h <= $jamSaatIni)) {
                    $state = 'past';
                } else {
                    $state = 'available';
                }

                $slots[$hourStr] = $state;
            }
            $matrix[$studio->id] = $slots;
        }

        return view('public.jadwal', compact('studios', 'tanggal', 'hours', 'matrix'));
    }
}
