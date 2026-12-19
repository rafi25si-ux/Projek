<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiAdminController extends Controller
{
    public function index(Request $request)
    {
        if (method_exists(Reservasi::class, 'batalkanKedaluwarsa')) {
            Reservasi::batalkanKedaluwarsa();
        }
        if (method_exists(Reservasi::class, 'selesaikanOtomatisYangHabis')) {
            Reservasi::selesaikanOtomatisYangHabis();
        }

        $query = Reservasi::with(['user', 'studio', 'promo', 'pembayaran', 'ulasan', 'layanans']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('kode_booking', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $reservasis = $query->latest()->paginate(15)->withQueryString();

        return view('admin.reservasi.index', compact('reservasis'));
    }

    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu pembayaran,Menunggu verifikasi,Dikonfirmasi,Selesai,Dibatalkan'],
        ]);

        $kode = $reservasi->kode_booking ?? $reservasi->kode;
        $statusLama = $reservasi->status;

        if ($validated['status'] === 'Selesai' && method_exists($reservasi, 'selesaikanDanNotifikasi')) {
            $reservasi->selesaikanDanNotifikasi();

            return back()->with('success', "Sesi reservasi {$kode} telah diselesaikan! Notifikasi & email ajakan ulasan berhasil dikirim ke pelanggan.");
        }

        $reservasi->update(['status' => $validated['status']]);

        if ($statusLama !== $validated['status']) {
            $reservasi->loadMissing(['user', 'studio']);
            $namaStudio = $reservasi->studio->nama ?? $reservasi->studio->nama_studio ?? 'Studio Musik';

            if ($validated['status'] === 'Dikonfirmasi') {
                $reservasi->kirimNotifikasiPelanggan(
                    judul: 'Pembayaran Berhasil & Dikonfirmasi',
                    pesan: "Reservasi {$namaStudio} (#{$kode}) telah dikonfirmasi oleh Admin. Sampai jumpa di studio!",
                    kategori: 'pembayaran_berhasil',
                    ikon: 'bi-check-circle-fill',
                    warna: 'success',
                    aksiLabel: 'Lihat detail & cetak invoice'
                );
            } elseif ($validated['status'] === 'Dibatalkan') {
                $reservasi->kirimNotifikasiPelanggan(
                    judul: 'Reservasi Dibatalkan',
                    pesan: "Status reservasi {$namaStudio} (#{$kode}) diperbarui menjadi Dibatalkan oleh Admin.",
                    kategori: 'dibatalkan',
                    ikon: 'bi-x-circle-fill',
                    warna: 'danger',
                    aksiLabel: 'Lihat detail reservasi'
                );
            }
        }

        return back()->with('success', 'Status reservasi ' . $kode . ' diperbarui menjadi ' . $validated['status'] . '.');
    }

    public function destroy(Reservasi $reservasi)
    {
        if (!in_array($reservasi->status, ['Menunggu pembayaran', 'Dibatalkan'])) {
            return back()->with('error', 'Hanya reservasi berstatus Menunggu pembayaran atau Dibatalkan yang dapat dihapus.');
        }

        $kode = $reservasi->kode_booking ?? $reservasi->kode;
        $reservasi->delete();

        return back()->with('success', 'Reservasi ' . $kode . ' berhasil dihapus.');
    }
}