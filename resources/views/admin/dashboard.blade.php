@extends('layouts.admin')

@section('title', 'Dashboard Admin - Studio Musik Positif')
@section('page_title', 'Dashboard Admin')

@push('styles')
<style>
    .admin-luxury-banner {
        background: linear-gradient(135deg, #1a1d24 0%, #12141a 60%, #0d0f13 100%);
        border: 1px solid rgba(255, 193, 7, 0.25);
        border-radius: 1.25rem;
        padding: 1.5rem 1.75rem;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.25);
        color: #f8f9fa;
    }
    .stat-card-luxury {
        background: linear-gradient(160deg, #1a1d24 0%, #12141a 60%, #0d0f13 100%);
        border: 1px solid rgba(255, 193, 7, 0.2);
        border-radius: 1.15rem;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        color: #ffffff;
    }
    .stat-card-luxury:hover {
        border-color: rgba(255, 193, 7, 0.55);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.3), 0 0 18px rgba(255, 193, 7, 0.08);
    }
    .stat-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .luxury-panel-dark {
        background: linear-gradient(165deg, #1a1d24 0%, #12141a 60%, #0d0f13 100%);
        border: 1px solid rgba(255, 193, 7, 0.22);
        border-radius: 1.25rem;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        color: #f8f9fa;
    }
    .luxury-panel-header {
        background: radial-gradient(circle at top right, rgba(255, 193, 7, 0.14) 0%, rgba(22, 24, 29, 0.95) 65%);
        border-bottom: 1px solid rgba(255, 193, 7, 0.18);
        padding: 1.15rem 1.5rem;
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
        background-color: rgba(0, 0, 0, 0.35);
        color: #ffc107;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 700;
        padding: 0.95rem 1rem;
        border-bottom: 1px solid rgba(255, 193, 7, 0.2);
    }
    .table-luxury-dark tbody td {
        padding: 1rem;
        vertical-align: middle;
        font-size: 0.9rem;
    }
    .ulasan-item-dark {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 193, 7, 0.16);
        border-radius: 1rem;
        padding: 1.1rem;
        transition: border-color 0.2s ease;
    }
    .ulasan-item-dark:hover {
        border-color: rgba(255, 193, 7, 0.4);
    }
    .btn-gold-outline-sm {
        border: 1px solid rgba(255, 193, 7, 0.45);
        color: #ffc107;
        background: rgba(255, 193, 7, 0.08);
        font-weight: 600;
        border-radius: 0.65rem;
        padding: 0.35rem 0.85rem;
        font-size: 0.82rem;
        transition: all 0.2s ease;
    }
    .btn-gold-outline-sm:hover {
        background: #ffc107;
        color: #12141a;
    }
</style>
@endpush

@section('content')
<!-- Header Banner -->
<div class="admin-luxury-banner d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <span class="badge rounded-pill px-3 py-1 mb-2 fw-semibold"
              style="background: rgba(255, 193, 7, 0.15); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.35);">
            <i class="bi bi-speedometer2 me-1"></i> PANEL KENDALI UTAMA
        </span>
        <h3 class="fw-bold mb-1 text-white">Ringkasan Operasional</h3>
        <p class="text-white-50 small mb-0">Pantau performa studio, pelanggan, verifikasi pembayaran, dan ulasan secara real-time.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge px-3 py-2 rounded-pill fw-semibold"
              style="background: rgba(255, 193, 7, 0.12); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.3);">
            <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
        </span>
    </div>
</div>

