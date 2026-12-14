@extends('layouts.admin')

@section('title', 'Ulasan & Rating - Studio Musik Positif')
@section('page_title', 'Ulasan & Rating')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Ulasan &amp; Rating Studio</h4>
        <p class="text-muted small mb-0">Pantau masukan dan penilaian pelanggan terhadap setiap ruangan studio.</p>
    </div>
    <span class="badge bg-white text-dark border px-3 py-2 fw-medium">
        <i class="bi bi-star-fill text-warning me-1"></i> Rata-Rata: {{ $totalUlasan > 0 ? number_format($rataRataRating, 1) . ' / 5.0' : 'Belum Ada' }}
    </span>
</div>

<!-- Ringkasan Statistik Ulasan Terpadu -->
<div class="admin-card overflow-hidden mb-4">
    <div class="row g-0">
        <!-- 1. Total Ulasan -->
        <div class="col-6 col-xl-3 border-end border-bottom border-xl-bottom-0 p-4">
            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                Total Ulasan
            </div>
            <div class="fs-2 fw-bold text-dark lh-sm my-1">{{ $totalUlasan }}</div>
            <div class="text-muted" style="font-size: 0.8rem;">Masukan pelanggan masuk</div>
        </div>

        <!-- 2. Rating Keseluruhan -->
        <div class="col-6 col-xl-3 border-xl-end border-bottom border-xl-bottom-0 p-4">
            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                Rating Keseluruhan
            </div>
            <div class="fs-2 fw-bold lh-sm my-1" style="color: var(--app-accent);">
                {{ number_format($rataRataRating, 1) }} <span class="fs-6 fw-normal text-muted">/ 5.0</span>
            </div>
            <div class="text-muted" style="font-size: 0.8rem;">Skor rata-rata semua studio</div>
        </div>

        <!-- 3. Bintang 5 -->
        <div class="col-6 col-xl-3 border-end p-4">
            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                Bintang 5 (Sangat Puas)
            </div>
            <div class="fs-2 fw-bold text-success lh-sm my-1">{{ $bintangLima }}</div>
            <div class="text-muted" style="font-size: 0.8rem;">Penilaian sempurna</div>
        </div>

        <!-- 4. Rating <= 3 (Evaluasi) -->
        <div class="col-6 col-xl-3 p-4 {{ $ratingEvaluasi > 0 ? 'bg-danger-subtle' : '' }}">
            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                Rating &le; 3 (Evaluasi)
            </div>
            <div class="fs-2 fw-bold lh-sm my-1 {{ $ratingEvaluasi > 0 ? 'text-danger' : 'text-dark' }}">
                {{ $ratingEvaluasi }}
            </div>
            <div class="text-muted" style="font-size: 0.8rem;">
                {{ $ratingEvaluasi > 0 ? 'Perlu perhatian kualitas' : 'Tidak ada keluhan rendah' }}
            </div>
        </div>
    </div>
</div>

<!-- Tabel Daftar Ulasan -->
<div class="admin-card overflow-hidden">
    <div class="admin-card-header d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">Daftar Ulasan Pelanggan</h6>
        <span class="text-muted small">{{ $ulasans->total() }} ulasan tercatat</span>
    </div>
    <div class="table-responsive">
        <table class="table table-admin align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Pelanggan &amp; Booking</th>
                    <th>Studio</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Tanggal</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ulasans as $ulasan)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $ulasan->user->name ?? '-' }}</div>
                            <small class="text-muted font-monospace">{{ $ulasan->reservasi->kode_booking ?? $ulasan->reservasi->kode ?? '-' }}</small>
                        </td>
                        <td class="fw-medium text-dark">
                            {{ $ulasan->studio->nama ?? $ulasan->studio->nama_studio ?? '-' }}
                        </td>
                        <td>
                            <div class="text-warning small mb-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $ulasan->rating ? 'bi-star-fill' : 'bi-star text-muted opacity-25' }}"></i>
                                @endfor
                            </div>
                            <span class="badge bg-light text-dark border fw-semibold">{{ $ulasan->rating }}/5</span>
                        </td>
                        <td class="text-secondary" style="max-width: 320px;">
                            {{ $ulasan->komentar ?: 'Tidak ada komentar tertulis.' }}
                        </td>
                        <td>
                            <div class="fw-semibold text-dark small">{{ $ulasan->created_at?->format('d M Y') }}</div>
                            <small class="text-muted">{{ $ulasan->created_at?->format('H:i') }} WIB</small>
                        </td>
                        <td class="text-end pe-4">
                            <form action="{{ route('admin.ulasan.destroy', $ulasan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus ulasan dari {{ $ulasan->user->name ?? 'pelanggan ini' }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" title="Hapus Ulasan">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-chat-square-text fs-3 d-block mb-2 opacity-50"></i>
                            Belum ada ulasan pelanggan yang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($ulasans->hasPages())
        <div class="p-3 border-top bg-white">
            {{ $ulasans->links() }}
        </div>
    @endif
</div>
@endsection