@extends('layouts.app')

@section('title', 'Beranda - Studio Musik Positif')

@section('content')
<style>
    /* Hero Banner dengan Background Studio Kalem & Gradasi Dark-Gold */
    .hero-banner-modern {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(255, 193, 7, 0.28);
        background: linear-gradient(125deg, rgba(16, 18, 23, 0.96) 0%, rgba(22, 24, 30, 0.88) 60%, rgba(42, 36, 21, 0.82) 100%),
                    url('https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.22);
    }

    /* Tombol Utama Jelajahi Katalog */
    .btn-hero-cta {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        border: none;
        border-radius: 12px;
        padding: 0.78rem 1.6rem;
        color: #12141a;
        transition: box-shadow 0.25s ease, filter 0.25s ease;
        box-shadow: 0 8px 22px rgba(255, 193, 7, 0.3);
    }
    .btn-hero-cta:hover {
        filter: brightness(1.06);
        color: #090a0d;
        box-shadow: 0 12px 28px rgba(255, 193, 7, 0.45);
    }
</style>

<!-- Hero Banner -->
<div class="hero-banner-modern p-4 p-md-5 mb-5 text-white">
    <div class="container-fluid py-2 py-md-3">
        <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold"
              style="background: rgba(255, 193, 7, 0.16); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.38);">
            <i class="bi bi-lightning-charge-fill me-1"></i> Booking Online 24/7
        </span>
        <h1 class="display-5 fw-bold mb-3">Latihan & Rekaman Tanpa Ribet</h1>
        <p class="col-md-8 fs-5 text-white-50 mb-4">
            Pilih studio musik terbaik lengkap dengan peralatan standar panggung. Cek ketersediaan jadwal secara real-time dan pesan langsung dari rumah.
        </p>
        <a href="{{ route('katalog') }}" class="btn btn-lg fw-bold btn-hero-cta">
            <i class="bi bi-search me-2"></i> Jelajahi Katalog Studio
        </a>
    </div>
</div>

<!-- Studio Pilihan -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Studio Pilihan</h4>
        <p class="text-muted small mb-0">Ruangan favorit dengan akustik dan peralatan siap pakai</p>
    </div>
    <a href="{{ route('katalog') }}" class="btn btn-dark btn-sm rounded-pill px-3 py-2 fw-semibold border border-warning border-opacity-25 text-warning">
        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>

<div class="row g-4">
    @forelse($studios as $studio)
        @php
            $namaStudio = $studio->nama ?? $studio->nama_studio;
            $fotoUtama = $studio->fotos->firstWhere('is_utama', true) ?? $studio->fotos->first();
            $fotoPath = $fotoUtama ? ($fotoUtama->path ?? $fotoUtama->path_foto) : null;
            $avgRating = $studio->ulasans_avg_rating ?? $studio->ulasans->avg('rating');
            $jumlahUlasan = $studio->ulasans->count();

            $fotoDefault = match(true) {
                str_contains(strtolower($namaStudio), 'studio a') => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1000&q=80',
                str_contains(strtolower($namaStudio), 'studio b') => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1000&q=80',
                str_contains(strtolower($namaStudio), 'studio c') => 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?auto=format&fit=crop&w=1000&q=80',
                str_contains(strtolower($namaStudio), 'studio d') => 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=1000&q=80',
                str_contains(strtolower($namaStudio), 'studio e') => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?auto=format&fit=crop&w=1000&q=80',
                default => 'https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=1000&q=80',
            };
        @endphp
        <div class="col-md-4">
            <div class="card studio-card-luxury h-100 overflow-hidden text-white">
                <div class="position-relative ratio ratio-16x9 bg-dark overflow-hidden">
                    <img src="{{ $fotoPath ? asset('storage/' . $fotoPath) : $fotoDefault }}"
                         class="studio-img w-100 h-100 object-fit-cover"
                         alt="{{ $namaStudio }}">
                    @if($studio->status)
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge {{ in_array(strtolower($studio->status), ['tersedia', 'aktif']) ? 'bg-success' : 'bg-secondary' }} shadow-sm px-2 py-1">
                                {{ ucfirst($studio->status) }}
                            </span>
                        </div>
                    @endif
                </div>

                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <h5 class="card-title fw-bold mb-0 text-white">{{ $namaStudio }}</h5>
                        <span class="small fw-semibold text-warning text-nowrap ms-2">
                            <i class="bi bi-star-fill text-warning"></i>
                            {{ $avgRating ? number_format($avgRating, 1) : 'Baru' }}
                        </span>
                    </div>

                    <p class="text-white-50 small mb-2">
                        <i class="bi bi-people me-1 text-warning"></i> Kapasitas {{ $studio->kapasitas }} orang
                        @if($jumlahUlasan > 0)
                            &bull; {{ $jumlahUlasan }} ulasan
                        @endif
                    </p>

                    <div class="mb-3">
                        <span class="fw-bold text-warning fs-5">Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}</span>
                        <span class="text-white-50 small">/ jam</span>
                    </div>

                    @if($studio->fasilitas->isNotEmpty())
                        <div class="d-flex flex-wrap gap-1 mb-4">
                            @foreach($studio->fasilitas->take(3) as $fas)
                                <span class="badge-fasilitas-dark">{{ $fas->nama_fasilitas ?? $fas->nama }}</span>
                            @endforeach
                            @if($studio->fasilitas->count() > 3)
                                <span class="badge-fasilitas-dark text-warning">+{{ $studio->fasilitas->count() - 3 }}</span>
                            @endif
                        </div>
                    @else
                        <p class="card-text small text-white-50 mb-4">{{ Str::limit($studio->deskripsi, 85) }}</p>
                    @endif

                    <div class="mt-auto">
                        <a href="{{ route('studio.detail', $studio) }}" class="btn w-100 btn-detail-gold">
                            Lihat Detail & Jadwal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info rounded-4">Belum ada studio yang tersedia saat ini.</div>
        </div>
    @endforelse
</div>
@endsection