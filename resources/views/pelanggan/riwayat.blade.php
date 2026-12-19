@extends('layouts.app')

@section('title', 'Riwayat Reservasi - Studio Musik Positif')

@section('content')
@php
    $adaProsesAktif = $reservasis->contains(fn ($r) => in_array($r->status, ['Menunggu pembayaran', 'Menunggu verifikasi']));
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
    <div>
        <h3 class="fw-bold mb-1 text-dark">Riwayat Reservasi Saya</h3>
        <p class="text-muted small mb-0">Pantau status pesanan, unggah bukti pembayaran, reschedule H-1, atau cetak invoice.</p>
    </div>
    <div class="d-flex align-items-center flex-wrap gap-2">
        @if($adaProsesAktif)
            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-2">
                <span class="spinner-grow spinner-grow-sm me-1" role="status"></span> Pembaruan status aktif
            </span>
        @endif
        <a href="{{ route('katalog') }}" class="btn btn-brand px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i> Booking Baru
        </a>
    </div>
</div>

<!-- Filter Status Cepat -->
<div class="mb-4">
    <div class="glass-pill-navbar">
        <a href="{{ route('riwayat') }}"
           class="btn btn-sm rounded-pill px-3 border-0 {{ !request()->filled('status') ? 'btn-brand' : 'text-dark' }}">
            Semua Status
        </a>
        @foreach(['Menunggu pembayaran', 'Menunggu verifikasi', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $st)
            <a href="{{ route('riwayat', ['status' => $st]) }}"
               class="btn btn-sm rounded-pill px-3 border-0 {{ request('status') === $st ? 'btn-brand' : 'text-dark' }}">
                {{ $st }}
            </a>
        @endforeach
    </div>
</div>

<div class="surface-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover table-clean mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Kode Booking</th>
                    <th>Studio</th>
                    <th>Jadwal Sesi</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasis as $res)
                    @php
                        $kodeBooking = $res->kode_booking ?? $res->kode;
                        $totalBayar = $res->total_bayar ?: $res->total_harga;
                        $badgeClass = match($res->status) {
                            'Menunggu pembayaran' => 'bg-warning text-dark',
                            'Menunggu verifikasi' => 'bg-info text-dark',
                            'Dikonfirmasi' => 'bg-primary',
                            'Selesai' => 'bg-success',
                            'Dibatalkan' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <tr>
                        <td class="ps-4 fw-bold text-dark font-monospace">{{ $kodeBooking }}</td>
                        <td class="fw-semibold">
                            {{ $res->studio->nama ?? $res->studio->nama_studio ?? '-' }}
                            @if(($res->biaya_tambahan ?? 0) > 0)
                                <div><small class="text-muted fw-normal">+ Sewa Alat / Add-On</small></div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($res->tanggal)->format('d M Y') }}</div>
                            <small class="text-muted">{{ substr($res->jam_mulai, 0, 5) }} - {{ substr($res->jam_selesai, 0, 5) }} ({{ $res->durasi_jam }} jam)</small>
                            @if(($res->reschedule_count ?? 0) > 0)
                                <span class="badge bg-light text-dark border ms-1" style="font-size: 0.68rem;">Reschedule</span>
                            @endif
                        </td>
                        <td class="fw-bold text-dark">Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $badgeClass }} px-3 py-2">{{ $res->status }}</span></td>
                        <td class="text-end pe-4 text-nowrap">
                            @if($res->status === 'Menunggu pembayaran')
                                <a href="{{ route('riwayat.detail', $res) }}" class="btn btn-sm btn-brand me-1">
                                    <i class="bi bi-credit-card me-1"></i> Bayar Sekarang
                                </a>
                            @elseif($res->status === 'Selesai')
                                @if($res->ulasan)
                                    <span class="badge bg-light text-dark border px-2 py-2 me-1" title="Sudah diberi ulasan">
                                        <i class="bi bi-star-fill text-warning me-1"></i>{{ $res->ulasan->rating }}/5
                                    </span>
                                @else
                                    <a href="{{ route('riwayat.detail', $res) }}#formUlasan" class="btn btn-sm btn-brand me-1">
                                        <i class="bi bi-star-fill me-1"></i> Beri Ulasan
                                    </a>
                                @endif
                            @endif

                            <a href="{{ route('riwayat.detail', $res) }}" class="btn btn-sm btn-outline-brand px-3">
                                Detail
                            </a>

                            @if(in_array($res->status, ['Dikonfirmasi', 'Selesai']))
                                <a href="{{ route('riwayat.invoice', $res) }}" class="btn btn-sm btn-outline-secondary ms-1" target="_blank">
                                    <i class="bi bi-printer me-1"></i> Invoice
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x fs-1 d-block mb-2 opacity-50"></i>
                            Anda belum memiliki riwayat reservasi studio.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($reservasis->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $reservasis->links() }}
    </div>
@endif

@if($adaProsesAktif)
    @push('scripts')
    <script>
        setInterval(() => {
            window.location.reload();
        }, 12000);
    </script>
    @endpush
@endif
@endsection
