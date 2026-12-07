@extends('layouts.app')

@section('title', 'Ulasan & Rating - Studio Musik Positif')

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
    .ulasan-card-dark {
        background: linear-gradient(160deg, #1a1d24 0%, #12141a 55%, #0d0f13 100%);
        border: 1px solid rgba(255, 193, 7, 0.24);
        border-radius: 1.15rem;
        box-shadow: 0 16px 38px rgba(0, 0, 0, 0.25);
        color: #f8f9fa;
        overflow: hidden;
    }
    .ulasan-card-header {
        background: radial-gradient(circle at top right, rgba(255, 193, 7, 0.16) 0%, rgba(22, 24, 29, 0.92) 65%);
        border-bottom: 1px solid rgba(255, 193, 7, 0.18);
        padding: 1.1rem 1.35rem;
    }
    .step-guide-box {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 193, 7, 0.18);
        border-radius: 0.95rem;
        padding: 1rem 1.15rem;
    }
    .review-sent-card {
        background: linear-gradient(165deg, #1a1d24 0%, #13151c 100%);
        border: 1px solid rgba(255, 193, 7, 0.2);
        border-radius: 1.15rem;
        padding: 1.35rem;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .review-sent-card:hover {
        border-color: rgba(255, 193, 7, 0.45);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.3);
    }
    .btn-gold-luxury {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        border: none;
        color: #12141a;
        font-weight: 700;
        border-radius: 0.75rem;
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
        border-radius: 0.75rem;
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
<!-- Header Banner Dark-Gold -->
<div class="luxury-header-banner d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <span class="badge rounded-pill px-3 py-1 mb-2 fw-semibold"
              style="background: rgba(255, 193, 7, 0.15); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.35);">
            <i class="bi bi-star-fill me-1"></i> AREA PELANGGAN
        </span>
        <h3 class="fw-bold mb-1 text-white">Ulasan & Rating Studio</h3>
        <p class="text-white-50 small mb-0">Berikan penilaian bintang dan ulasan Anda untuk studio yang telah dipesan.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge rounded-pill px-3 py-2 fw-semibold"
              style="background: rgba(255, 193, 7, 0.16); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.35);">
            <i class="bi bi-hourglass-split me-1"></i> Menunggu Diulas: {{ $reservasiBelumDiulas->count() }}
        </span>
        <span class="badge rounded-pill px-3 py-2 fw-semibold bg-white bg-opacity-10 text-white border border-white border-opacity-15">
            <i class="bi bi-check2-circle text-warning me-1"></i> Terkirim: {{ $ulasanSaya->count() }}
        </span>
    </div>
</div>

<!-- Bagian 1: Reservasi yang Menunggu Ulasan & Rating -->
<div class="mb-5">
    <h5 class="fw-bold mb-3 text-dark">
        <i class="bi bi-pencil-square text-warning me-2"></i>Tambah Ulasan & Rating
    </h5>

    @if($reservasiBelumDiulas->isEmpty())
        <div class="ulasan-card-dark p-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 50px; height: 50px; background: rgba(255, 193, 7, 0.15); border: 1px solid rgba(255, 193, 7, 0.35); color: #ffc107;">
                            <i class="bi bi-check2-all fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-white mb-1">Semua Pesanan Anda Sudah Diulas</h5>
                            <p class="text-white-50 small mb-3">
                                Saat ini tidak ada sesi studio yang menunggu ulasan. Form penilaian bintang akan muncul otomatis di sini setelah Anda melakukan booking baru dan pembayaran dikonfirmasi Admin.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('katalog') }}" class="btn btn-gold-luxury btn-sm px-3 py-2">
                                    <i class="bi bi-grid me-1"></i> Jelajahi Katalog Studio
                                </a>
                                <a href="{{ route('riwayat') }}" class="btn btn-dark-gold-outline btn-sm px-3 py-2">
                                    <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Reservasi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="step-guide-box">
                        <div class="small fw-bold text-warning mb-2 text-uppercase" style="letter-spacing: 0.04em;">
                            <i class="bi bi-info-circle me-1"></i> Cara Memberikan Ulasan
                        </div>
                        <div class="d-flex flex-column gap-2 small text-white-50">
                            <div><span class="badge bg-warning text-dark rounded-pill me-2">1</span> Pesan jadwal studio melalui <strong class="text-white">Katalog Studio</strong>.</div>
                            <div><span class="badge bg-warning text-dark rounded-pill me-2">2</span> Tunggu status berubah menjadi <strong class="text-white">Dikonfirmasi</strong>.</div>
                            <div><span class="badge bg-warning text-dark rounded-pill me-2">3</span> Form bintang & ulasan otomatis muncul di bagian ini.</div>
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
                    <div class="ulasan-card-dark h-100">
                        <div class="ulasan-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold text-white mb-0">{{ $namaStudio }}</h5>
                                <small class="text-white-50">
                                    Kode: <span class="text-warning fw-semibold font-monospace">#{{ $kodeBooking }}</span>
                                    &bull; {{ \Carbon\Carbon::parse($res->tanggal)->format('d M Y') }}
                                    ({{ substr($res->jam_mulai, 0, 5) }} - {{ substr($res->jam_selesai, 0, 5) }})
                                </small>
                            </div>
                            <span class="badge {{ $res->status === 'Selesai' ? 'bg-success' : 'bg-primary' }} rounded-pill px-3 py-1">
                                {{ $res->status }}
                            </span>
                        </div>
                        <div class="p-4">
                            @include('partials.star-rating-form', ['reservasi' => $res, 'dark' => true])
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Bagian 2: Riwayat Ulasan yang Sudah Dikirim -->
<div>
    <h5 class="fw-bold mb-3 text-dark">
        <i class="bi bi-chat-quote-fill text-warning me-2"></i>Ulasan Saya yang Terkirim
    </h5>

    @if($ulasanSaya->isEmpty())
        <div class="ulasan-card-dark p-4 text-center text-white-50 small">
            Anda belum pernah mengirimkan ulasan studio.
        </div>
    @else
        <div class="row g-3">
            @foreach($ulasanSaya as $ulasan)
                <div class="col-md-6">
                    <div class="review-sent-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold text-white mb-0">{{ $ulasan->studio->nama ?? $ulasan->studio->nama_studio ?? '-' }}</h6>
                                <small class="text-white-50 font-monospace">
                                    #{{ $ulasan->reservasi->kode_booking ?? $ulasan->reservasi->kode ?? '-' }}
                                    &bull; {{ $ulasan->created_at?->format('d M Y, H:i') }} WIB
                                </small>
                            </div>
                            <span class="badge rounded-pill px-3 py-1 fw-bold"
                                  style="background: rgba(255, 193, 7, 0.16); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.35);">
                                <i class="bi bi-star-fill me-1"></i>{{ $ulasan->rating }}/5
                            </span>
                        </div>
                        <div class="text-warning small mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $ulasan->rating ? 'bi-star-fill' : 'bi-star text-white-50 opacity-50' }}"></i>
                            @endfor
                        </div>
                        <p class="mb-0 text-light small" style="line-height: 1.6;">"{{ $ulasan->komentar }}"</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection