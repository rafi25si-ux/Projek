@extends('layouts.admin')

@section('title', 'Sewa Alat & Layanan Tambahan - Admin')
@section('page_title', 'Sewa Alat / Add-On')

@section('content')
@include('admin.partials.studio-tabs')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Sewa Alat &amp; Layanan Tambahan (Add-On)</h3>
    <p class="text-muted mb-0">Kelola item perlengkapan atau jasa tambahan yang dapat dipilih pelanggan saat booking studio.</p>
</div>

<div class="row g-4">
    <!-- Form Tambah Layanan -->
    <div class="col-lg-4">
        <div class="admin-card overflow-hidden">
            <div class="admin-card-header">
                <h6 class="fw-bold mb-0">Tambah Layanan / Alat Baru</h6>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.layanan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Alat / Layanan</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required placeholder="Contoh: Sewa Efek Gitar Multi-FX">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="2" class="form-control" placeholder="Keterangan singkat perlengkapan...">{{ old('deskripsi') }}</textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" min="0" step="1000" value="{{ old('harga', 25000) }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Satuan Tarif</label>
                            <select name="satuan" class="form-select" required>
                                <option value="Per Sesi" {{ old('satuan') === 'Per Sesi' ? 'selected' : '' }}>Per Sesi</option>
                                <option value="Per Jam" {{ old('satuan') === 'Per Jam' ? 'selected' : '' }}>Per Jam</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif" selected>Aktif (Tampil di Booking)</option>
                            <option value="nonaktif">Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-admin-primary w-100 py-2">Simpan Layanan Add-On</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Layanan -->
    <div class="col-lg-8">
        <div class="admin-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Nama Alat / Layanan</th>
                            <th>Tarif</th>
                            <th>Status</th>
                            <th>Dipakai</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($layanans as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $item->nama }}</div>
                                    @if($item->deskripsi)
                                        <small class="text-muted">{{ Str::limit($item->deskripsi, 70) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                                    <small class="text-muted">{{ $item->satuan }}</small>
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-3 py-2 {{ $item->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-3 py-2">{{ $item->reservasi_layanans_count }}x</span>
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary rounded-3 me-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editLayananModal{{ $item->id }}">
                                        Ubah
                                    </button>
                                    <form action="{{ route('admin.layanan.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus layanan add-on ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Hapus</button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Edit Layanan -->
                            <div class="modal fade" id="editLayananModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <form action="{{ route('admin.layanan.update', $item) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header border-bottom">
                                                <h5 class="modal-title fw-bold">Ubah Layanan Add-On</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small">Nama Alat / Layanan</label>
                                                    <input type="text" name="nama" class="form-control" value="{{ $item->nama }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small">Deskripsi Singkat</label>
                                                    <textarea name="deskripsi" rows="2" class="form-control">{{ $item->deskripsi }}</textarea>
                                                </div>
                                                <div class="row g-2 mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label fw-semibold small">Harga (Rp)</label>
                                                        <input type="number" name="harga" class="form-control" min="0" value="{{ $item->harga }}" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label fw-semibold small">Satuan Tarif</label>
                                                        <select name="satuan" class="form-select" required>
                                                            <option value="Per Sesi" {{ $item->satuan === 'Per Sesi' ? 'selected' : '' }}>Per Sesi</option>
                                                            <option value="Per Jam" {{ $item->satuan === 'Per Jam' ? 'selected' : '' }}>Per Jam</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div>
                                                    <label class="form-label fw-semibold small">Status</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="aktif" {{ $item->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                        <option value="nonaktif" {{ $item->status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-top">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-admin-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">Belum ada layanan tambahan / sewa alat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3 d-flex justify-content-center">{{ $layanans->links() }}</div>
    </div>
</div>
@endsection
