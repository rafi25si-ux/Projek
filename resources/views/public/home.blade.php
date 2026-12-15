@extends('layouts.app')

@section('title', 'Beranda - Studio Musik Positif')

@push('styles')
<style>
    .hero-welcome {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        background:
            linear-gradient(115deg, rgba(15, 23, 42, 0.92) 0%, rgba(30, 41, 59, 0.86) 55%, rgba(42, 97, 104, 0.82) 100%),
            url('https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14);
        color: #ffffff;
    }
    .hero-badge {
        background-color: rgba(255, 255, 255, 0.12);
        color: #e2e8f0;
        border: 1px solid rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(4px);
    }
    .btn-hero-outline {
        background-color: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.32);
        color: #ffffff;
        font-weight: 600;
        border-radius: 8px;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .btn-hero-outline:hover {
        background-color: rgba(255, 255, 255, 0.18);
        border-color: #ffffff;
        color: #ffffff;
    }
    .single-search-bar {
        background: #ffffff;
        border: 1.5px solid #b6cccf;
        border-radius: 12px;
        padding: 6px 8px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .single-search-bar:focus-within {
        border-color: var(--app-accent);
        box-shadow: 0 0 0 3px rgba(42, 97, 104, 0.14);
    }
    .single-search-bar input {
        border: 0;
        background: transparent;
        box-shadow: none !important;
        font-size: 0.95rem;
    }
</style>
@endpush

@section('content')
<!-- 1. Hero Selamat Datang dengan Background -->
<div class="hero-welcome p-4 p-lg-5 mb-4">
    <div class="row align-items-center">
        <div class="col-lg-9">
            <span class="badge hero-badge px-3 py-2 mb-3 fw-semibold" style="letter-spacing: 0.05em;">
                STUDIO MUSIK POSITIF
            </span>
            <h2 class="fw-bold text-white mb-2">
                @auth
                    Selamat Datang Kembali, {{ auth()->user()->name }}!
                @else
                    Selamat Datang di Studio Musik Positif
                @endauth
            </h2>
            <p class="mb-4" style="color: #cbd5e1; max-width: 640px; line-height: 1.65;">
                Pesan ruang latihan band, rekaman, atau podcast tanpa perlu tanya jadwal manual. Cek ketersediaan ruang, pilih fasilitas yang sesuai, dan amankan jadwal latihan Anda sekarang.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="#cari-studio" onclick="setTimeout(() => document.getElementById('inputCariStudio').focus(), 250)" class="btn btn-brand px-4 py-2">
                    <i class="bi bi-search me-1"></i> Cari Studio Sekarang
                </a>
                @auth
                    @if(auth()->user()->role === 'pelanggan')
                        <a href="{{ route('riwayat') }}" class="btn btn-hero-outline px-4 py-2">
                            <i class="bi bi-calendar-check me-1"></i> Riwayat Reservasi Saya
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-hero-outline px-4 py-2">
                        Masuk untuk Booking
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- 2. Satu Bar Pencarian Ringkas & Header Daftar Studio -->
<div id="cari-studio" class="row g-3 align-items-center justify-content-between mb-4">
    <div class="col-lg-5">
        <h4 class="fw-bold text-dark mb-1">Daftar Ruangan Studio</h4>
        <p class="text-muted small mb-0">
            Menampilkan <strong>{{ $studios->firstItem() ?? 0 }}–{{ $studios->lastItem() ?? 0 }}</strong> dari <strong>{{ $studios->total() }}</strong> studio tersedia
        </p>
    </div>

    <div class="col-lg-7">
        <form method="GET" action="{{ route('home') }}#cari-studio">
            <div class="single-search-bar d-flex align-items-center gap-2">
                <span class="ps-2 text-secondary">
                    <i class="bi bi-search fs-5"></i>
                </span>
                <input type="text"
                       id="inputCariStudio"
                       name="q"
                       value="{{ request('q') ?? request('cari') }}"
                       class="form-control py-2"
                       placeholder="Cari studio, fasilitas (drum/gitar/AC), kapasitas, atau tarif...">

                @if(request()->filled('q') || request()->filled('studio_id'))
                    <a href="{{ route('home') }}#cari-studio" class="btn btn-light border btn-sm px-3 py-2 text-secondary text-nowrap">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif

                <button type="submit" class="btn btn-brand px-4 py-2 text-nowrap">
                    Cari
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 3. Grid Kartu Studio -->
<div class="row g-4 mb-4">
    @forelse($studios as $studio)
        @php
            $namaStudio = $studio->nama ?? $studio->nama_studio;
            $foto = $studio->fotos->firstWhere('is_utama', true) ?? $studio->fotos->first();
            $pathFoto = $foto ? ($foto->path_foto ?? $foto->path ?? $foto->foto_path ?? $foto->url) : null;

            $fotoDefault = match(true) {
                str_contains(strtolower($namaStudio), 'studio a') => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1000&q=80',
                str_contains(strtolower($namaStudio), 'studio b') => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1000&q=80',
                str_contains(strtolower($namaStudio), 'studio c') => 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?auto=format&fit=crop&w=1000&q=80',
                str_contains(strtolower($namaStudio), 'studio d') => 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=1000&q=80',
                str_contains(strtolower($namaStudio), 'studio e') => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?auto=format&fit=crop&w=1000&q=80',
                default => 'https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=1000&q=80',
            };

            $rataRating = $studio->ulasans_avg_rating ?? 0;
            $totalUlasan = $studio->ulasans_count ?? 0;
            $isFavorit = auth()->check() && auth()->user()->role === 'pelanggan'
                ? \App\Models\Favorit::where('user_id', auth()->id())->where('studio_id', $studio->id)->exists()
                : false;
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="studio-card h-100 overflow-hidden d-flex flex-column">
                <div class="position-relative overflow-hidden" style="height: 210px; background-color: #e9ecef;">
                    <img src="{{ $pathFoto ? asset('storage/' . $pathFoto) : $fotoDefault }}"
                         class="studio-img w-100 h-100 object-fit-cover"
                         alt="{{ $namaStudio }}">

                    <span class="badge bg-success position-absolute top-0 start-0 m-3 px-2 py-1">Aktif</span>

                    @auth
                        @if(auth()->user()->role === 'pelanggan')
                            <form action="{{ route('favorit.toggle', $studio->id) }}" method="POST" class="position-absolute top-0 end-0 m-3">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-light rounded-circle shadow-sm" title="Favorit">
                                    <i class="bi {{ $isFavorit ? 'bi-heart-fill text-danger' : 'bi-heart text-secondary' }}"></i>
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>

                <div class="p-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <h6 class="fw-bold text-dark mb-0">{{ $namaStudio }}</h6>
                        <span class="small fw-semibold text-nowrap">
                            <i class="bi bi-star-fill text-warning me-1"></i>{{ $totalUlasan > 0 ? number_format($rataRating, 1) : 'Baru' }}
                        </span>
                    </div>

                    <div class="text-muted small mb-2">
                        <i class="bi bi-people me-1"></i> Kapasitas {{ $studio->kapasitas }} orang
                        @if($totalUlasan > 0)
                            &bull; {{ $totalUlasan }} ulasan
                        @endif
                    </div>

                    <div class="fw-bold fs-5 mb-3" style="color: var(--app-accent);">
                        Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">/ jam</span>
                    </div>

                    <div class="d-flex flex-wrap gap-1 mb-4">
                        @foreach($studio->fasilitas->take(3) as $fas)
                            <span class="tag-fasilitas">{{ $fas->nama_fasilitas ?? $fas->nama }}</span>
                        @endforeach
                        @if($studio->fasilitas->count() > 3)
                            <span class="tag-fasilitas">+{{ $studio->fasilitas->count() - 3 }} lainnya</span>
                        @endif
                    </div>

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('studio.detail', $studio->id) }}" class="btn btn-outline-brand w-50">
                            Detail
                        </a>
                        <a href="{{ route('booking.create', $studio->id) }}" class="btn btn-brand w-50">
                            Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="surface-card p-5 text-center">
                <i class="bi bi-search fs-1 text-muted d-block mb-2"></i>
                <h6 class="fw-bold text-dark">Studio "{{ request('q') }}" tidak ditemukan</h6>
                <p class="text-muted small mb-3">Coba kata kunci lain seperti nama studio, fasilitas (drum, gitar, mic), atau tarif per jam.</p>
                <a href="{{ route('home') }}#cari-studio" class="btn btn-brand px-4">
                    Tampilkan Semua Studio
                </a>
            </div>
        </div>
    @endforelse
</div>

@if($studios->hasPages())
    <div class="d-flex justify-content-center">
        {{ $studios->links() }}
    </div>
@endif
@endsection