@extends('layouts.admin')

@section('title', 'Dashboard Admin - Studio Musik Positif')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Ringkasan Operasional</h4>
        <p class="text-muted small mb-0">Pantau performa studio, pelanggan, pembayaran, dan ulasan.</p>
    </div>
    <span class="badge bg-white text-dark border px-3 py-2 fw-medium">
        <i class="bi bi-calendar3 me-1 text-secondary"></i> {{ now()->translatedFormat('l, d F Y') }}
    </span>
</div>

<!-- Ringkasan Statistik Terpadu (Selaras Prototipe Proposal 3.5.1) -->
<div class="admin-card overflow-hidden mb-4">
    <div class="row g-0">
        <!-- 1. Total Studio -->
        <div class="col-sm-6 col-xl-3 border-end border-bottom border-xl-bottom-0">
            <a href="{{ route('admin.studio.index') }}" class="d-block p-4 text-decoration-none h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                        Total Studio
                    </span>
                    <span class="small text-secondary">Kelola &rarr;</span>
                </div>
                <div class="fs-2 fw-bold text-dark lh-sm my-1">{{ $totalStudio }}</div>
                <div class="text-muted" style="font-size: 0.8rem;">Ruang latihan terdaftar</div>
            </a>
        </div>

        <!-- 2. Total Pelanggan -->
        <div class="col-sm-6 col-xl-3 border-xl-end border-bottom border-xl-bottom-0">
            <a href="{{ route('admin.users.index') }}" class="d-block p-4 text-decoration-none h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                        Total Pelanggan
                    </span>
                    <span class="small text-secondary">Lihat &rarr;</span>
                </div>
                <div class="fs-2 fw-bold text-dark lh-sm my-1">{{ $totalPelanggan }}</div>
                <div class="text-muted" style="font-size: 0.8rem;">Akun pelanggan aktif</div>
            </a>
        </div>

        <!-- 3. Perlu Verifikasi -->
        <div class="col-sm-6 col-xl-3 border-end {{ $perluVerifikasi > 0 ? 'bg-warning-subtle' : '' }}">
            <a href="{{ route('admin.pembayaran.index', ['status' => 'Menunggu verifikasi']) }}" class="d-block p-4 text-decoration-none h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                        Perlu Verifikasi
                    </span>
                    <span class="small fw-semibold {{ $perluVerifikasi > 0 ? 'text-warning-emphasis' : 'text-secondary' }}">
                        Periksa &rarr;
                    </span>
                </div>
                <div class="fs-2 fw-bold lh-sm my-1 {{ $perluVerifikasi > 0 ? 'text-warning-emphasis' : 'text-dark' }}">
                    {{ $perluVerifikasi }}
                </div>
                <div class="text-muted" style="font-size: 0.8rem;">
                    {{ $perluVerifikasi > 0 ? 'Menunggu cek bukti transfer' : 'Semua bukti sudah diperiksa' }}
                </div>
            </a>
        </div>

        <!-- 4. Total Pendapatan -->
        <div class="col-sm-6 col-xl-3" style="background-color: #e8fffbab;">
            <a href="{{ route('admin.reservasi.index') }}" class="d-block p-4 text-decoration-none h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                        Total Pendapatan
                    </span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle fw-normal">
                        Terverifikasi
                    </span>
                </div>
                <div class="fs-3 fw-bold lh-sm my-1" style="color: #000000;">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
                <div class="text-muted" style="font-size: 0.8rem;">Dari pembayaran disetujui</div>
            </a>
        </div>
    </div>
</div>

<!-- Tabel Reservasi Terbaru -->
<div class="admin-card overflow-hidden mb-4">
    <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="fw-bold mb-0 text-dark">
            Reservasi Terbaru <span class="text-muted fw-normal">({{ $totalReservasi }} Total)</span>
        </h6>
        <a href="{{ route('admin.reservasi.index') }}" class="btn btn-sm btn-outline-secondary rounded-2">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-admin mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Kode Booking</th>
                    <th>Pelanggan</th>
                    <th>Studio</th>
                    <th>Jadwal Sesi</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasiTerbaru as $res)
                    @php
                        $badge = match($res->status) {
                            'Menunggu pembayaran' => 'bg-warning text-dark',
                            'Menunggu verifikasi' => 'bg-info text-dark',
                            'Dikonfirmasi' => 'bg-primary',
                            'Selesai' => 'bg-success',
                            'Dibatalkan' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <tr>
                        <td class="ps-4 fw-bold text-dark font-monospace">{{ $res->kode_booking ?? $res->kode }}</td>
                        <td class="fw-semibold">{{ $res->user->name ?? '-' }}</td>
                        <td class="text-secondary">{{ $res->studio->nama ?? $res->studio->nama_studio ?? '-' }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($res->tanggal)->format('d M Y') }}</div>
                            <small class="text-muted">{{ substr($res->jam_mulai, 0, 5) }} - {{ substr($res->jam_selesai, 0, 5) }}</small>
                        </td>
                        <td class="fw-bold text-dark">Rp {{ number_format($res->total_bayar ?: $res->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge px-3 py-2 {{ $badge }}">{{ $res->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada data reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Ulasan & Rating Terbaru -->
<div class="admin-card overflow-hidden">
    <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="fw-bold mb-0 text-dark">
            Ulasan &amp; Rating Terbaru <span class="text-muted fw-normal">({{ $totalUlasan }})</span>
        </h6>
        <div class="d-flex align-items-center gap-2">
            @if($totalUlasan > 0)
                <span class="badge bg-white text-dark border px-3 py-2">
                    <i class="bi bi-star-fill text-warning me-1"></i> Rata-rata {{ number_format($rataRataRating, 1) }}/5
                </span>
            @endif
            <a href="{{ route('admin.ulasan.index') }}" class="btn btn-sm btn-outline-secondary rounded-2">Kelola Ulasan</a>
        </div>
    </div>
    <div class="p-4">
        <div class="row g-3">
            @forelse($ulasanTerbaru as $ulasan)
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border bg-light bg-opacity-50 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <div>
                                <div class="fw-bold text-dark">{{ $ulasan->user->name ?? 'Pelanggan' }}</div>
                                <small class="text-muted">{{ $ulasan->studio->nama ?? $ulasan->studio->nama_studio ?? '-' }} &bull; {{ $ulasan->created_at?->format('d M Y') }}</small>
                            </div>
                            <span class="badge bg-white text-dark border px-2 py-1">
                                <i class="bi bi-star-fill text-warning me-1"></i>{{ $ulasan->rating }}/5
                            </span>
                        </div>
                        <p class="small text-secondary mb-0 mt-2">{{ \Illuminate\Support\Str::limit($ulasan->komentar, 110) }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-3 text-muted small">
                    Belum ada ulasan pelanggan yang masuk.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection