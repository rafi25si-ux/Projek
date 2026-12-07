<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Studio;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Ulasan::with(['user', 'studio', 'reservasi']);

        if ($request->filled('studio_id')) {
            $query->where('studio_id', $request->studio_id);
        }

        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->rating);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('komentar', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('reservasi', fn ($r) => $r->where('kode_booking', 'like', "%{$search}%")
                      ->orWhere('kode', 'like', "%{$search}%"));
            });
        }

        $ulasans = $query->latest()->paginate(15)->withQueryString();
        $studios = Studio::orderBy('nama')->get();

        $totalUlasan = Ulasan::count();
        $rataRataRating = $totalUlasan > 0 ? round((float) Ulasan::avg('rating'), 1) : 0;
        $jumlahBintang5 = Ulasan::where('rating', 5)->count();
        $jumlahPerluPerhatian = Ulasan::where('rating', '<=', 3)->count();

        return view('admin.ulasan.index', compact(
            'ulasans',
            'studios',
            'totalUlasan',
            'rataRataRating',
            'jumlahBintang5',
            'jumlahPerluPerhatian'
        ));
    }

    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();

        return back()->with('success', 'Ulasan pelanggan berhasil dihapus.');
    }
}
