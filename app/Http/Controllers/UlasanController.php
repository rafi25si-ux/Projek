<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function index()
    {
        // Otomatis selesaikan sesi yang waktunya sudah habis & kirim notifikasi ulasan
        Reservasi::selesaikanOtomatisYangHabis();

        $reservasiBelumDiulas = Reservasi::with(['studio.fotos'])
            ->where('user_id', Auth::id())
            ->where('status', 'Selesai')
            ->doesntHave('ulasan')
            ->latest()
            ->get();

        $ulasanSaya = Ulasan::with(['studio', 'reservasi'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pelanggan.ulasan', compact('reservasiBelumDiulas', 'ulasanSaya'));
    }

    public function store(Request $request, Reservasi $reservasi)
    {
        abort_if($reservasi->user_id !== Auth::id(), 403);

        if ($reservasi->status !== 'Selesai') {
            return back()->with('error', 'Ulasan hanya dapat diberikan setelah waktu sesi studio Anda selesai.');
        }

        if ($reservasi->ulasan) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk reservasi ini.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'max:1000'],
        ]);

        Ulasan::create([
            'user_id' => Auth::id(),
            'studio_id' => $reservasi->studio_id,
            'reservasi_id' => $reservasi->id,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'],
        ]);

        $reservasi->loadMissing('studio');
        $namaStudio = $reservasi->studio->nama ?? $reservasi->studio->nama_studio ?? 'Studio Musik';
        $reservasi->kirimNotifikasiAdmin(
            judul: "Ulasan & Rating Baru ({$validated['rating']}/5)",
            pesan: (Auth::user()->name ?? 'Pelanggan') . " memberikan rating {$validated['rating']}/5 untuk {$namaStudio}.",
            url: route('admin.ulasan.index'),
            kategori: 'ulasan_baru',
            ikon: 'bi-star-fill',
            warna: 'warning',
            aksiLabel: 'Lihat ulasan pelanggan'
        );

        return back()->with('success', 'Terima kasih! Ulasan Anda telah berhasil dikirim.');
    }
}