@extends('layouts.app')

@section('title', 'Detail Reservasi ' . ($reservasi->kode_booking ?? $reservasi->kode))

@push('styles')
<style>
    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.65rem 0;
        border-bottom: 1px dashed #e2e8f0;
        font-size: 0.92rem;
    }
    .detail-row:last-child {
        border-bottom: none;
    }
</style>
@endpush

@section('content')
@php
    $kodeBooking = $reservasi->kode_booking ?? $reservasi->kode;
    $namaStudio = $reservasi->studio->nama ?? $reservasi->studio->nama_studio ?? '-';
    $totalBayar = $reservasi->total_bayar ?: $reservasi->total_harga;
    $batasBayarTimestamp = $reservasi->created_at->copy()->addMinutes(5)->timestamp * 1000;
    $badgeClass = match($reservasi->status) {
        'Menunggu pembayaran' => 'bg-warning text-dark',
        'Menunggu verifikasi' => 'bg-info text-dark',
        'Dikonfirmasi' => 'bg-primary',
        'Selesai' => 'bg-success',
        'Dibatalkan' => 'bg-danger',
        default => 'bg-secondary'
    };
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <a href="{{ route('riwayat') }}" class="text-decoration-none text-secondary fw-medium small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
        </a>
        <h3 class="fw-bold mt-1 mb-0 text-dark">Detail Reservasi <span style="color: var(--app-accent);">#{{ $kodeBooking }}</span></h3>
    </div>
    @php
        $bolehBatalH1 = now()->startOfDay()->lt(\Carbon\Carbon::parse($reservasi->tanggal)->startOfDay());
        $bisaDibatalkan = $reservasi->status === 'Menunggu pembayaran'
            || (in_array($reservasi->status, ['Menunggu verifikasi', 'Dikonfirmasi']) && $bolehBatalH1);
        $bisaReschedule = in_array($reservasi->status, ['Menunggu pembayaran', 'Menunggu verifikasi', 'Dikonfirmasi']) && $bolehBatalH1;
    @endphp
    <div class="d-flex flex-wrap gap-2">
        @if(in_array($reservasi->status, ['Dikonfirmasi', 'Selesai']))
            <a href="{{ route('riwayat.invoice', $reservasi) }}" target="_blank" class="btn btn-brand">
                <i class="bi bi-printer me-1"></i> Cetak Invoice
            </a>
        @endif
        @if($bisaReschedule)
            <button type="button" class="btn btn-outline-brand px-3" data-bs-toggle="modal" data-bs-target="#rescheduleModal">
                <i class="bi bi-calendar2-week me-1"></i> Reschedule Jadwal
            </button>
        @endif
        @if($bisaDibatalkan)
            <form action="{{ route('riwayat.batal', $reservasi) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?')">
                @csrf
                <button type="submit" class="btn btn-outline-danger rounded-2 px-3">Batalkan Pesanan</button>
            </form>
        @elseif(in_array($reservasi->status, ['Menunggu verifikasi', 'Dikonfirmasi']))
            <button type="button" class="btn btn-outline-secondary rounded-2 px-3" disabled title="Pembatalan dan reschedule hanya dapat dilakukan paling lambat H-1 sebelum tanggal sesi">
                Batas Ubah H-1 Lewat
            </button>
        @endif
    </div>
</div>

