@extends('layouts.admin')

@section('title', 'Laporan Keuangan - Admin')
@section('page_title', 'Laporan Pendapatan Studio')

@push('styles')
<style>
    @media print {
        .sidebar, .admin-topbar, .no-print {
            display: none !important;
        }
        .admin-main-wrapper {
            background: #ffffff !important;
        }
        .admin-card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
        }
    }
</style>
@endpush

@section('content')
@include('admin.partials.operasional-tabs')

@php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
@endphp

<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Laporan Pendapatan &amp; Rekap Sesi</h4>
        <p class="text-muted small mb-0">Periode: <strong>{{ $periodeLabel }}</strong> (berdasarkan reservasi terverifikasi &amp; selesai).</p>
    </div>
    <div class="d-flex gap-2 no-print">
        <button type="button" onclick="window.print()" class="btn btn-admin-primary btn-sm px-3 py-2">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </button>
    </div>
</div>

<!-- Filter Periode -->
<div class="admin-card p-3 p-md-4 mb-4 no-print">
    <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label fw-semibold small text-muted mb-1">Bulan</label>
            <select name="bulan" class="form-select">
                <option value="semua" {{ $bulan === 'semua' ? 'selected' : '' }}>Semua Bulan</option>
                @foreach($namaBulan as $num => $label)
                    <option value="{{ $num }}" {{ (string) $bulan === (string) $num ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold small text-muted mb-1">Tahun</label>
            <select name="tahun" class="form-select">
                @foreach($tahunTersedia as $th)
                    <option value="{{ $th }}" {{ (int) $tahun === (int) $th ? 'selected' : '' }}>{{ $th }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold small text-muted mb-1">Filter Ruangan Studio</label>
            <select name="studio_id" class="form-select">
                <option value="">Semua Studio</option>
                @foreach($studios as $st)
                    <option value="{{ $st->id }}" {{ (string) request('studio_id') === (string) $st->id ? 'selected' : '' }}>{{ $st->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-admin-primary w-100">Tampilkan</button>
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<!-- Ringkasan Statistik Pendapatan -->
<div class="admin-card overflow-hidden mb-4">
    <div class="row g-0">
        <div class="col-6 col-xl-3 border-end border-bottom border-xl-bottom-0 p-4">
            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">Total Pendapatan</div>
            <div class="fs-3 fw-bold lh-sm my-1" style="color: var(--app-accent);">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.8rem;">{{ $totalTransaksi }} transaksi terverifikasi</div>
        </div>
        <div class="col-6 col-xl-3 border-xl-end border-bottom border-xl-bottom-0 p-4">
            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">Sewa Ruang Studio</div>
            <div class="fs-3 fw-bold text-dark lh-sm my-1">Rp {{ number_format($totalSewaStudio, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.8rem;">{{ $totalJamTerjual }} total jam terjual</div>
        </div>
        <div class="col-6 col-xl-3 border-end p-4">
            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">Sewa Alat / Add-On</div>
            <div class="fs-3 fw-bold text-dark lh-sm my-1">Rp {{ number_format($totalBiayaTambahan, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.8rem;">Kontribusi layanan tambahan</div>
        </div>
        <div class="col-6 col-xl-3 p-4">
            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.04em;">Diskon &amp; Rata-Rata</div>
            <div class="fs-3 fw-bold text-dark lh-sm my-1">Rp {{ number_format($rataTransaksi, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.8rem;">Total potongan promo: Rp {{ number_format($totalDiskon, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<!-- Rekap Per Studio -->
<div class="admin-card overflow-hidden mb-4">
    <div class="admin-card-header">
        <h6 class="fw-bold mb-0 text-dark">Rekap Pendapatan per Studio</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-admin mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama Studio</th>
                    <th class="text-center">Jumlah Sesi</th>
                    <th class="text-center">Total Jam</th>
                    <th class="text-end">Add-On Alat</th>
                    <th class="text-end">Diskon</th>
                    <th class="text-end pe-4">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapPerStudio as $rk)
                    <tr>
                        <td class="ps-4 fw-bold text-dark">{{ $rk->nama_studio }}</td>
                        <td class="text-center">{{ $rk->jumlah_sesi }} sesi</td>
                        <td class="text-center">{{ $rk->total_jam }} jam</td>
                        <td class="text-end text-secondary">Rp {{ number_format($rk->pendapatan_addon, 0, ',', '.') }}</td>
                        <td class="text-end text-danger">- Rp {{ number_format($rk->total_diskon, 0, ',', '.') }}</td>
                        <td class="text-end pe-4 fw-bold" style="color: var(--app-accent);">Rp {{ number_format($rk->total_pendapatan, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada pendapatan tercatat pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Rincian Transaksi -->
<div class="admin-card overflow-hidden">
    <div class="admin-card-header d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">Rincian Transaksi Periode</h6>
        <span class="text-muted small">{{ $totalTransaksi }} entri</span>
    </div>
    <div class="table-responsive">
        <table class="table table-admin mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Kode &amp; Tanggal</th>
                    <th>Pelanggan &amp; Studio</th>
                    <th>Durasi</th>
                    <th class="text-end">Add-On</th>
                    <th class="text-end">Diskon</th>
                    <th class="text-end">Total Dibayar</th>
                    <th class="pe-4">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($semuaTransaksi as $trx)
                    @php
                        $kodeBooking = $trx->kode_booking ?? $trx->kode;
                        $bayar = $trx->total_bayar ?: $trx->total_harga;
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark font-monospace">{{ $kodeBooking }}</div>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d M Y') }} &bull; {{ substr($trx->jam_mulai, 0, 5) }}–{{ substr($trx->jam_selesai, 0, 5) }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $trx->user->name ?? '-' }}</div>
                            <small class="text-muted">{{ $trx->studio->nama ?? '-' }}</small>
                        </td>
                        <td>{{ $trx->durasi_jam }} Jam</td>
                        <td class="text-end text-secondary">Rp {{ number_format($trx->biaya_tambahan ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end text-danger">- Rp {{ number_format($trx->diskon ?? 0, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold text-dark">Rp {{ number_format($bayar, 0, ',', '.') }}</td>
                        <td class="pe-4">
                            <span class="badge {{ $trx->status === 'Selesai' ? 'bg-success' : 'bg-primary' }} px-3 py-1">{{ $trx->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada transaksi yang memenuhi filter periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
