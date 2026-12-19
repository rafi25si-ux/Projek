@extends('layouts.app')

@section('title', 'Jadwal Studio Harian - Studio Musik Positif')

@push('styles')
<style>
    .jadwal-matrix th, .jadwal-matrix td {
        vertical-align: middle;
        white-space: nowrap;
        text-align: center;
        padding: 0.65rem 0.45rem;
    }
    .jadwal-matrix th:first-child,
    .jadwal-matrix td:first-child {
        text-align: left;
        position: sticky;
        left: 0;
        background: #ffffff;
        z-index: 2;
        min-width: 220px;
        border-right: 1px solid var(--app-border);
        padding-left: 1rem;
        padding-right: 1rem;
    }
    .slot-cell-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-width: 62px;
        padding: 0.38rem 0.4rem;
        font-size: 0.74rem;
        font-weight: 600;
        border-radius: 7px;
        text-decoration: none;
        transition: transform 0.16s ease, box-shadow 0.18s ease, background-color 0.15s ease;
    }
    .slot-cell-available {
        background-color: #eaf3f4;
        color: #1f4f55;
        border: 1px solid rgba(42, 97, 104, 0.28);
    }
    .slot-cell-available:hover {
        background: linear-gradient(135deg, #2d6a72 0%, #23535a 100%);
        color: #ffffff;
        border-color: var(--app-accent);
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(42, 97, 104, 0.24);
    }
    .slot-cell-booked {
        background-color: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        cursor: not-allowed;
    }
    .slot-cell-past {
        background-color: #f1f5f9;
        color: #94a3b8;
        border: 1px solid #e2e8f0;
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1 text-dark">Jadwal Harian Semua Studio</h3>
        <p class="text-muted small mb-0">
            Pantau ketersediaan seluruh ruangan pada tanggal pilihan Anda. Klik slot <strong>Kosong</strong> untuk langsung melakukan reservasi.
        </p>
    </div>

    <form action="{{ route('jadwal.index') }}" method="GET" class="d-flex align-items-center flex-wrap gap-2">
        <a href="{{ route('jadwal.index', ['tanggal' => now()->toDateString()]) }}"
           class="btn btn-sm {{ $tanggal === now()->toDateString() ? 'btn-brand' : 'btn-outline-brand' }}">
            Hari Ini
        </a>
        <a href="{{ route('jadwal.index', ['tanggal' => now()->addDay()->toDateString()]) }}"
           class="btn btn-sm {{ $tanggal === now()->addDay()->toDateString() ? 'btn-brand' : 'btn-outline-brand' }}">
            Besok
        </a>
        <a href="{{ route('jadwal.index', ['tanggal' => now()->addDays(2)->toDateString()]) }}"
           class="btn btn-sm {{ $tanggal === now()->addDays(2)->toDateString() ? 'btn-brand' : 'btn-outline-brand' }}">
            Lusa
        </a>
        <div class="input-group input-group-sm" style="width: auto;">
            <input type="date"
                   name="tanggal"
                   class="form-control"
                   value="{{ $tanggal }}"
                   min="{{ now()->toDateString() }}"
                   onchange="this.form.submit()">
            <button type="submit" class="btn btn-brand">Lihat</button>
        </div>
    </form>
</div>

<div class="surface-card overflow-hidden">
    <div class="px-4 py-3 bg-light border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="fw-bold text-dark">
            <i class="bi bi-calendar3 me-2" style="color: var(--app-accent);"></i>
            {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
        </div>
        <div class="d-flex align-items-center flex-wrap gap-3 small text-muted">
            <span><span class="d-inline-block rounded-1 me-1 align-middle" style="width: 12px; height: 12px; background: #eaf3f4; border: 1px solid #2a6168;"></span> Kosong (Klik untuk Pesan)</span>
            <span><span class="d-inline-block rounded-1 me-1 align-middle" style="width: 12px; height: 12px; background: #fef2f2; border: 1px solid #fecaca;"></span> Terisi</span>
            <span><span class="d-inline-block rounded-1 me-1 align-middle" style="width: 12px; height: 12px; background: #f1f5f9; border: 1px solid #cbd5e1;"></span> Lewat</span>
        </div>
    </div>

    @if($studios->isEmpty())
        <div class="p-5 text-center text-muted">
            <i class="bi bi-speaker fs-1 d-block mb-2 opacity-50"></i>
            Belum ada studio aktif yang tersedia saat ini.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover table-clean jadwal-matrix mb-0">
                <thead>
                    <tr>
                        <th>Studio Musik</th>
                        @foreach($hours as $h)
                            <th>{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}:00</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($studios as $studio)
                        @php $namaStudio = $studio->nama ?? $studio->nama_studio; @endphp
                        <tr>
                            <td>
                                <a href="{{ route('studio.detail', ['studio' => $studio->id, 'tanggal' => $tanggal]) }}" class="fw-bold text-dark text-decoration-none d-block">
                                    {{ $namaStudio }}
                                </a>
                                <small class="text-muted">
                                    {{ $studio->kapasitas }} org &bull; Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}/jam
                                </small>
                            </td>
                            @foreach($hours as $h)
                                @php
                                    $hourStr = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
                                    $state = $matrix[$studio->id][$hourStr] ?? 'available';
                                @endphp
                                <td>
                                    @if($state === 'available')
                                        <a href="{{ route('booking.create', ['studio' => $studio->id, 'tanggal' => $tanggal, 'jam_mulai' => $hourStr]) }}"
                                           class="slot-cell-btn slot-cell-available"
                                           title="Pesan {{ $namaStudio }} pukul {{ $hourStr }}">
                                            Kosong
                                        </a>
                                    @elseif($state === 'booked')
                                        <span class="slot-cell-btn slot-cell-booked" title="Sudah dipesan pelanggan lain">
                                            <i class="bi bi-lock-fill me-1" style="font-size: 0.68rem;"></i>Terisi
                                        </span>
                                    @else
                                        <span class="slot-cell-btn slot-cell-past" title="Jam sudah terlewat">
                                            Lewat
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
