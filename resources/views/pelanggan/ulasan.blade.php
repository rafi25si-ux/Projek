@extends('layouts.app')

@section('title', 'Ulasan & Rating - Studio Musik Positif')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1 text-dark">Ulasan &amp; Rating Studio</h3>
        <p class="text-muted small mb-0">Berikan penilaian bintang dan ulasan Anda untuk sesi studio yang telah selesai.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-white text-dark border px-3 py-2">
            Menunggu Diulas: <strong>{{ $reservasiBelumDiulas->count() }}</strong>
        </span>
        <span class="badge bg-white text-dark border px-3 py-2">
            Terkirim: <strong>{{ $ulasanSaya->count() }}</strong>
        </span>
    </div>
</div>

<!-- Bagian 1: Reservasi yang Menunggu Ulasan & Rating -->
<div class="mb-5">
    <h5 class="fw-bold mb-3 text-dark">Tambah Ulasan &amp; Rating</h5>

    @if($reservasiBelumDiulas->isEmpty())
        <div class="surface-card p-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h5 class="fw-bold text-dark mb-1">Belum Ada Pesanan yang Menunggu Ulasan</h5>
                    <p class="text-muted small mb-3">
                        Form penilaian bintang dan ulasan akan tampil di sini setelah sesi studio Anda berstatus <strong>Selesai</strong>.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('katalog') }}" class="btn btn-brand btn-sm px-3 py-2">
                            Jelajahi Katalog Studio
                        </a>
                        <a href="{{ route('riwayat') }}" class="btn btn-outline-brand btn-sm px-3 py-2">
                            Lihat Riwayat Reservasi
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="p-3 rounded-3 bg-light border">
                        <div class="small fw-bold text-dark mb-2">Alur Pemberian Ulasan</div>
                        <div class="d-flex flex-column gap-2 small text-muted">
                            <div>1. Pesan jadwal melalui <strong>Katalog Studio</strong>.</div>
                            <div>2. Selesaikan sesi latihan sesuai jadwal.</div>
                            <div>3. Berikan rating dan komentar di halaman ini.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($reservasiBelumDiulas as $res)
                @php
                    $namaStudio = $res->studio->nama ?? $res->studio->nama_studio ?? '-';
                    $kodeBooking = $res->kode_booking ?? $res->kode;
                @endphp
                <div class="col-lg-6">
                    <div class="surface-card h-100 overflow-hidden">
                        <div class="px-4 py-3 bg-light border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h6 class="fw-bold text-dark mb-0">{{ $namaStudio }}</h6>
                                <small class="text-muted">
                                    #{{ $kodeBooking }}
                                    &bull; {{ \Carbon\Carbon::parse($res->tanggal)->format('d M Y') }}
                                    ({{ substr($res->jam_mulai, 0, 5) }} - {{ substr($res->jam_selesai, 0, 5) }})
                                </small>
                            </div>
                            <span class="badge bg-success px-3 py-1">{{ $res->status }}</span>
                        </div>
                        <div class="p-4">
                            @include('partials.star-rating-form', ['reservasi' => $res, 'dark' => false])
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Bagian 2: Riwayat Ulasan yang Sudah Dikirim -->
<div>
    <h5 class="fw-bold mb-3 text-dark">Ulasan Saya yang Terkirim</h5>

    @if($ulasanSaya->isEmpty())
        <div class="surface-card p-4 text-center text-muted small">
            Anda belum pernah mengirimkan ulasan studio.
        </div>
    @else
        <div class="row g-3">
            @foreach($ulasanSaya as $ulasan)
                <div class="col-md-6">
                    <div class="surface-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold text-dark mb-0">{{ $ulasan->studio->nama ?? $ulasan->studio->nama_studio ?? '-' }}</h6>
                                <small class="text-muted font-monospace">
                                    #{{ $ulasan->reservasi->kode_booking ?? $ulasan->reservasi->kode ?? '-' }}
                                    &bull; {{ $ulasan->created_at?->format('d M Y, H:i') }} WIB
                                </small>
                            </div>
                            <span class="badge bg-light text-dark border px-3 py-1 fw-bold">
                                <i class="bi bi-star-fill text-warning me-1"></i>{{ $ulasan->rating }}/5
                            </span>
                        </div>
                        <div class="text-warning small mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $ulasan->rating ? 'bi-star-fill' : 'bi-star text-muted' }}"></i>
                            @endfor
                        </div>
                        <p class="mb-0 text-secondary small" style="line-height: 1.6;">"{{ $ulasan->komentar }}"</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
