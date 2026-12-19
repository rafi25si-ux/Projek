<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananTambahan;
use Illuminate\Http\Request;

class LayananTambahanController extends Controller
{
    public function index()
    {
        $layanans = LayananTambahan::withCount('reservasiLayanans')->latest()->paginate(15);

        return view('admin.layanan.index', compact('layanans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:layanan_tambahans,nama'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'harga' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'in:Per Sesi,Per Jam'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        LayananTambahan::create($validated);

        return back()->with('success', 'Layanan tambahan sewa alat berhasil ditambahkan.');
    }

    public function update(Request $request, LayananTambahan $layanan)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:layanan_tambahans,nama,' . $layanan->id],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'harga' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'in:Per Sesi,Per Jam'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $layanan->update($validated);

        return back()->with('success', 'Layanan tambahan berhasil diperbarui.');
    }

    public function destroy(LayananTambahan $layanan)
    {
        $sedangDipakai = $layanan->reservasiLayanans()
            ->whereHas('reservasi', function ($q) {
                $q->whereIn('status', ['Menunggu pembayaran', 'Menunggu verifikasi', 'Dikonfirmasi']);
            })
            ->exists();

        if ($sedangDipakai) {
            return back()->with('error', 'Layanan tidak dapat dihapus karena sedang digunakan pada reservasi aktif. Ubah status menjadi Nonaktif jika ingin menyembunyikannya.');
        }

        $layanan->delete();

        return back()->with('success', 'Layanan tambahan berhasil dihapus.');
    }
}
