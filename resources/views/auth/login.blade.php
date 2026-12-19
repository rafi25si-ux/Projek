@extends('layouts.app')

@section('title', 'Masuk - Studio Musik Positif')

@section('content')
<div class="container py-3 py-lg-4">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="surface-card overflow-hidden">
                <div class="row g-0">
                    <!-- Panel Visual Studio -->
                    <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between p-4 p-xl-5 text-white"
                         style="background: linear-gradient(155deg, rgba(15, 23, 42, 0.92) 0%, rgba(30, 41, 59, 0.86) 55%, rgba(42, 97, 104, 0.84) 100%), url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=1000&q=80') center/cover no-repeat;">
                        <div>
                            @include('partials.brand-logo', ['size' => 58])
                            <h4 class="fw-bold mt-3 mb-2">Studio Musik Positif</h4>
                            <p class="small mb-0" style="color: #cbd5e1; line-height: 1.65;">
                                Atur jadwal latihan band, cek ruangan kosong secara langsung, dan kelola pembayaran studio Anda dari satu tempat.
                            </p>
                        </div>

                        <div class="d-grid gap-2 small pt-4 border-top border-white border-opacity-15">
                            <div class="d-flex align-items-center gap-2" style="color: #e2e8f0;">
                                <i class="bi bi-check-circle-fill" style="color: #9ecfd4;"></i>
                                <span>Jadwal kosong real-time tanpa antre</span>
                            </div>
                            <div class="d-flex align-items-center gap-2" style="color: #e2e8f0;">
                                <i class="bi bi-check-circle-fill" style="color: #9ecfd4;"></i>
                                <span>Konfirmasi &amp; invoice resmi otomatis</span>
                            </div>
                            <div class="d-flex align-items-center gap-2" style="color: #e2e8f0;">
                                <i class="bi bi-check-circle-fill" style="color: #9ecfd4;"></i>
                                <span>Notifikasi pembaruan status pesanan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Form Login -->
                    <div class="col-lg-7 p-4 p-md-5 bg-white">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="d-lg-none">
                                @include('partials.brand-logo', ['size' => 52])
                            </div>
                            <div>
                                <h4 class="fw-bold text-dark mb-0">Masuk ke Akun</h4>
                                <p class="text-muted small mb-0">Silakan masuk menggunakan email dan kata sandi terdaftar</p>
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
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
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
