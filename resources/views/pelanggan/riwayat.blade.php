@extends('layouts.app')

@section('title', 'Riwayat Reservasi - Studio Musik Positif')

@push('styles')
<style>
    .luxury-header-banner {
        background: linear-gradient(135deg, #1a1d24 0%, #12141a 60%, #0d0f13 100%);
        border: 1px solid rgba(255, 193, 7, 0.25);
        border-radius: 1.25rem;
        padding: 1.5rem 1.75rem;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.22);
        color: #f8f9fa;
    }
    .luxury-table-card {
        background: linear-gradient(165deg, #1a1d24 0%, #12141a 60%, #0d0f13 100%);
        border: 1px solid rgba(255, 193, 7, 0.22);
        border-radius: 1.25rem;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        color: #f8f9fa;
    }
    .table-luxury-dark {
        --bs-table-bg: transparent;
        --bs-table-color: #e2e8f0;
        --bs-table-border-color: rgba(255, 255, 255, 0.08);
        --bs-table-hover-bg: rgba(255, 193, 7, 0.05);
        --bs-table-hover-color: #ffffff;
        margin-bottom: 0;
    }
    .table-luxury-dark thead th {
        background-color: rgba(0, 0, 0, 0.38);
        color: #ffc107;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 700;
        padding: 1rem;
        border-bottom: 1px solid rgba(255, 193, 7, 0.22);
    }
    .table-luxury-dark tbody td {
        padding: 1.05rem 1rem;
        vertical-align: middle;
        font-size: 0.92rem;
    }
    .btn-gold-luxury {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        border: none;
        color: #12141a;
        font-weight: 700;
        border-radius: 0.7rem;
        box-shadow: 0 6px 18px rgba(255, 193, 7, 0.25);
        transition: filter 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-gold-luxury:hover {
        filter: brightness(1.06);
        box-shadow: 0 8px 24px rgba(255, 193, 7, 0.4);
        color: #090a0d;
    }
    .btn-dark-gold-outline {
        border: 1px solid rgba(255, 193, 7, 0.4);
        color: #ffc107;
        background: rgba(255, 193, 7, 0.08);
        border-radius: 0.65rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-dark-gold-outline:hover {
        background: #ffc107;
        color: #12141a;
    }
</style>
@endpush

@section('content')
@php
    $adaProsesAktif = $reservasis->contains(fn ($r) => in_array($r->status, ['Menunggu pembayaran', 'Menunggu verifikasi']));
@endphp

<div class="luxury-header-banner d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <span class="badge rounded-pill px-3 py-1 mb-2 fw-semibold"
              style="background: rgba(255, 193, 7, 0.15); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.35);">
            <i class="bi bi-calendar-check me-1"></i> RESERVASI PELANGGAN
        </span>
        <h3 class="fw-bold mb-1 text-white">Riwayat Reservasi Saya</h3>
        <p class="text-white-50 small mb-0">Pantau status pesanan, unggah bukti pembayaran, dan cetak invoice secara langsung.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        @if($adaProsesAktif)
            <span class="badge rounded-pill px-3 py-2 text-info border border-info border-opacity-25 bg-info bg-opacity-10">
                <span class="spinner-grow spinner-grow-sm me-1" role="status"></span> Auto-cek status aktif
            </span>
        @endif
        <a href="{{ route('katalog') }}" class="btn btn-gold-luxury px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i> Booking Baru
        </a>
    </div>
</div>

<div class="luxury-table-card">
    <div class="table-responsive">
        <table class="table table-hover table-luxury-dark">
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
                        <td class="ps-4 fw-bold text-warning font-monospace">{{ $kodeBooking }}</td>
                        <td class="fw-semibold text-white">{{ $res->studio->nama ?? $res->studio->nama_studio ?? '-' }}</td>
                        <td>
                            <div class="fw-semibold text-white">{{ \Carbon\Carbon::parse($res->tanggal)->format('d M Y') }}</div>
                            <small class="text-warning">{{ substr($res->jam_mulai, 0, 5) }} - {{ substr($res->jam_selesai, 0, 5) }} <span class="text-white-50">({{ $res->durasi_jam }} jam)</span></small>
                        </td>
                        <td class="fw-bold text-white">Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
                        <td><span class="badge rounded-pill px-3 py-2 {{ $badgeClass }}">{{ $res->status }}</span></td>
                        <td class="text-end pe-4 text-nowrap">
                            @if(in_array($res->status, ['Dikonfirmasi', 'Selesai']))
                                @if($res->ulasan)
                                    <span class="badge rounded-pill px-3 py-2 me-1"
                                          style="background: rgba(255, 193, 7, 0.15); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.35);"
                                          title="Sudah diberi ulasan">
                                        <i class="bi bi-star-fill me-1"></i>{{ $res->ulasan->rating }}/5
                                    </span>
                                @else
                                    <a href="{{ route('riwayat.detail', $res) }}#formUlasan" class="btn btn-sm btn-gold-luxury me-1">
                                        <i class="bi bi-star-fill me-1"></i> Beri Ulasan
                                    </a>
                                @endif
                            @endif

                            <a href="{{ route('riwayat.detail', $res) }}" class="btn btn-sm btn-dark-gold-outline px-3">
                                Detail
                            </a>

                            @if(in_array($res->status, ['Dikonfirmasi', 'Selesai']))
                                <a href="{{ route('riwayat.invoice', $res) }}" class="btn btn-sm btn-outline-light rounded-3 ms-1" target="_blank">
                                    <i class="bi bi-printer me-1"></i> Invoice
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-white-50">
                            <i class="bi bi-calendar-x fs-1 d-block mb-2 text-warning"></i>
                            Anda belum memiliki riwayat reservasi studio.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $reservasis->links() }}
</div>

@if($adaProsesAktif)
<script>
    setTimeout(function () {
        window.location.reload();
    }, 6000);
</script>
@endif
@endsection