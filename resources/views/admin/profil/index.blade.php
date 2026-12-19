@extends('layouts.admin')

@section('title', 'Profil Admin - Studio Musik Positif')
@section('page_title', 'Profil Akun Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Profil &amp; Keamanan Admin</h4>
        <p class="text-muted small mb-0">Perbarui nama tampilan, email, nomor kontak studio, atau kata sandi login Admin.</p>
    </div>
    <span class="badge bg-white text-dark border px-3 py-2">
        Role: <strong>Administrator</strong>
    </span>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="admin-card overflow-hidden h-100">
            <div class="admin-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-badge me-2" style="color: var(--app-accent);"></i>Informasi Akun Admin</h6>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="no_hp" class="form-label fw-semibold small">No. HP / WhatsApp</label>
                        <input type="text" id="no_hp" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $user->no_hp) }}" required>
                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-admin-primary px-4 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-card overflow-hidden h-100">
            <div class="admin-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2" style="color: var(--app-accent);"></i>Ganti Kata Sandi</h6>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.profil.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold small">Kata Sandi Saat Ini</label>
                        <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small">Kata Sandi Baru</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-outline-secondary px-4 py-2 fw-semibold">
                        <i class="bi bi-key me-1"></i> Perbarui Kata Sandi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
