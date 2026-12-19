@extends('layouts.app')

@section('title', 'Profil Saya - Studio Musik Positif')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1 text-dark">Profil &amp; Keamanan Akun</h3>
        <p class="text-muted small mb-0">Kelola informasi pribadi, nomor WhatsApp aktif, dan kata sandi akun Anda.</p>
    </div>
    <span class="badge bg-white text-dark border px-3 py-2">
        Bergabung sejak {{ $user->created_at?->format('d M Y') }}
    </span>
</div>

<div class="row g-4">
    <!-- Kiri: Data Profil -->
    <div class="col-lg-6">
        <div class="surface-card overflow-hidden h-100">
            <div class="px-4 py-3 bg-light border-bottom">
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-person-lines-fill me-2" style="color: var(--app-accent);"></i>Informasi Akun
                </h6>
            </div>
            <div class="p-4">
                <form action="{{ route('profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small text-dark">Nama Lengkap</label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}"
                               required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small text-dark">Alamat Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}"
                               required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="no_hp" class="form-label fw-semibold small text-dark">Nomor HP / WhatsApp</label>
                        <input type="text"
                               id="no_hp"
                               name="no_hp"
                               class="form-control @error('no_hp') is-invalid @enderror"
                               value="{{ old('no_hp', $user->no_hp) }}"
                               required>
                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-brand px-4 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kanan: Ubah Kata Sandi -->
    <div class="col-lg-6">
        <div class="surface-card overflow-hidden h-100">
            <div class="px-4 py-3 bg-light border-bottom">
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-shield-lock me-2" style="color: var(--app-accent);"></i>Ganti Kata Sandi
                </h6>
            </div>
            <div class="p-4">
                <form action="{{ route('profil.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold small text-dark">Kata Sandi Saat Ini</label>
                        <input type="password"
                               id="current_password"
                               name="current_password"
                               class="form-control @error('current_password') is-invalid @enderror"
                               required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small text-dark">Kata Sandi Baru</label>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Minimal 6 karakter"
                               class="form-control @error('password') is-invalid @enderror"
                               required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold small text-dark">Konfirmasi Kata Sandi Baru</label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control"
                               required>
                    </div>

                    <button type="submit" class="btn btn-outline-brand px-4 py-2">
                        <i class="bi bi-key me-1"></i> Perbarui Kata Sandi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
