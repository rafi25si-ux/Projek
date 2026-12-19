<?php

namespace App\Http\Controllers;

use App\Models\LayananTambahan;
use App\Models\Pembayaran;
use App\Models\Promo;
use App\Models\Reservasi;
use App\Models\ReservasiLayanan;
use App\Models\Studio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    private function hitungDiskonPromo(Promo $promo, float $subtotal): float
    {
        $tipe = strtolower((string) ($promo->tipe_potongan ?? $promo->tipe_diskon ?? $promo->tipe ?? 'nominal'));
        $nilai = (float) (
            $promo->potongan
            ?? $promo->nilai_potongan
            ?? $promo->nilai_diskon
            ?? $promo->besar_potongan
            ?? $promo->nominal
            ?? 0
        );

        $diskon = in_array($tipe, ['persen', 'persentase', 'percent'])
            ? ($subtotal * $nilai) / 100
            : $nilai;

        return $subtotal > 0 ? min($diskon, $subtotal) : $diskon;
    }

    public function cekPromo(Request $request)
    {
        $kodeInput = strtoupper(trim($request->input('kode_promo', $request->input('kode', ''))));

        if ($kodeInput === '') {
            return response()->json([
                'valid' => false,
                'status' => false,
                'message' => 'Silakan masukkan kode promo terlebih dahulu.',
            ], 422);
        }

        $promo = Promo::where('kode', $kodeInput)
            ->whereDate('berlaku_mulai', '<=', now())
            ->whereDate('berlaku_sampai', '>=', now())
            ->first();

        if (!$promo) {
            return response()->json([
                'valid' => false,
                'status' => false,
                'message' => 'Kode promo tidak ditemukan atau sudah kedaluwarsa.',
            ], 422);
        }

        $subtotal = (float) $request->input('subtotal', 0);
        $diskon = $this->hitungDiskonPromo($promo, $subtotal);

        return response()->json([
            'valid' => true,
            'status' => true,
            'promo_id' => $promo->id,
            'kode' => $promo->kode,
            'diskon' => $diskon,
            'total_bayar' => max(0, $subtotal - $diskon),
            'message' => 'Kode promo berhasil diterapkan! Hemat Rp ' . number_format($diskon, 0, ',', '.'),
        ]);
    }

    public function create(Request $request, Studio $studio)
    {
        if (method_exists(Reservasi::class, 'batalkanKedaluwarsa')) {
            Reservasi::batalkanKedaluwarsa();
        }

        if (($studio->status ?? 'aktif') !== 'aktif') {
            return redirect()->route('studio.detail', $studio)
                ->with('error', 'Studio ini sedang nonaktif dan sementara tidak menerima pemesanan.');
        }

        $tanggal = $request->input('tanggal', now()->toDateString());
        $jamMulaiDefault = old('jam_mulai', $request->input('jam_mulai', '09:00'));

        $jadwalTerisi = Reservasi::where('studio_id', $studio->id)
            ->whereDate('tanggal', $tanggal)
            ->whereNotIn('status', ['Dibatalkan'])
            ->orderBy('jam_mulai')
            ->get();

        $layananTambahans = LayananTambahan::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('pelanggan.booking', compact('studio', 'jadwalTerisi', 'tanggal', 'layananTambahans', 'jamMulaiDefault'));
    }

    public function store(Request $request, Studio $studio)
    {
        if (method_exists(Reservasi::class, 'batalkanKedaluwarsa')) {
            Reservasi::batalkanKedaluwarsa();
        }

        if (($studio->status ?? 'aktif') !== 'aktif') {
            return redirect()->route('studio.detail', $studio)
                ->with('error', 'Studio ini sedang nonaktif dan sementara tidak menerima pemesanan.');
        }

        $validated = $request->validate([
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['nullable', 'string'],
            'durasi_jam' => ['nullable', 'integer', 'min:1', 'max:13'],
            'layanan_ids' => ['nullable', 'array'],
            'layanan_ids.*' => ['integer', 'exists:layanan_tambahans,id'],
            'kode_promo' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $jamMulai = Carbon::parse($validated['tanggal'] . ' ' . $validated['jam_mulai']);
        if (!empty($validated['jam_selesai'])) {
            $jamSelesai = Carbon::parse($validated['tanggal'] . ' ' . $validated['jam_selesai']);
            $durasi = (int) $jamMulai->diffInHours($jamSelesai, false);
        } else {
            $durasi = (int) ($validated['durasi_jam'] ?? 1);
            $jamSelesai = $jamMulai->copy()->addHours($durasi);
        }

        if ($durasi < 1 || $durasi > 13) {
            return back()->withInput()->with('error', 'Durasi sewa harus minimal 1 jam dan jam selesai harus setelah jam mulai.');
        }

        $buka = Carbon::parse($validated['tanggal'] . ' 09:00');
        $tutup = Carbon::parse($validated['tanggal'] . ' 22:00');
        if ($jamMulai->lt($buka) || $jamSelesai->gt($tutup)) {
            return back()->withInput()->with('error', 'Jadwal harus berada di dalam jam operasional studio (09:00 - 22:00).');
        }

        if ($jamMulai->lt(now())) {
            return back()->withInput()->with('error', 'Jam mulai sudah terlewat. Silakan pilih jam yang akan datang.');
        }

        $reservasi = DB::transaction(function () use ($studio, $validated, $jamMulai, $jamSelesai, $durasi) {
            $bentrok = Reservasi::where('studio_id', $studio->id)
                ->whereDate('tanggal', $validated['tanggal'])
                ->whereNotIn('status', ['Dibatalkan'])
                ->where(function ($query) use ($jamMulai, $jamSelesai) {
                    $query->where('jam_mulai', '<', $jamSelesai->format('H:i:s'))
                          ->where('jam_selesai', '>', $jamMulai->format('H:i:s'));
                })
                ->lockForUpdate()
                ->exists();

            if ($bentrok) {
                return null;
            }

            $subtotalStudio = $studio->harga_per_jam * $durasi;
            $selectedLayananIds = array_unique(array_map('intval', $validated['layanan_ids'] ?? []));
            $layananItems = !empty($selectedLayananIds)
                ? LayananTambahan::whereIn('id', $selectedLayananIds)->where('status', 'aktif')->get()
                : collect();

            $biayaTambahan = 0;
            $detailLayananRows = [];
            foreach ($layananItems as $layanan) {
                $qty = $layanan->satuan === 'Per Jam' ? $durasi : 1;
                $itemSub = $layanan->harga * $qty;
                $biayaTambahan += $itemSub;
                $detailLayananRows[] = [
                    'layanan_tambahan_id' => $layanan->id,
                    'nama_layanan' => $layanan->nama,
                    'harga_satuan' => $layanan->harga,
                    'qty' => $qty,
                    'subtotal' => $itemSub,
                ];
            }

            $subtotal = $subtotalStudio + $biayaTambahan;
            $diskon = 0;
            $promoId = null;

            if (!empty($validated['kode_promo'])) {
                $promo = Promo::where('kode', strtoupper(trim($validated['kode_promo'])))
                    ->whereDate('berlaku_mulai', '<=', now())
                    ->whereDate('berlaku_sampai', '>=', now())
                    ->first();

                if ($promo) {
                    $promoId = $promo->id;
                    $diskon = $this->hitungDiskonPromo($promo, $subtotal);
                }
            }

            $totalBayar = max(0, $subtotal - $diskon);
            $kodeBooking = 'SMP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $created = Reservasi::create([
                'kode' => $kodeBooking,
                'kode_booking' => $kodeBooking,
                'user_id' => Auth::id(),
                'studio_id' => $studio->id,
                'promo_id' => $promoId,
                'tanggal' => $validated['tanggal'],
                'jam_mulai' => $jamMulai->format('H:i:s'),
                'jam_selesai' => $jamSelesai->format('H:i:s'),
                'durasi_jam' => $durasi,
                'subtotal' => $subtotal,
                'biaya_tambahan' => $biayaTambahan,
                'diskon' => $diskon,
                'total_harga' => $totalBayar,
                'total_bayar' => $totalBayar,
                'catatan' => $validated['catatan'] ?? null,
                'reschedule_count' => 0,
                'status' => 'Menunggu pembayaran',
            ]);

            foreach ($detailLayananRows as $row) {
                ReservasiLayanan::create([
                    'reservasi_id' => $created->id,
                    ...$row,
                ]);
            }

            return $created;
        });

        if (!$reservasi) {
            return back()->withInput()->with(
                'error',
                'Gagal memesan! Jadwal studio pada ' . $jamMulai->format('H:i') . ' - ' . $jamSelesai->format('H:i') . ' sudah dipesan pelanggan lain.'
            );
        }

        $namaStudio = $studio->nama ?? $studio->nama_studio ?? 'Studio Musik';
        $kode = $reservasi->kode_booking ?? $reservasi->kode;
        $reservasi->kirimNotifikasiPelanggan(
            judul: 'Reservasi Berhasil Dibuat',
            pesan: "Pesanan #{$kode} untuk {$namaStudio} berhasil dibuat. Segera unggah bukti transfer dalam 5 menit.",
            kategori: 'booking',
            ikon: 'bi-calendar-check-fill',
            warna: 'info',
            aksiLabel: 'Lanjutkan pembayaran'
        );

        return redirect()->route('riwayat.detail', $reservasi)
            ->with('success', 'Reservasi berhasil dibuat! Silakan lakukan pembayaran dalam 5 menit dan unggah bukti transfer.');
    }

    public function riwayat(Request $request)
    {
        if (method_exists(Reservasi::class, 'batalkanKedaluwarsa')) {
            Reservasi::batalkanKedaluwarsa();
        }
        if (method_exists(Reservasi::class, 'selesaikanOtomatisYangHabis')) {
            Reservasi::selesaikanOtomatisYangHabis();
        }

        $query = Reservasi::with(['studio.fotos', 'pembayaran', 'ulasan'])
            ->where('user_id', Auth::id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reservasis = $query->latest()->paginate(10)->withQueryString();

        return view('pelanggan.riwayat', compact('reservasis'));
    }

    public function detail(Reservasi $reservasi)
    {
        abort_if($reservasi->user_id !== Auth::id(), 403);

        if (method_exists(Reservasi::class, 'batalkanKedaluwarsa')) {
            Reservasi::batalkanKedaluwarsa();
        }
        if (method_exists(Reservasi::class, 'selesaikanOtomatisYangHabis')) {
            Reservasi::selesaikanOtomatisYangHabis();
        }
        $reservasi->refresh();

        $reservasi->load(['studio.fotos', 'promo', 'pembayaran', 'ulasan', 'layanans']);

        return view('pelanggan.detail_reservasi', compact('reservasi'));
    }

    public function cekStatus(Reservasi $reservasi)
    {
        abort_if($reservasi->user_id !== Auth::id(), 403);

        if (method_exists(Reservasi::class, 'selesaikanOtomatisYangHabis')) {
            Reservasi::selesaikanOtomatisYangHabis();
            $reservasi->refresh();
        }

        return response()->json([
            'status' => $reservasi->status,
        ]);
    }

    public function uploadBukti(Request $request, Reservasi $reservasi)
    {
        abort_if($reservasi->user_id !== Auth::id(), 403);

        if (method_exists(Reservasi::class, 'batalkanKedaluwarsa')) {
            Reservasi::batalkanKedaluwarsa();
            $reservasi->refresh();
        }

        if ($reservasi->status === 'Dibatalkan') {
            return back()->with('error', 'Batas waktu pembayaran 5 menit telah habis. Reservasi otomatis dibatalkan.');
        }

        $request->validate([
            'metode_pembayaran' => ['required', 'string', 'max:50'],
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $request->file('bukti')->store('bukti-pembayaran', 'public');

        Pembayaran::create([
            'reservasi_id' => $reservasi->id,
            'metode_pembayaran' => $request->metode_pembayaran,
            'jumlah' => $reservasi->total_bayar,
            'bukti_path' => $path,
            'status' => 'Menunggu verifikasi',
        ]);

        $reservasi->update(['status' => 'Menunggu verifikasi']);

        $kode = $reservasi->kode_booking ?? $reservasi->kode;
        $namaStudio = $reservasi->studio->nama ?? $reservasi->studio->nama_studio ?? 'Studio Musik';
        $reservasi->kirimNotifikasiPelanggan(
            judul: 'Bukti Pembayaran Terunggah',
            pesan: "Bukti transfer untuk {$namaStudio} (#{$kode}) sudah diterima dan sedang menunggu verifikasi Admin.",
            kategori: 'pembayaran_proses',
            ikon: 'bi-hourglass-split',
            warna: 'warning',
            aksiLabel: 'Cek status pembayaran'
        );
        $reservasi->kirimNotifikasiAdmin(
            judul: 'Pembayaran Baru Perlu Verifikasi',
            pesan: (Auth::user()->name ?? 'Pelanggan') . " mengunggah bukti transfer untuk {$namaStudio} (#{$kode}).",
            url: route('admin.pembayaran.index', ['status' => 'Menunggu verifikasi']),
            kategori: 'verifikasi_pembayaran',
            ikon: 'bi-credit-card-2-front-fill',
            warna: 'warning',
            aksiLabel: 'Verifikasi pembayaran sekarang'
        );

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi Admin.');
    }

    public function batal(Reservasi $reservasi)
    {
        abort_if($reservasi->user_id !== Auth::id(), 403);

        if (in_array($reservasi->status, ['Selesai', 'Dibatalkan'])) {
            return back()->with('error', 'Reservasi tidak dapat dibatalkan.');
        }

        $bolehH1 = now()->startOfDay()->lt(Carbon::parse($reservasi->tanggal)->startOfDay());
        if ($reservasi->status !== 'Menunggu pembayaran' && !$bolehH1) {
            return back()->with('error', 'Pembatalan hanya dapat dilakukan paling lambat H-1 sebelum tanggal sesi.');
        }

        $reservasi->update(['status' => 'Dibatalkan']);

        $kode = $reservasi->kode_booking ?? $reservasi->kode;
        $namaStudio = $reservasi->studio->nama ?? $reservasi->studio->nama_studio ?? 'Studio Musik';
        $reservasi->kirimNotifikasiPelanggan(
            judul: 'Reservasi Dibatalkan',
            pesan: "Reservasi #{$kode} di {$namaStudio} telah dibatalkan sesuai permintaan Anda.",
            kategori: 'dibatalkan',
            ikon: 'bi-x-circle-fill',
            warna: 'danger',
            aksiLabel: 'Lihat detail reservasi'
        );
        $reservasi->kirimNotifikasiAdmin(
            judul: 'Reservasi Dibatalkan Pelanggan',
            pesan: (Auth::user()->name ?? 'Pelanggan') . " membatalkan pesanan #{$kode} ({$namaStudio}).",
            url: route('admin.reservasi.index'),
            kategori: 'dibatalkan',
            ikon: 'bi-x-circle-fill',
            warna: 'danger',
            aksiLabel: 'Lihat data reservasi'
        );

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }

    public function reschedule(Request $request, Reservasi $reservasi)
    {
        abort_if($reservasi->user_id !== Auth::id(), 403);

        if (in_array($reservasi->status, ['Selesai', 'Dibatalkan'])) {
            return back()->with('error', 'Reservasi yang sudah selesai atau dibatalkan tidak dapat dijadwalkan ulang.');
        }

        $bolehH1 = now()->startOfDay()->lt(Carbon::parse($reservasi->tanggal)->startOfDay());
        if (!$bolehH1) {
            return back()->with('error', 'Perubahan jadwal (reschedule) hanya dapat diajukan paling lambat H-1 sebelum tanggal main.');
        }

        if (($reservasi->studio->status ?? 'aktif') !== 'aktif') {
            return back()->with('error', 'Studio sedang nonaktif sehingga jadwal tidak dapat diubah ke studio ini.');
        }

        $validated = $request->validate([
            'tanggal_baru' => ['required', 'date', 'after:today'],
            'jam_mulai_baru' => ['required', 'date_format:H:i'],
        ], [
            'tanggal_baru.after' => 'Tanggal jadwal baru harus minimal esok hari (H-1).',
            'jam_mulai_baru.date_format' => 'Format jam mulai baru tidak valid.',
        ]);

        $durasi = max(1, (int) $reservasi->durasi_jam);
        $jamMulaiBaru = Carbon::parse($validated['tanggal_baru'] . ' ' . $validated['jam_mulai_baru']);
        $jamSelesaiBaru = $jamMulaiBaru->copy()->addHours($durasi);
        $buka = Carbon::parse($validated['tanggal_baru'] . ' 09:00');
        $tutup = Carbon::parse($validated['tanggal_baru'] . ' 22:00');

        if ($jamMulaiBaru->lt($buka) || $jamSelesaiBaru->gt($tutup)) {
            return back()->with('error', 'Jadwal baru (' . $jamMulaiBaru->format('H:i') . ' - ' . $jamSelesaiBaru->format('H:i') . ') berada di luar jam operasional studio (09:00 - 22:00).');
        }

        $berhasil = DB::transaction(function () use ($reservasi, $validated, $jamMulaiBaru, $jamSelesaiBaru) {
            $bentrok = Reservasi::where('studio_id', $reservasi->studio_id)
                ->where('id', '!=', $reservasi->id)
                ->whereDate('tanggal', $validated['tanggal_baru'])
                ->whereNotIn('status', ['Dibatalkan'])
                ->where(function ($query) use ($jamMulaiBaru, $jamSelesaiBaru) {
                    $query->where('jam_mulai', '<', $jamSelesaiBaru->format('H:i:s'))
                          ->where('jam_selesai', '>', $jamMulaiBaru->format('H:i:s'));
                })
                ->lockForUpdate()
                ->exists();

            if ($bentrok) {
                return false;
            }

            $reservasi->update([
                'tanggal' => $validated['tanggal_baru'],
                'jam_mulai' => $jamMulaiBaru->format('H:i:s'),
                'jam_selesai' => $jamSelesaiBaru->format('H:i:s'),
                'reschedule_count' => (int) ($reservasi->reschedule_count ?? 0) + 1,
            ]);

            return true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Jadwal baru pada ' . Carbon::parse($validated['tanggal_baru'])->format('d M Y') . ' pukul ' . $jamMulaiBaru->format('H:i') . ' - ' . $jamSelesaiBaru->format('H:i') . ' sudah terisi pelanggan lain.');
        }

        $kode = $reservasi->kode_booking ?? $reservasi->kode;
        $namaStudio = $reservasi->studio->nama ?? $reservasi->studio->nama_studio ?? 'Studio Musik';
        $tglLabel = Carbon::parse($validated['tanggal_baru'])->format('d M Y');
        $rentangLabel = $jamMulaiBaru->format('H:i') . ' - ' . $jamSelesaiBaru->format('H:i');

        $reservasi->kirimNotifikasiPelanggan(
            judul: 'Jadwal Berhasil Diubah (Reschedule)',
            pesan: "Jadwal #{$kode} ({$namaStudio}) berhasil dipindahkan ke {$tglLabel} pukul {$rentangLabel}.",
            kategori: 'reschedule',
            ikon: 'bi-calendar2-week-fill',
            warna: 'info',
            aksiLabel: 'Lihat detail jadwal baru'
        );
        $reservasi->kirimNotifikasiAdmin(
            judul: 'Pelanggan Reschedule Jadwal',
            pesan: (Auth::user()->name ?? 'Pelanggan') . " mengubah jadwal #{$kode} ({$namaStudio}) ke {$tglLabel} ({$rentangLabel}).",
            url: route('admin.reservasi.index', ['search' => $kode]),
            kategori: 'reschedule',
            ikon: 'bi-calendar2-week-fill',
            warna: 'warning',
            aksiLabel: 'Periksa jadwal baru'
        );

        return back()->with('success', "Jadwal berhasil diubah ke {$tglLabel} pukul {$rentangLabel}.");
    }

    public function invoice(Reservasi $reservasi)
    {
        abort_if($reservasi->user_id !== Auth::id(), 403);
        abort_if(!in_array($reservasi->status, ['Dikonfirmasi', 'Selesai']), 403);

        $reservasi->load(['user', 'studio', 'promo', 'pembayaran', 'layanans']);

        return view('pelanggan.invoice', compact('reservasi'));
    }
}