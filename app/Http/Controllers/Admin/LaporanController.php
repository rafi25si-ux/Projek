<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Studio;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private function buildQuery(Request $request)
    {
        $query = Reservasi::with(['user', 'studio', 'promo', 'layanans'])
            ->whereIn('status', ['Dikonfirmasi', 'Selesai']);

        $bulan = $request->input('bulan', (string) now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        if ($bulan !== 'semua' && is_numeric($bulan) && (int) $bulan >= 1 && (int) $bulan <= 12) {
            $query->whereMonth('tanggal', (int) $bulan);
        }

        if ($tahun > 2000) {
            $query->whereYear('tanggal', $tahun);
        }

        if ($request->filled('studio_id')) {
            $query->where('studio_id', (int) $request->studio_id);
        }

        return [$query, $bulan, $tahun];
    }

    public function index(Request $request)
    {
        if (method_exists(Reservasi::class, 'selesaikanOtomatisYangHabis')) {
            Reservasi::selesaikanOtomatisYangHabis();
        }

        [$query, $bulan, $tahun] = $this->buildQuery($request);

        $semuaTransaksi = $query->orderByDesc('tanggal')->orderByDesc('jam_mulai')->get();
        $studios = Studio::orderBy('nama')->get();

        $totalPendapatan = $semuaTransaksi->sum(fn ($r) => (int) ($r->total_bayar ?: $r->total_harga));
        $totalBiayaTambahan = $semuaTransaksi->sum(fn ($r) => (int) ($r->biaya_tambahan ?? 0));
        $totalDiskon = $semuaTransaksi->sum(fn ($r) => (int) ($r->diskon ?? 0));
        $totalSewaStudio = max(0, $semuaTransaksi->sum(fn ($r) => (int) (($r->subtotal ?: $r->total_bayar) - ($r->biaya_tambahan ?? 0))));
        $totalTransaksi = $semuaTransaksi->count();
        $totalJamTerjual = $semuaTransaksi->sum('durasi_jam');
        $rataTransaksi = $totalTransaksi > 0 ? round($totalPendapatan / $totalTransaksi) : 0;

        $rekapPerStudio = $semuaTransaksi->groupBy('studio_id')->map(function ($items) {
            $first = $items->first();
            return (object) [
                'nama_studio' => $first->studio->nama ?? $first->studio->nama_studio ?? 'Studio Dihapus',
                'jumlah_sesi' => $items->count(),
                'total_jam' => $items->sum('durasi_jam'),
                'pendapatan_addon' => $items->sum(fn ($r) => (int) ($r->biaya_tambahan ?? 0)),
                'total_diskon' => $items->sum(fn ($r) => (int) ($r->diskon ?? 0)),
                'total_pendapatan' => $items->sum(fn ($r) => (int) ($r->total_bayar ?: $r->total_harga)),
            ];
        })->sortByDesc('total_pendapatan')->values();

        $tahunTersedia = range((int) now()->year + 1, max(2024, (int) now()->year - 3));
        $periodeLabel = ($bulan === 'semua' ? 'Sepanjang Tahun ' : Carbon::create()->month((int) $bulan)->translatedFormat('F') . ' ') . $tahun;

        return view('admin.laporan.index', compact(
            'semuaTransaksi',
            'studios',
            'bulan',
            'tahun',
            'tahunTersedia',
            'periodeLabel',
            'totalPendapatan',
            'totalSewaStudio',
            'totalBiayaTambahan',
            'totalDiskon',
            'totalTransaksi',
            'totalJamTerjual',
            'rataTransaksi',
            'rekapPerStudio'
        ));
    }
}
