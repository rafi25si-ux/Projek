@extends('layouts.app')

@section('title', 'Beranda - Studio Musik Positif')

@section('content')
<!-- Hero dengan Background Studio Musik -->
<div class="surface-card p-4 p-md-5 mb-5"
     style="background: linear-gradient(115deg, rgba(30, 41, 59, 0.90) 0%, rgba(42, 71, 79, 0.78) 55%, rgba(30, 41, 59, 0.56) 100%), url('https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat; border: none; color: #ffffff;">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <h1 class="h2 fw-bold mb-2">Studio Musik Positif</h1>
            <p class="mb-4 opacity-75" style="max-width: 580px;">
                Pilih ruangan latihan atau rekaman yang sesuai kebutuhan band Anda, cek jadwal kosong secara langsung, dan pesan tanpa harus datang ke lokasi terlebih dahulu.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('katalog') }}" class="btn btn-light fw-semibold px-4 py-2 rounded-2 text-dark">
                    <i class="bi bi-search me-1"></i> Lihat Katalog Studio
                </a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-light px-4 py-2 rounded-2">
                        Buat Akun
                    </a>
                @endguest
            </div>
        </div>
    </div>
</div>

<!-- Daftar Studio Pilihan -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0 text-dark">Daftar Studio</h4>
        <p class="text-muted small mb-0">Pilihan ruangan yang siap digunakan untuk latihan maupun rekaman</p>
    </div>
    <a href="{{ route('katalog') }}" class="btn btn-outline-brand btn-sm px-3 py-2">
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
            <div class="card studio-card h-100 overflow-hidden">
                <div class="position-relative ratio ratio-16x9 bg-light overflow-hidden">
                    <img src="{{ $fotoPath ? asset('storage/' . $fotoPath) : $fotoDefault }}"
                         class="studio-img w-100 h-100 object-fit-cover"
                         alt="{{ $namaStudio }}">
                    @if($studio->status)
                        <div class="position-absolute top-0 start-0 m-2">
                            <span class="badge {{ in_array(strtolower($studio->status), ['tersedia', 'aktif']) ? 'bg-success' : 'bg-secondary' }} px-2 py-1">
                                {{ ucfirst($studio->status) }}
                            </span>
                        </div>
                    @endif
                </div>

                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <h5 class="card-title fw-bold mb-0 text-dark">{{ $namaStudio }}</h5>
                        <span class="small fw-semibold text-dark text-nowrap ms-2">
                            <i class="bi bi-star-fill text-warning"></i>
                            {{ $avgRating ? number_format($avgRating, 1) : 'Baru' }}
                        </span>
                    </div>

                    <p class="text-muted small mb-2">
                        <i class="bi bi-people me-1"></i> Kapasitas {{ $studio->kapasitas }} orang
                        @if($jumlahUlasan > 0)
                            &bull; {{ $jumlahUlasan }} ulasan
                        @endif
                    </p>

                    <div class="mb-3">
                        <span class="fw-bold fs-5" style="color: var(--app-accent);">Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}</span>
                        <span class="text-muted small">/ jam</span>
                    </div>

                    @if($studio->fasilitas->isNotEmpty())
                        <div class="d-flex flex-wrap gap-1 mb-4">
                            @foreach($studio->fasilitas->take(3) as $fas)
                                <span class="tag-fasilitas">{{ $fas->nama_fasilitas ?? $fas->nama }}</span>
                            @endforeach
                            @if($studio->fasilitas->count() > 3)
                                <span class="tag-fasilitas text-muted">+{{ $studio->fasilitas->count() - 3 }}</span>
                            @endif
                        </div>
                    @else
                        <p class="card-text small text-secondary mb-4">{{ Str::limit($studio->deskripsi, 85) }}</p>
                    @endif

                    <div class="mt-auto">
                        <a href="{{ route('studio.detail', $studio) }}" class="btn btn-brand w-100 py-2">
                            Lihat Detail &amp; Jadwal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada studio yang tersedia saat ini.</div>
        </div>
    @endforelse
</div>
@endsection
