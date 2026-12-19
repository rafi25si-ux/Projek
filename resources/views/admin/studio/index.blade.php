@extends('layouts.admin')

@section('title', 'Kelola Studio - Admin')
@section('page_title', 'Kelola Studio')

@section('content')
<style>
    .studio-admin-card {
        border-radius: 12px;
        border: 1px solid var(--app-border);
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(16, 24, 40, 0.05);
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .studio-admin-card:hover {
        border-color: #9fb4b8;
        box-shadow: 0 8px 22px rgba(16, 24, 40, 0.08);
    }
    .studio-admin-card .studio-cover {
        transition: transform 0.35s ease;
    }
    .studio-admin-card:hover .studio-cover {
        transform: scale(1.03);
    }
    .tag-fasilitas-admin {
        background-color: #f1f5f9;
        color: #475569;
        font-weight: 500;
        font-size: 0.74rem;
        padding: 0.3em 0.65em;
        border-radius: 6px;
    }
</style>

@include('admin.partials.studio-tabs')

<!-- Header -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Data Studio Musik</h4>
        <p class="text-muted small mb-0">Kelola daftar ruangan studio, tarif sewa, fasilitas, dan galeri foto.</p>
    </div>
    <a href="{{ route('admin.studio.create') }}" class="btn btn-admin-primary px-3 py-2">
        <i class="bi bi-plus-lg me-1"></i> Tambah Studio
    </a>
</div>

@if($studios->total() > 0)
    @php
        $jumlahBerating = $studios->filter(fn ($s) => ($s->ulasans_count ?? 0) > 0)->count();
        $hargaTerendah = $studios->min('harga_per_jam');
        $hargaTertinggi = $studios->max('harga_per_jam');
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="admin-card p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Total Studio</div>
                    <div class="fs-5 fw-bold text-dark">{{ $studios->total() }} Ruangan</div>
                </div>
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center"
                      style="width: 40px; height: 40px; background: var(--app-accent-soft); color: var(--app-accent);">
                    <i class="bi bi-speaker"></i>
                </span>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="admin-card p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Rentang Tarif Sewa</div>
                    <div class="fs-6 fw-bold" style="color: var(--app-accent);">
                        Rp {{ number_format($hargaTerendah, 0, ',', '.') }}
                        @if($hargaTertinggi > $hargaTerendah)
                            &ndash; {{ number_format($hargaTertinggi, 0, ',', '.') }}
                        @endif
                    </div>
                </div>
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success"
                      style="width: 40px; height: 40px;">
                    <i class="bi bi-tag"></i>
                </span>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="admin-card p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Sudah Memiliki Rating</div>
                    <div class="fs-5 fw-bold text-dark">{{ $jumlahBerating }} dari {{ $studios->count() }} Studio</div>
                </div>
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning"
                      style="width: 40px; height: 40px;">
                    <i class="bi bi-star-fill"></i>
                </span>
            </div>
        </div>
    </div>
@endif

<!-- Grid Kartu Studio -->
@if($studios->isEmpty())
    <div class="admin-card text-center py-5">
        <div class="py-3">
            <i class="bi bi-speaker fs-1 text-muted d-block mb-2 opacity-50"></i>
            <h6 class="fw-bold text-dark mb-1">Belum ada data studio</h6>
            <p class="text-muted small mb-3">Tambahkan ruangan studio pertama Anda agar pelanggan bisa mulai memesan.</p>
            <a href="{{ route('admin.studio.create') }}" class="btn btn-admin-primary btn-sm px-4 py-2">
                <i class="bi bi-plus-lg me-1"></i> Tambah Studio
            </a>
        </div>
    </div>
@else
    <div class="row g-4">
        @foreach($studios as $studio)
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
            @endphp
            <div class="col-md-6 col-xl-4">
                <div class="studio-admin-card h-100 overflow-hidden d-flex flex-column">
                    <!-- Foto Cover -->
                    <div class="position-relative bg-light overflow-hidden" style="height: 205px;">
                        <img src="{{ $pathFoto ? asset('storage/' . $pathFoto) : $fotoDefault }}"
                             class="studio-cover w-100 h-100 object-fit-cover d-block"
                             alt="{{ $namaStudio }}">

                        <div class="position-absolute top-0 start-0 end-0 p-2 d-flex justify-content-between align-items-start gap-2" style="pointer-events: none;">
                            <div class="d-flex flex-wrap gap-1">
                                <span class="badge {{ ($studio->status ?? 'aktif') === 'aktif' ? 'bg-success' : 'bg-secondary' }} px-2 py-1 shadow-sm">
                                    {{ ucfirst($studio->status ?? 'aktif') }}
                                </span>
                                <span class="badge bg-white text-dark border px-2 py-1 shadow-sm">
                                    <i class="bi bi-people me-1 text-secondary"></i>{{ $studio->kapasitas }} Orang
                                </span>
                            </div>

                            @if(($studio->ulasans_count ?? 0) > 0)
                                <span class="badge bg-white text-dark border px-2 py-1 shadow-sm text-nowrap">
                                    <i class="bi bi-star-fill text-warning me-1"></i>{{ number_format($studio->ulasans_avg_rating, 1) }} ({{ $studio->ulasans_count }})
                                </span>
                            @else
                                <span class="badge bg-white text-muted border px-2 py-1 shadow-sm text-nowrap">Belum ada ulasan</span>
                            @endif
                        </div>

                        @if($studio->fotos->count() > 0)
                            <div class="position-absolute bottom-0 end-0 m-2">
                                <span class="badge bg-dark bg-opacity-75 text-white px-2 py-1" style="font-size: 0.7rem;">
                                    <i class="bi bi-images me-1"></i>{{ $studio->fotos->count() }} Foto
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Isi Kartu -->
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold text-dark mb-1">{{ $namaStudio }}</h5>

                        <div class="mb-2">
                            <span class="fw-bold fs-5" style="color: var(--app-accent);">
                                Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}
                            </span>
                            <span class="text-muted small">/ jam</span>
                        </div>

                        <p class="text-muted small mb-3" style="line-height: 1.5;">
                            {{ Str::limit($studio->deskripsi, 90) }}
                        </p>

                        @if($studio->fasilitas->isNotEmpty())
                            <div class="d-flex flex-wrap gap-1 mb-3">
                                @foreach($studio->fasilitas->take(3) as $fas)
                                    <span class="tag-fasilitas-admin">{{ $fas->nama_fasilitas ?? $fas->nama }}</span>
                                @endforeach
                                @if($studio->fasilitas->count() > 3)
                                    <span class="tag-fasilitas-admin text-muted">+{{ $studio->fasilitas->count() - 3 }} lainnya</span>
                                @endif
                            </div>
                        @endif

                        <div class="mt-auto pt-3 border-top d-flex gap-2">
                            <a href="{{ route('admin.studio.edit', $studio) }}"
                               class="btn btn-sm flex-fill py-2 fw-semibold rounded-2"
                               style="background: var(--app-accent-soft); color: var(--app-accent); border: 1px solid rgba(42, 97, 104, 0.25);">
                                <i class="bi bi-pencil-square me-1"></i> Edit Studio
                            </a>
                            <form action="{{ route('admin.studio.destroy', $studio) }}" method="POST" class="m-0" onsubmit="return confirm('Yakin menghapus studio ini beserta seluruh fotonya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger py-2 px-3 rounded-2 fw-semibold" title="Hapus Studio">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

@if($studios->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $studios->links() }}
    </div>
@endif
@endsection
