@extends('layouts.app')

@section('title', 'Studio Favorit Saya - Studio Musik Positif')

@section('content')
<style>
    .btn-heart-modern {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Studio Favorit Saya</h3>
            <p class="text-muted small mb-0">Daftar ruangan studio musik pilihan yang Anda simpan.</p>
        </div>
        <a href="{{ route('katalog') }}" class="btn btn-outline-brand btn-sm px-3 py-2">
            <i class="bi bi-grid me-1"></i> Jelajahi Katalog
        </a>
    </div>

    @if($favorits->isEmpty())
        <div class="card surface-card text-center py-5">
            <div class="card-body py-4">
                <i class="bi bi-heart fs-1 text-muted d-block mb-3"></i>
                <h5 class="fw-bold text-dark mb-2">Belum ada daftar studio favorit Anda</h5>
                <p class="text-muted small mb-4">Simpan studio favorit Anda dari halaman katalog agar lebih mudah dipesan kapan saja.</p>
                <a href="{{ route('katalog') }}" class="btn btn-brand px-4">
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
                        <div class="card studio-card h-100 overflow-hidden">
                            <div class="position-relative bg-light overflow-hidden" style="height: 205px;">
                                <img src="{{ $fotoUrl }}"
                                     class="studio-img w-100 h-100 object-fit-cover d-block"
                                     alt="{{ $namaStudio }}">

                                <span class="badge bg-success position-absolute top-0 start-0 m-3 px-2 py-1">
                                    {{ ucfirst($studio->status ?? 'aktif') }}
                                </span>

                                <form action="{{ route('favorit.toggle', $studio) }}" method="POST" class="position-absolute top-0 end-0 m-2">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-light btn-sm rounded-circle shadow-sm text-danger btn-heart-modern"
                                            title="Hapus dari favorit"
                                            onclick="return confirm('Hapus studio ini dari daftar favorit?')">
                                        <i class="bi bi-heart-fill"></i>
                                    </button>
                                </form>
                            </div>

                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h5 class="card-title fw-bold mb-0 text-dark">{{ $namaStudio }}</h5>
                                    <span class="small fw-semibold text-dark text-nowrap ms-2">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        {{ $jumlahUlasan > 0 ? $avgRating . ' (' . $jumlahUlasan . ')' : 'Baru' }}
                                    </span>
                                </div>

                                <p class="text-muted small mb-2">
                                    <i class="bi bi-people me-1"></i> Kapasitas {{ $studio->kapasitas }} orang
                                </p>

                                <div class="mb-3">
                                    <span class="fw-bold fs-5" style="color: var(--app-accent);">
                                        Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}
                                    </span>
                                    <small class="text-muted">/ jam</small>
                                </div>

                                @if($studio->fasilitas->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1 mb-4">
                                        @foreach($studio->fasilitas->take(3) as $fas)
                                            <span class="tag-fasilitas">
                                                {{ $fas->nama_fasilitas ?? $fas->nama }}
                                            </span>
                                        @endforeach
                                        @if($studio->fasilitas->count() > 3)
                                            <span class="tag-fasilitas text-muted">
                                                +{{ $studio->fasilitas->count() - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-secondary small mb-4">
                                        {{ \Illuminate\Support\Str::limit($studio->deskripsi, 85) }}
                                    </p>
                                @endif

                                <div class="mt-auto d-flex gap-2">
                                    <a href="{{ route('studio.detail', $studio) }}" class="btn btn-outline-brand btn-sm flex-fill py-2">
                                        Detail
                                    </a>
                                    <a href="{{ route('booking.create', $studio) }}" class="btn btn-brand btn-sm flex-fill py-2">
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
