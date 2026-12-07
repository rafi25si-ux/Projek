@extends('layouts.app')

@section('title', 'Studio Favorit Saya - Studio Musik Positif')

@section('content')
<style>
    .btn-heart-modern {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease, background-color 0.2s ease;
    }
    .btn-heart-modern:hover {
        transform: scale(1.12);
        background-color: #fff5f5;
    }
</style>

<div>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <span class="badge page-kicker mb-2 px-3 py-1 rounded-pill">
                <i class="bi bi-heart-fill text-danger me-1"></i> Koleksi Pilihan
            </span>
            <h2 class="fw-bold mb-1">Studio Favorit Saya</h2>
            <p class="text-muted mb-0">Daftar ruangan studio musik pilihan yang Anda simpan.</p>
        </div>
        <a href="{{ route('katalog') }}" class="btn btn-dark btn-sm rounded-pill px-3 py-2 fw-semibold border border-warning border-opacity-25 text-warning">
            <i class="bi bi-grid me-1"></i> Jelajahi Katalog
        </a>
    </div>

    @if($favorits->isEmpty())
        <div class="card surface-card text-center py-5">
            <div class="card-body py-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle mb-3" style="width: 72px; height: 72px;">
                    <i class="bi bi-heart fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Belum ada daftar studio favorit Anda</h5>
                <p class="text-muted small mb-4">Simpan studio favorit Anda dari halaman katalog agar lebih mudah dipesan kapan saja.</p>
                <a href="{{ route('katalog') }}" class="btn btn-dark px-4 rounded-3">
                    Cari Studio Sekarang
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($favorits as $fav)
                @php
                    $studio = $fav->studio;
                @endphp

                @if($studio)
                    @php
                        $namaStudio = $studio->nama ?? $studio->nama_studio;
                        $foto = $studio->fotos->firstWhere('is_utama', true) ?? $studio->fotos->first();
                        $pathFoto = $foto ? ($foto->path ?? $foto->path_foto ?? $foto->foto_path ?? $foto->url) : null;

                        $fotoDefault = match(true) {
                            str_contains(strtolower($namaStudio), 'studio a') => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1000&q=80',
                            str_contains(strtolower($namaStudio), 'studio b') => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1000&q=80',
                            str_contains(strtolower($namaStudio), 'studio c') => 'https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?auto=format&fit=crop&w=1000&q=80',
                            str_contains(strtolower($namaStudio), 'studio d') => 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=1000&q=80',
                            str_contains(strtolower($namaStudio), 'studio e') => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?auto=format&fit=crop&w=1000&q=80',
                            default => 'https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=1000&q=80',
                        };

                        $fotoUrl = $pathFoto ? asset('storage/' . $pathFoto) : $fotoDefault;
                        $avgRating = round($studio->ulasans->avg('rating') ?? 0, 1);
                        $jumlahUlasan = $studio->ulasans->count();
                    @endphp

                    <div class="col-md-6 col-lg-4">
                        <div class="card studio-card-luxury h-100 overflow-hidden text-white">
                            <div class="position-relative ratio ratio-16x9 bg-dark overflow-hidden">
                                <img src="{{ $fotoUrl }}"
                                     class="studio-img w-100 h-100 object-fit-cover"
                                     alt="{{ $namaStudio }}">

                                <!-- Tombol Hapus dari Favorit -->
                                <form action="{{ route('favorit.toggle', $studio) }}" method="POST" class="position-absolute top-0 end-0 m-2" style="width: auto; height: auto;">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-light btn-sm rounded-circle shadow-sm text-danger btn-heart-modern"
                                            title="Hapus dari favorit"
                                            onclick="return confirm('Hapus studio ini dari daftar favorit?')">
                                        <i class="bi bi-heart-fill"></i>
                                    </button>
                                </form>

                                @if($studio->kategori ?? false)
                                    <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 start-0 m-2 px-2 py-1">
                                        {{ $studio->kategori }}
                                    </span>
                                @endif
                            </div>

                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h5 class="card-title fw-bold mb-0 text-white">{{ $namaStudio }}</h5>
                                    <span class="small fw-semibold text-warning text-nowrap ms-2">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        {{ $jumlahUlasan > 0 ? $avgRating . ' (' . $jumlahUlasan . ')' : 'Baru' }}
                                    </span>
                                </div>

                                <p class="text-white-50 small mb-2">
                                    <i class="bi bi-people me-1 text-warning"></i> Kapasitas {{ $studio->kapasitas }} orang
                                </p>

                                <div class="mb-3">
                                    <span class="fw-bold text-warning fs-5">
                                        Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}
                                    </span>
                                    <small class="text-white-50">/ jam</small>
                                </div>

                                <!-- Fasilitas Singkat -->
                                @if($studio->fasilitas->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1 mb-4">
                                        @foreach($studio->fasilitas->take(3) as $fas)
                                            <span class="badge-fasilitas-dark">
                                                {{ $fas->nama_fasilitas ?? $fas->nama }}
                                            </span>
                                        @endforeach
                                        @if($studio->fasilitas->count() > 3)
                                            <span class="badge-fasilitas-dark text-warning">
                                                +{{ $studio->fasilitas->count() - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-white-50 small mb-4">
                                        {{ \Illuminate\Support\Str::limit($studio->deskripsi, 85) }}
                                    </p>
                                @endif

                                <div class="mt-auto d-flex gap-2">
                                    <a href="{{ route('studio.detail', $studio) }}" class="btn btn-outline-light btn-sm rounded-3 flex-fill py-2" style="border-color: rgba(255,255,255,0.22);">
                                        Detail
                                    </a>
                                    <a href="{{ route('booking.create', $studio) }}" class="btn btn-detail-gold btn-sm flex-fill py-2">
                                        Booking
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>
@endsection