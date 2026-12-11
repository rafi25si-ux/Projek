@extends('layouts.admin')

@section('title', 'Ulasan & Rating Pelanggan - Admin')
@section('page_title', 'Ulasan & Rating')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Ulasan &amp; Rating Studio</h4>
        <p class="text-muted small mb-0">Pantau masukan dan penilaian pelanggan terhadap setiap ruangan studio.</p>
    </div>
    <span class="badge bg-white text-dark border px-3 py-2">
        <i class="bi bi-star-fill text-warning me-1"></i> Rata-Rata: {{ $rataRataRating > 0 ? number_format($rataRataRating, 1) . ' / 5.0' : 'Belum Ada' }}
    </span>
</div>

<!-- Ringkasan Rating -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="admin-card p-4 h-100 border-start border-4 border-dark">
            <div class="text-muted small text-uppercase fw-semibold">Total Ulasan</div>
            <h2 class="fw-bold text-dark mt-2 mb-0">{{ $totalUlasan }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card p-4 h-100 border-start border-4 border-warning">
            <div class="text-muted small text-uppercase fw-semibold">Rating Keseluruhan</div>
            <h2 class="fw-bold text-warning mt-2 mb-0">
                {{ $rataRataRating > 0 ? number_format($rataRataRating, 1) : '0.0' }}
                <small class="fs-6 text-muted fw-normal">/ 5.0</small>
            </h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card p-4 h-100 border-start border-4 border-success">
            <div class="text-muted small text-uppercase fw-semibold">Bintang 5 (Sangat Puas)</div>
            <h2 class="fw-bold text-success mt-2 mb-0">{{ $jumlahBintang5 }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card p-4 h-100 border-start border-4 border-danger">
            <div class="text-muted small text-uppercase fw-semibold">Rating &le; 3 (Evaluasi)</div>
            <h2 class="fw-bold text-danger mt-2 mb-0">{{ $jumlahPerluPerhatian }}</h2>
        </div>
    </div>
</div>

<!-- Tabel Ulasan -->
<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-admin mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Pelanggan & Booking</th>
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
                            <small class="text-muted">{{ $ulasan->reservasi->kode_booking ?? $ulasan->reservasi->kode ?? '-' }}</small>
                        </td>
                        <td class="fw-semibold">{{ $ulasan->studio->nama ?? '-' }}</td>
                        <td class="text-nowrap">
                            <div class="text-warning small">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $ulasan->rating ? 'bi-star-fill' : 'bi-star text-muted opacity-50' }}"></i>
                                @endfor
                            </div>
                            <span class="badge bg-light text-dark border mt-1">{{ $ulasan->rating }}/5</span>
                        </td>
                        <td style="max-width: 340px;">
                            <div class="text-dark small">{{ $ulasan->komentar }}</div>
                        </td>
                        <td class="small text-muted text-nowrap">
                            {{ $ulasan->created_at?->format('d M Y') }}<br>
                            <span>{{ $ulasan->created_at?->format('H:i') }} WIB</span>
                        </td>
                        <td class="text-end pe-4">
                            <form action="{{ route('admin.ulasan.destroy', $ulasan) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus ulasan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Ulasan">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-chat-square-text fs-2 d-block mb-2 text-warning"></i>
                            Belum ada ulasan pelanggan yang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($ulasans->hasPages())
    <div class="mt-4 d-flex justify-content-center">{{ $ulasans->links() }}</div>
@endif
@endsection
