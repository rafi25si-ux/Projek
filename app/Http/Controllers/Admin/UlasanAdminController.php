<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;

class UlasanAdminController extends Controller
{
    public function index()
    {
        $ulasans = Ulasan::with(['user', 'studio', 'reservasi'])
            ->latest()
            ->paginate(15);

        $totalUlasan = Ulasan::count();
        $rataRataRating = Ulasan::avg('rating') ?? 0;
        $bintangLima = Ulasan::where('rating', 5)->count();
        $ratingEvaluasi = Ulasan::where('rating', '<=', 3)->count();

        return view('admin.ulasan.index', compact(
            'ulasans',
            'totalUlasan',
            'rataRataRating',
            'bintangLima',
            'ratingEvaluasi'
        ));
    }

    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}