<div class="row g-4">
    <!-- Kiri: Info Reservasi & Ulasan -->
    <div class="col-lg-7">
        <div class="surface-card overflow-hidden mb-4">
            <div class="px-4 py-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <span class="text-secondary fw-semibold small">Status Pesanan</span>
                <div class="d-flex align-items-center gap-2">
                    @if($reservasi->status === 'Menunggu verifikasi')
                        <span class="small text-info d-inline-flex align-items-center gap-1" title="Halaman otomatis diperbarui saat Admin mengonfirmasi">
                            <span class="spinner-grow spinner-grow-sm" role="status"></span> Menunggu konfirmasi
                        </span>
                    @endif
                    <span class="badge {{ $badgeClass }} px-3 py-2">{{ $reservasi->status }}</span>
                </div>
            </div>

            <div class="p-4">
                <div class="mb-4">
                    <div class="detail-row">
                        <span class="text-muted">Studio</span>
                        <span class="fw-bold text-dark">{{ $namaStudio }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="text-muted">Tanggal Main</span>
                        <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="text-muted">Waktu &amp; Durasi</span>
                        <span class="fw-bold" style="color: var(--app-accent);">{{ substr($reservasi->jam_mulai, 0, 5) }} - {{ substr($reservasi->jam_selesai, 0, 5) }} ({{ $reservasi->durasi_jam }} Jam)</span>
                    </div>
                    <div class="detail-row">
                        <span class="text-muted">Catatan</span>
                        <span class="text-dark">{{ $reservasi->catatan ?: '-' }}</span>
                    </div>
                </div>

                @php
                    $addonTotal = (int) ($reservasi->biaya_tambahan ?? 0);
                    $subtotalStudio = max(0, (int) (($reservasi->subtotal ?: $totalBayar) - $addonTotal));
                @endphp
                <h6 class="fw-bold text-dark mb-2">Rincian Pembayaran</h6>
                <div class="detail-row">
                    <span class="text-muted">Sewa Studio ({{ $reservasi->durasi_jam }} jam)</span>
                    <span class="text-dark">Rp {{ number_format($subtotalStudio, 0, ',', '.') }}</span>
                </div>
                @if($reservasi->layanans && $reservasi->layanans->isNotEmpty())
                    @foreach($reservasi->layanans as $addon)
                        <div class="detail-row">
                            <span class="text-muted">
                                Add-On: {{ $addon->nama_layanan }} ({{ $addon->qty }}x)
                            </span>
                            <span class="text-dark">Rp {{ number_format($addon->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                @endif
                @if(($reservasi->diskon ?? 0) > 0)
                    <div class="detail-row">
                        <span class="text-muted">Diskon {{ $reservasi->promo ? '(' . $reservasi->promo->kode . ')' : '' }}</span>
                        <span class="text-success fw-semibold">- Rp {{ number_format($reservasi->diskon, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="mt-3 p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark">Total Bayar</span>
                    <span class="fs-4 fw-bold" style="color: var(--app-accent);">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Form Ulasan jika status Selesai -->
        @if($reservasi->status === 'Selesai')
            <div class="surface-card overflow-hidden" id="formUlasan">
                <div class="px-4 py-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-star-fill text-warning me-1"></i> Ulasan &amp; Rating Anda</h6>
                    @if($reservasi->ulasan)
                        <span class="badge bg-white text-dark border px-3 py-1 fw-bold">
                            <i class="bi bi-star-fill text-warning me-1"></i>{{ $reservasi->ulasan->rating }}/5
                        </span>
                    @endif
                </div>
                <div class="p-4">
                    @if($reservasi->ulasan)
                        <div class="p-3 rounded-3 bg-light border">
                            <div class="text-warning mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $reservasi->ulasan->rating ? 'bi-star-fill' : 'bi-star text-muted' }}"></i>
                                @endfor
                                <span class="small text-muted ms-2">{{ $reservasi->ulasan->created_at?->format('d M Y') }}</span>
                            </div>
                            <p class="mb-0 text-dark">{{ $reservasi->ulasan->komentar }}</p>
                        </div>
                    @else
                        @include('partials.star-rating-form', ['reservasi' => $reservasi, 'dark' => false])
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Kanan: Instruksi & Upload Bukti Pembayaran -->
    <div class="col-lg-5">
        <div class="surface-card overflow-hidden">
            <div class="px-4 py-3 bg-light border-bottom">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-bank me-2 text-secondary"></i>Informasi &amp; Bukti Pembayaran</h6>
            </div>
            <div class="p-4">
                @if($reservasi->status === 'Menunggu pembayaran')
                    <div class="alert alert-danger d-flex justify-content-between align-items-center py-2 px-3 mb-3">
                        <span class="small fw-semibold"><i class="bi bi-alarm me-1"></i> Batas Waktu Bayar:</span>
                        <span class="badge bg-danger fs-6 font-monospace" id="countdownTimer">05:00</span>
                    </div>
                @endif

                <div class="p-3 rounded-3 bg-light border mb-3">
                    <div class="small text-muted mb-1">Metode Pembayaran</div>
                    <div class="fw-bold text-dark mb-3"><i class="bi bi-credit-card-2-front me-1 text-secondary"></i> Transfer Bank Mandiri</div>

                    <div class="small text-muted mb-1">Nomor Rekening</div>
                    <div class="d-flex justify-content-between align-items-center bg-white border rounded-2 px-3 py-2 my-1">
                        <span class="fs-5 fw-bold font-monospace" style="color: var(--app-accent);" id="noRekMandiri">1080031980353</span>
                        <button type="button" class="btn btn-sm btn-outline-brand" onclick="salinRekening(this)">
                            <i class="bi bi-clipboard me-1"></i> Salin
                        </button>
                    </div>
                    <div class="small text-muted mt-2">a.n. <strong class="text-dark">Studio Musik Positif</strong></div>

                    <hr class="my-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted">Total Transfer:</span>
                        <strong class="fs-5" style="color: var(--app-accent);">Rp {{ number_format($totalBayar, 0, ',', '.') }}</strong>
                    </div>
                </div>

                @if($reservasi->pembayaran)
                    <div class="mb-3">
                        <span class="text-muted small d-block">Metode Pembayaran:</span>
                        <strong class="text-dark">{{ $reservasi->pembayaran->metode_pembayaran }}</strong>
                    </div>
                    <div class="mb-3">
                        <span class="text-muted small d-block">Status Verifikasi:</span>
                        <span class="badge {{ $reservasi->pembayaran->status === 'Disetujui' ? 'bg-success' : ($reservasi->pembayaran->status === 'Ditolak' ? 'bg-danger' : 'bg-info text-dark') }} mt-1">
                            {{ $reservasi->pembayaran->status }}
                        </span>
                    </div>
                    @if($reservasi->pembayaran->alasan_penolakan)
                        <div class="alert alert-danger py-2 small mb-3">
                            <strong>Alasan Ditolak:</strong> {{ $reservasi->pembayaran->alasan_penolakan }}
                        </div>
                    @endif
                    <div class="mb-3">
                        <span class="text-muted small d-block mb-2">Bukti Transfer Terunggah:</span>
                        <a href="{{ asset('storage/' . $reservasi->pembayaran->bukti_path) }}" target="_blank">
                            <img src="{{ asset('storage/' . $reservasi->pembayaran->bukti_path) }}" class="img-fluid rounded-3 border" alt="Bukti Pembayaran">
                        </a>
                    </div>
                @endif

                @if($reservasi->status === 'Menunggu pembayaran' || ($reservasi->pembayaran && $reservasi->pembayaran->status === 'Ditolak'))
                    <form action="{{ route('riwayat.upload_bukti', $reservasi) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="metode_pembayaran" value="Transfer Bank Mandiri">

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark small">Upload Bukti Transfer (JPG/PNG, Max 2MB)</label>
                            <input type="file" name="bukti" class="form-control @error('bukti') is-invalid @enderror" accept="image/*" required>
                            @error('bukti')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-brand w-100 py-2">
                            <i class="bi bi-upload me-1"></i> Kirim Bukti Pembayaran
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function salinRekening(btn) {
        const norek = document.getElementById('noRekMandiri').innerText;
        navigator.clipboard.writeText(norek).then(() => {
            btn.innerHTML = '<i class="bi bi-check2 me-1"></i> Tersalin';
            btn.classList.replace('btn-outline-brand', 'btn-success');
            setTimeout(() => {
                btn.innerHTML = '<i class="bi bi-clipboard me-1"></i> Salin';
                btn.classList.replace('btn-success', 'btn-outline-brand');
            }, 2000);
        });
    }

    @if($reservasi->status === 'Menunggu pembayaran')
    document.addEventListener('DOMContentLoaded', function () {
        const deadline = {{ $batasBayarTimestamp }};
        const timerEl = document.getElementById('countdownTimer');

        function updateTimer() {
            const now = new Date().getTime();
            const distance = deadline - now;

            if (distance <= 0) {
                timerEl.textContent = '00:00';
                window.location.reload();
                return;
            }

            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            timerEl.textContent = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    });
    @endif

    @if($reservasi->status === 'Menunggu verifikasi')
    (function () {
        const statusAwal = @json($reservasi->status);
        const urlCekStatus = "{{ route('riwayat.cek-status', $reservasi) }}";

        const intervalCek = setInterval(() => {
            fetch(urlCekStatus, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.ok ? res.json() : null)
            .then(data => {
                if (data && data.status && data.status !== statusAwal) {
                    clearInterval(intervalCek);
                    window.location.reload();
                }
            })
            .catch(() => {});
        }, 5000);
    })();
    @endif
</script>

@if($bisaReschedule)
<!-- Modal Reschedule Jadwal H-1 -->
<div class="modal fade" id="rescheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('riwayat.reschedule', $reservasi) }}" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Reschedule Jadwal Sesi</h5>
                        <small class="text-muted">{{ $namaStudio }} &bull; Durasi {{ $reservasi->durasi_jam }} Jam</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border small mb-3">
                        Jadwal saat ini: <strong>{{ \Carbon\Carbon::parse($reservasi->tanggal)->format('d M Y') }}</strong> pukul <strong>{{ substr($reservasi->jam_mulai, 0, 5) }} - {{ substr($reservasi->jam_selesai, 0, 5) }}</strong>.
                        Perubahan jadwal tersedia hingga H-1 dengan durasi tetap ({{ $reservasi->durasi_jam }} jam) sehingga nominal pembayaran tidak berubah.
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_baru" class="form-label fw-semibold small text-dark">Tanggal Baru</label>
                        <input type="date"
                               name="tanggal_baru"
                               id="tanggal_baru"
                               class="form-control"
                               min="{{ now()->addDay()->toDateString() }}"
                               value="{{ \Carbon\Carbon::parse($reservasi->tanggal)->gt(now()->addDay()) ? \Carbon\Carbon::parse($reservasi->tanggal)->toDateString() : now()->addDay()->toDateString() }}"
                               required>
                    </div>

                    <div class="mb-2">
                        <label for="jam_mulai_baru" class="form-label fw-semibold small text-dark">Jam Mulai Baru (Operasional 09:00 &ndash; 22:00)</label>
                        <select name="jam_mulai_baru" id="jam_mulai_baru" class="form-select" required>
                            @php
                                $maxStartHour = max(9, 22 - (int) $reservasi->durasi_jam);
                                $currentStartH = substr($reservasi->jam_mulai, 0, 5);
                            @endphp
                            @for($h = 9; $h <= $maxStartHour; $h++)
                                @php
                                    $startOpt = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
                                    $endOpt = str_pad($h + (int) $reservasi->durasi_jam, 2, '0', STR_PAD_LEFT) . ':00';
                                @endphp
                                <option value="{{ $startOpt }}" {{ $currentStartH === $startOpt ? 'selected' : '' }}>
                                    {{ $startOpt }} &ndash; {{ $endOpt }} ({{ $reservasi->durasi_jam }} Jam)
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand">Simpan Jadwal Baru</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
