@extends('layouts.app')

@section('title', 'Masuk - Studio Musik Positif')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="surface-card p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    @include('partials.brand-logo', ['size' => 52])
                    <div>
                        <h4 class="fw-bold text-dark mb-0">Masuk ke Akun</h4>
                        <p class="text-muted small mb-0">Studio Musik Positif</p>
                    </div>
                </div>

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small text-dark">Alamat Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               class="form-control @error('email') is-invalid @enderror"
                               required
                               autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small text-dark">Kata Sandi</label>
                        <div class="input-group">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Masukkan kata sandi"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required>
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()" title="Lihat/Sembunyikan Kata Sandi">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="small fw-medium text-decoration-none" style="color: var(--app-accent);">
                            Lupa kata sandi?
                        </a>
                    </div>

                    <button type="submit" class="btn btn-brand w-100 py-2">
                        Masuk
                    </button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="small text-muted mb-0">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="fw-semibold text-decoration-none ms-1" style="color: var(--app-accent);">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');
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
