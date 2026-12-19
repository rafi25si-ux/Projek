@extends('layouts.admin')

@section('title', 'Kelola Reservasi - Admin')
@section('page_title', 'Data Reservasi')

@push('styles')
<style>
    .status-select-pill {
        font-size: 0.82rem;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.35rem 2rem 0.35rem 0.85rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .status-waiting-pay {
        background-color: rgba(197, 157, 95, 0.16);
        color: #856404;
        border: 1px solid rgba(197, 157, 95, 0.45);
    }
    .status-waiting-verify {
        background-color: rgba(13, 202, 240, 0.16);
        color: #055160;
        border: 1px solid rgba(13, 202, 240, 0.45);
    }
    .status-confirmed {
        background-color: rgba(13, 110, 253, 0.14);
        color: #084298;
        border: 1px solid rgba(13, 110, 253, 0.35);
    }
    .status-done {
        background-color: rgba(25, 135, 84, 0.15);
        color: #0f5132;
        border: 1px solid rgba(25, 135, 84, 0.35);
    }
    .status-cancelled {
        background-color: rgba(220, 53, 69, 0.14);
        color: #842029;
        border: 1px solid rgba(220, 53, 69, 0.35);
    }
</style>
@endpush

@section('content')
@include('admin.partials.operasional-tabs')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Seluruh Reservasi</h4>
        <p class="text-muted small mb-0">Cari jadwal pelanggan dan perbarui status sesi dengan satu klik.</p>
    </div>
    <span class="badge bg-white text-dark border px-3 py-2">
        <i class="bi bi-calendar-check me-1 text-secondary"></i> Total: {{ $reservasis->total() }} Reservasi
    </span>
</div>

<!-- Filter Ringkas -->
<div class="admin-card p-3 p-md-4 mb-4">
    <form action="{{ route('admin.reservasi.index') }}" method="GET" class="row g-2 g-md-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-semibold small text-muted mb-1">Cari Kode / Pelanggan</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0"
                       placeholder="Contoh: SMP-2026 atau Rafi..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold small text-muted mb-1">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach(['Menunggu pembayaran', 'Menunggu verifikasi', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold small text-muted mb-1">Tanggal Main</label>
            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-admin-primary w-100">Filter</button>
            @if(request()->hasAny(['search', 'status', 'tanggal']) && (request('search') || request('status') || request('tanggal')))
                <a href="{{ route('admin.reservasi.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Tabel Reservasi Sederhana & Modern -->
<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-admin mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Kode & Pelanggan</th>
                    <th>Studio & Jadwal</th>
                    <th>Total Bayar</th>
                    <th>Status Sesi</th>
                    <th class="text-end pe-4">Hapus</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasis as $res)
                    @php
                        $selectClass = match($res->status) {
                            'Menunggu pembayaran' => 'status-waiting-pay',
                            'Menunggu verifikasi' => 'status-waiting-verify',
                            'Dikonfirmasi' => 'status-confirmed',
                            'Selesai' => 'status-done',
                            'Dibatalkan' => 'status-cancelled',
                            default => ''
                        };
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $res->kode_booking ?? $res->kode }}</div>
                            <div class="small text-muted">
                                <i class="bi bi-person me-1"></i>{{ $res->user->name ?? '-' }}
                                @if(!empty($res->user->no_hp))
                                    <span class="mx-1">•</span>{{ $res->user->no_hp }}
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $res->studio->nama ?? '-' }}</div>
                            <div class="small text-muted">
                                <i class="bi bi-calendar3 me-1 text-secondary"></i>{{ \Carbon\Carbon::parse($res->tanggal)->format('d M Y') }}
                                <span class="mx-1">•</span>
                                {{ substr($res->jam_mulai, 0, 5) }}–{{ substr($res->jam_selesai, 0, 5) }} ({{ $res->durasi_jam }} jam)
                            </div>
                            @if($res->layanans && $res->layanans->isNotEmpty())
                                <div class="small text-secondary mt-1">
                                    <i class="bi bi-sliders me-1"></i>Add-On: {{ $res->layanans->pluck('nama_layanan')->implode(', ') }}
                                </div>
                            @endif
                            @if(($res->reschedule_count ?? 0) > 0)
                                <span class="badge bg-info-subtle text-info border border-info-subtle mt-1" style="font-size: 0.68rem;">
                                    Reschedule {{ $res->reschedule_count }}x
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-bold text-dark">
                                Rp {{ number_format($res->total_bayar ?: $res->total_harga, 0, ',', '.') }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('admin.reservasi.status', $res) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <select name="status"
                                        onchange="this.form.submit()"
                                        class="form-select form-select-sm status-select-pill {{ $selectClass }}"
                                        style="width: auto; min-width: 190px;"
                                        title="Pilih untuk langsung mengubah status">
                                    @foreach(['Menunggu pembayaran', 'Menunggu verifikasi', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $st)
                                        <option value="{{ $st }}" class="bg-white text-dark" {{ $res->status === $st ? 'selected' : '' }}>
                                            {{ $st }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                            @if(in_array($res->status, ['Dikonfirmasi', 'Selesai']))
                                <div class="mt-1">
                                    @if($res->ulasan)
                                        <a href="{{ route('admin.ulasan.index', ['search' => $res->kode_booking ?? $res->kode]) }}"
                                           class="badge bg-light text-dark border text-decoration-none px-2 py-1">
                                            <i class="bi bi-star-fill text-warning me-1"></i>{{ $res->ulasan->rating }}/5 Diulas
                                        </a>
                                    @else
                                        <span class="small text-muted">Belum diulas</span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <form action="{{ route('admin.reservasi.destroy', $res) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus permanen reservasi {{ $res->kode_booking ?? $res->kode }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Reservasi">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                            Tidak ada data reservasi yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($reservasis->hasPages())
    <div class="mt-4 d-flex justify-content-center">{{ $reservasis->links() }}</div>
@endif
@endsection