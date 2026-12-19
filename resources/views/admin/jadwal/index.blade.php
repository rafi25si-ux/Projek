@extends('layouts.admin')

@section('title', 'Papan Jadwal Harian - Admin')
@section('page_title', 'Papan Jadwal Studio')

@push('styles')
<style>
    .admin-jadwal-matrix th, .admin-jadwal-matrix td {
        vertical-align: middle;
        white-space: nowrap;
        text-align: center;
        padding: 0.65rem 0.4rem;
    }
    .admin-jadwal-matrix th:first-child,
    .admin-jadwal-matrix td:first-child {
        text-align: left;
        position: sticky;
        left: 0;
        background: #ffffff;
        z-index: 2;
        min-width: 215px;
        border-right: 1px solid var(--app-border);
        padding-left: 1rem;
        padding-right: 1rem;
    }
    .slot-admin-pill {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 82px;
        padding: 0.35rem 0.45rem;
        border-radius: 7px;
        font-size: 0.72rem;
        line-height: 1.25;
        text-decoration: none;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .slot-admin-booked:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12);
    }
</style>
@endpush

@section('content')
@include('admin.partials.operasional-tabs')

<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Papan Jadwal Harian Studio</h4>
        <p class="text-muted small mb-0">Pantau slot terisi dan kosong di seluruh ruangan studio dalam satu tampilan tanggal.</p>
    </div>

    <form action="{{ route('admin.jadwal.index') }}" method="GET" class="d-flex align-items-center flex-wrap gap-2">
        <a href="{{ route('admin.jadwal.index', ['tanggal' => now()->toDateString()]) }}"
           class="btn btn-sm {{ $tanggal === now()->toDateString() ? 'btn-admin-primary' : 'btn-outline-secondary' }}">
            Hari Ini
        </a>
        <a href="{{ route('admin.jadwal.index', ['tanggal' => now()->addDay()->toDateString()]) }}"
           class="btn btn-sm {{ $tanggal === now()->addDay()->toDateString() ? 'btn-admin-primary' : 'btn-outline-secondary' }}">
            Besok
        </a>
        <div class="input-group input-group-sm" style="width: auto;">
            <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}" onchange="this.form.submit()">
            <button type="submit" class="btn btn-admin-primary">Lihat</button>
        </div>
    </form>
</div>

<div class="admin-card overflow-hidden">
    <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-calendar3 me-2" style="color: var(--app-accent);"></i>
            {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
        </h6>
        <span class="badge bg-white text-dark border px-3 py-2">
            Total Terpakai: <strong>{{ $totalSlotTerisi }} Jam-Slot</strong>
        </span>
    </div>

    @if($studios->isEmpty())
        <div class="p-5 text-center text-muted">Belum ada ruangan studio terdaftar.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover table-admin admin-jadwal-matrix mb-0">
                <thead>
                    <tr>
                        <th>Ruang Studio</th>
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
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <span class="fw-bold text-dark">{{ $namaStudio }}</span>
                                    @if(($studio->status ?? 'aktif') !== 'aktif')
                                        <span class="badge bg-secondary" style="font-size: 0.65rem;">Nonaktif</span>
                                    @endif
                                </div>
                                <small class="text-muted">Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}/jam</small>
                            </td>
                            @foreach($hours as $h)
                                @php
                                    $hourStr = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
                                    $res = $matrix[$studio->id][$hourStr] ?? null;
                                @endphp
                                <td>
                                    @if($res)
                                        @php
                                            $kode = $res->kode_booking ?? $res->kode;
                                            $pillStyle = match($res->status) {
                                                'Menunggu pembayaran' => 'background:#fef3c7; color:#92400e; border:1px solid #fcd34d;',
                                                'Menunggu verifikasi' => 'background:#e0f2fe; color:#075985; border:1px solid #7dd3fc;',
                                                'Dikonfirmasi' => 'background:#e6f1f2; color:#1e4d53; border:1px solid #2a6168;',
                                                'Selesai' => 'background:#dcfce7; color:#166534; border:1px solid #86efac;',
                                                default => 'background:#f1f5f9; color:#334155; border:1px solid #cbd5e1;',
                                            };
                                        @endphp
                                        <a href="{{ route('admin.reservasi.index', ['search' => $kode]) }}"
                                           class="slot-admin-pill slot-admin-booked"
                                           style="{{ $pillStyle }}"
                                           title="{{ $kode }} - {{ $res->user->name ?? '-' }} ({{ $res->status }})">
                                            <span class="fw-bold text-truncate" style="max-width: 78px;">{{ $res->user->name ?? 'Pelanggan' }}</span>
                                            <span style="font-size: 0.64rem; opacity: 0.85;">{{ $res->status === 'Menunggu pembayaran' ? 'Menunggu Bayar' : ($res->status === 'Menunggu verifikasi' ? 'Verifikasi' : $res->status) }}</span>
                                        </a>
                                    @else
                                        <span class="slot-admin-pill text-muted" style="background:#f8fafc; border:1px dashed #cbd5e1;">
                                            Kosong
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
