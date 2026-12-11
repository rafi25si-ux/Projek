@extends('layouts.app')

@section('title', 'Daftar Akun - Studio Musik Positif')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="surface-card p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    @include('partials.brand-logo', ['size' => 52])
                    <div>
                        <h4 class="fw-bold text-dark mb-0">Buat Akun Pelanggan</h4>
                        <p class="text-muted small mb-0">Lengkapi data di bawah untuk mulai memesan studio</p>
                    </div>
                </div>

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small text-dark">Nama Lengkap</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Masukkan nama lengkap"
                               class="form-control @error('name') is-invalid @enderror"
                               required
                               autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold small text-dark">Alamat Email</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="nama@email.com"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_hp" class="form-label fw-semibold small text-dark">No. HP / WhatsApp</label>
                            <input type="text"
                                   id="no_hp"
                                   name="no_hp"
                                   value="{{ old('no_hp') }}"
                                   placeholder="081234567890"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold small text-dark">Kata Sandi</label>
                            <div class="input-group">
                                <input type="password"
                                       id="password"
                                       name="password"
                                       placeholder="Minimal 6 karakter"
                                       class="form-control @error('password') is-invalid @enderror"
                                       required>
                                <button type="button" class="btn btn-outline-secondary" onclick="toggleRegPassword('password', 'iconPass1')">
                                    <i class="bi bi-eye" id="iconPass1"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold small text-dark">Konfirmasi Sandi</label>
                            <div class="input-group">
                                <input type="password"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       placeholder="Ulangi kata sandi"
                                       class="form-control"
                                       required>
                                <button type="button" class="btn btn-outline-secondary" onclick="toggleRegPassword('password_confirmation', 'iconPass2')">
                                    <i class="bi bi-eye" id="iconPass2"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-brand w-100 py-2">
                        Daftar Akun
                    </button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="small text-muted mb-0">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none ms-1" style="color: var(--app-accent);">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleRegPassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
@endsection
