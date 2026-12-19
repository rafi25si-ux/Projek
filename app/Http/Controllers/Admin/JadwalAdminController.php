<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Studio;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JadwalAdminController extends Controller
{
    public function index(Request $request)
    {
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

        $studios = Studio::orderBy('nama')->get();
        $reservasis = Reservasi::with('user')
            ->whereDate('tanggal', $tanggal)
            ->whereNotIn('status', ['Dibatalkan'])
            ->get()
            ->groupBy('studio_id');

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

                $slots[$hourStr] = $booked;
            }
            $matrix[$studio->id] = $slots;
        }

        $totalSlotTerisi = collect($matrix)->flatten()->filter()->count();

        return view('admin.jadwal.index', compact('studios', 'tanggal', 'hours', 'matrix', 'totalSlotTerisi'));
    }
}