<!-- Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.studio.index') }}" class="text-decoration-none">
            <div class="card stat-card-luxury h-100">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase fw-semibold">Total Studio</div>
                        <h2 class="fw-bold text-white mt-2 mb-0">{{ $totalStudio }}</h2>
                    </div>
                    <div class="stat-icon-box" style="background: rgba(255, 193, 7, 0.14); border: 1px solid rgba(255, 193, 7, 0.3); color: #ffc107;">
                        <i class="bi bi-speaker fs-4"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
            <div class="card stat-card-luxury h-100">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase fw-semibold">Total Pelanggan</div>
                        <h2 class="fw-bold text-white mt-2 mb-0">{{ $totalPelanggan }}</h2>
                    </div>
                    <div class="stat-icon-box" style="background: rgba(25, 135, 84, 0.16); border: 1px solid rgba(25, 135, 84, 0.35); color: #34d399;">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.pembayaran.index', ['status' => 'Menunggu verifikasi']) }}" class="text-decoration-none">
            <div class="card stat-card-luxury h-100" style="{{ $perluVerifikasi > 0 ? 'border-color: rgba(255, 193, 7, 0.55);' : '' }}">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase fw-semibold">Perlu Verifikasi</div>
                        <h2 class="fw-bold mt-2 mb-0 text-warning">{{ $perluVerifikasi }}</h2>
                    </div>
                    <div class="stat-icon-box" style="background: rgba(255, 193, 7, 0.18); border: 1px solid rgba(255, 193, 7, 0.4); color: #ffc107;">
                        <i class="bi bi-credit-card fs-4"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.reservasi.index') }}" class="text-decoration-none">
            <div class="card stat-card-luxury h-100">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase fw-semibold">Total Pendapatan</div>
                        <h4 class="fw-bold mt-2 mb-0 text-warning">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
                    </div>
                    <div class="stat-icon-box" style="background: rgba(56, 189, 248, 0.14); border: 1px solid rgba(56, 189, 248, 0.32); color: #38bdf8;">
                        <i class="bi bi-wallet2 fs-4"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Tabel Reservasi Terbaru -->
<div class="luxury-panel-dark mb-4">
    <div class="luxury-panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="fw-bold mb-0 text-white">
            <i class="bi bi-clock-history text-warning me-2"></i>Reservasi Terbaru
            <span class="text-white-50 fw-normal ms-1">({{ $totalReservasi }} Total)</span>
        </h6>
        <a href="{{ route('admin.reservasi.index') }}" class="btn btn-gold-outline-sm">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-luxury-dark">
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
                        <td class="ps-4 fw-bold text-warning font-monospace">{{ $res->kode_booking ?? $res->kode }}</td>
                        <td class="fw-semibold text-white">{{ $res->user->name ?? '-' }}</td>
                        <td class="text-white-50">{{ $res->studio->nama ?? $res->studio->nama_studio ?? '-' }}</td>
                        <td>
                            <div class="fw-semibold text-white">{{ \Carbon\Carbon::parse($res->tanggal)->format('d M Y') }}</div>
                            <small class="text-warning">{{ substr($res->jam_mulai, 0, 5) }} - {{ substr($res->jam_selesai, 0, 5) }}</small>
                        </td>
                        <td class="fw-bold text-white">Rp {{ number_format($res->total_bayar ?: $res->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge rounded-pill px-3 py-2 {{ $badge }}">{{ $res->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-white-50">Belum ada data reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Ulasan & Rating Terbaru -->
<div class="luxury-panel-dark">
    <div class="luxury-panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-white">
                <i class="bi bi-star-fill text-warning me-2"></i>Ulasan & Rating Terbaru
                <span class="text-white-50 fw-normal ms-1">({{ $totalUlasan }})</span>
            </h6>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($totalUlasan > 0)
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
                    <i class="bi bi-star-fill me-1"></i> Rata-rata {{ number_format($rataRataRating, 1) }}/5
                </span>
            @endif
            <a href="{{ route('admin.ulasan.index') }}" class="btn btn-gold-outline-sm">Kelola Ulasan</a>
        </div>
    </div>
    <div class="p-4">
        <div class="row g-3">
            @forelse($ulasanTerbaru as $ulasan)
                <div class="col-md-6">
                    <div class="ulasan-item-dark h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="fw-bold text-white">{{ $ulasan->user->name ?? 'Pelanggan' }}</div>
                                <small class="text-white-50">{{ $ulasan->studio->nama ?? $ulasan->studio->nama_studio ?? '-' }} &bull; {{ $ulasan->created_at?->format('d M Y') }}</small>
                            </div>
                            <span class="badge rounded-pill px-3 py-1 fw-bold"
                                  style="background: rgba(255, 193, 7, 0.16); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.35);">
                                <i class="bi bi-star-fill me-1"></i>{{ $ulasan->rating }}/5
                            </span>
                        </div>
                        <p class="small text-white-50 mb-0 mt-2">{{ \Illuminate\Support\Str::limit($ulasan->komentar, 110) }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4 text-white-50 small">
                    Belum ada ulasan pelanggan yang masuk.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection