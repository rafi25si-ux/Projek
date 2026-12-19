@extends('layouts.app')

@section('title', 'Daftar Akun - Studio Musik Positif')

@section('content')
<div class="container py-3 py-lg-4">
    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="surface-card overflow-hidden">
                <div class="row g-0">
                    <!-- Panel Visual Studio -->
                    <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between p-4 p-xl-5 text-white"
                         style="background: linear-gradient(155deg, rgba(15, 23, 42, 0.92) 0%, rgba(30, 41, 59, 0.86) 55%, rgba(42, 97, 104, 0.84) 100%), url('https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1000&q=80') center/cover no-repeat;">
                        <div>
                            @include('partials.brand-logo', ['size' => 58])
                            <h4 class="fw-bold mt-3 mb-2">Bergabung dengan Studio Musik Positif</h4>
                            <p class="small mb-0" style="color: #cbd5e1; line-height: 1.65;">
                                Buat akun pelanggan dalam hitungan detik untuk mulai memesan ruang latihan band, akustik, hingga podcast &amp; rekaman.
                            </p>
                        </div>

                        <div class="d-grid gap-2 small pt-4 border-top border-white border-opacity-15">
                            <div class="d-flex align-items-center gap-2" style="color: #e2e8f0;">
                                <i class="bi bi-calendar2-check-fill" style="color: #9ecfd4;"></i>
                                <span>Pilih jam bermain visual secara interaktif</span>
                            </div>
                            <div class="d-flex align-items-center gap-2" style="color: #e2e8f0;">
                                <i class="bi bi-heart-fill" style="color: #9ecfd4;"></i>
                                <span>Simpan daftar studio favorit Anda</span>
                            </div>
                            <div class="d-flex align-items-center gap-2" style="color: #e2e8f0;">
                                <i class="bi bi-star-fill" style="color: #9ecfd4;"></i>
                                <span>Beri rating &amp; ulasan setelah sesi selesai</span>
                            </div>
                        </div>
                    </div>

                    <!-- Form Registrasi -->
                    <div class="col-lg-7 p-4 p-md-5 bg-white">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="d-lg-none">
                                @include('partials.brand-logo', ['size' => 52])
                            </div>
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
                                <i class="bi bi-person-plus me-1"></i> Daftar Akun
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
