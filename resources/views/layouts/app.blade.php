<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Studio Musik Positif')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            overflow-x: hidden;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1b1d23 0%, #14161b 100%);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Efek Logo Brand */
        .sidebar-brand {
            border-radius: 12px;
            transition: all 0.25s ease;
        }
        .sidebar-brand i {
            display: inline-block;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), text-shadow 0.3s ease;
        }
        .sidebar-brand:hover i {
            transform: rotate(-12deg) scale(1.15);
            text-shadow: 0 0 14px rgba(255, 193, 7, 0.65);
        }

        /* Efek Item Menu Sidebar */
        .sidebar .nav-link {
            position: relative;
            overflow: hidden;
            color: #adb5bd;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 6px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 11px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar .nav-link i {
            font-size: 1.05rem;
            transition: transform 0.25s ease, color 0.25s ease;
        }
        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 22%;
            height: 56%;
            width: 3.5px;
            border-radius: 0 4px 4px 0;
            background-color: #ffc107;
            transform: scaleY(0);
            transition: transform 0.25s ease;
        }

        /* Hover state menu tidak aktif */
        .sidebar .nav-link:not(.active):hover {
            background-color: rgba(255, 193, 7, 0.1);
            color: #ffd54f;
            transform: translateX(5px);
        }
        .sidebar .nav-link:not(.active):hover::before {
            transform: scaleY(1);
        }
        .sidebar .nav-link:not(.active):hover i {
            transform: scale(1.15);
            color: #ffc107;
        }

        /* Active state menu terpilih */
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #ffc107 0%, #ffca2c 100%);
            color: #181a1f;
            font-weight: 700;
            box-shadow: 0 6px 18px rgba(255, 193, 7, 0.28);
            transform: translateX(2px);
        }
        .sidebar .nav-link.active i {
            color: #181a1f;
            transform: scale(1.08);
        }

        /* Kartu Profil Bawah & Tombol Keluar */
        .sidebar-profile-card {
            background-color: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 12px;
            padding: 10px 12px;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .sidebar-profile-card:hover {
            background-color: rgba(255, 255, 255, 0.07);
            border-color: rgba(255, 193, 7, 0.25);
        }
        .btn-logout-modern {
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.25s ease;
        }
        .btn-logout-modern:hover {
            background-color: #dc3545;
            border-color: #dc3545;
            color: #fff;
            box-shadow: 0 4px 14px rgba(220, 53, 69, 0.35);
            transform: translateY(-1px);
        }

        /* Topbar Desktop Notifikasi Dark-Gold */
        .pelanggan-topbar {
            background: linear-gradient(90deg, #16181f 0%, #1d2029 100%);
            border-bottom: 1px solid rgba(255, 193, 7, 0.22);
            padding: 0.65rem 1.75rem;
        }
        .notif-dropdown-menu {
            width: 360px;
            max-width: 92vw;
            background: #16181f;
            border: 1px solid rgba(255, 193, 7, 0.3);
            border-radius: 1rem;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45);
            color: #f8f9fa;
        }
        .notif-item-luxury {
            background: rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            transition: background-color 0.2s ease;
        }
        .notif-item-luxury:hover {
            background: rgba(255, 193, 7, 0.1);
        }

        /* Background Kalem Bernuansa Studio Musik */
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background:
                radial-gradient(circle at 85% 15%, rgba(255, 193, 7, 0.09) 0%, transparent 45%),
                radial-gradient(circle at 15% 85%, rgba(24, 26, 31, 0.06) 0%, transparent 45%),
                linear-gradient(180deg, rgba(244, 246, 249, 0.88) 0%, rgba(244, 246, 249, 0.93) 100%),
                url('https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1600&q=80') center/cover fixed no-repeat;
        }
        .studio-card img {
            height: 220px;
            object-fit: cover;
        }

        /* Komponen Tema Selaras (Dark-Gold Luxury + Clean Surface) */
        .page-kicker {
            background: rgba(255, 193, 7, 0.16);
            color: #997404;
            border: 1px solid rgba(255, 193, 7, 0.45);
            font-weight: 700;
            font-size: 0.76rem;
            letter-spacing: 0.3px;
        }
        .studio-card-luxury {
            border-radius: 18px;
            background: linear-gradient(165deg, #1b1e26 0%, #12141a 60%, #0d0f13 100%);
            border: 1px solid rgba(255, 193, 7, 0.22);
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.22);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .studio-card-luxury:hover {
            transform: translateY(-4px);
            border-color: rgba(255, 193, 7, 0.58);
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.32), 0 0 20px rgba(255, 193, 7, 0.1);
        }
        .studio-card-luxury .studio-img {
            transition: transform 0.45s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .studio-card-luxury:hover .studio-img {
            transform: scale(1.04);
        }
        .badge-fasilitas-dark {
            background-color: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #e2e8f0;
            font-weight: 500;
            font-size: 0.74rem;
            padding: 0.35em 0.7em;
            border-radius: 8px;
        }
        .btn-detail-gold {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            border: none;
            color: #12141a;
            border-radius: 11px;
            padding: 0.65rem 1rem;
            font-weight: 700;
            transition: box-shadow 0.25s ease, filter 0.25s ease;
        }
        .btn-detail-gold:hover {
            filter: brightness(1.06);
            color: #090a0d;
            box-shadow: 0 8px 20px rgba(255, 193, 7, 0.35);
        }
        .surface-card {
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.06);
        }
        .table-luxury thead th {
            background-color: #16181d;
            color: #f8f9fa;
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            padding: 0.95rem 1rem;
        }
        .table-luxury tbody td {
            padding: 0.95rem 1rem;
            border-bottom: 1px solid #f1f3f5;
            vertical-align: middle;
        }
        .table-luxury tbody tr:hover {
            background-color: rgba(255, 193, 7, 0.04);
        }
        .alert {
            border: none;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }
        .pagination .page-link {
            color: #181a1f;
            border-radius: 8px;
            margin: 0 2px;
            border-color: #dee2e6;
        }
        .pagination .page-item.active .page-link {
            background-color: #181a1f;
            border-color: #181a1f;
            color: #ffc107;
            font-weight: 700;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $unreadNotifs = collect();
        $siapDiulasCount = 0;

        if (auth()->check() && auth()->user()->role === 'pelanggan') {
            if (method_exists(\App\Models\Reservasi::class, 'selesaikanOtomatisYangHabis')) {
                \App\Models\Reservasi::selesaikanOtomatisYangHabis();
            }
            $unreadNotifs = auth()->user()->unreadNotifications;
            $siapDiulasCount = \App\Models\Reservasi::where('user_id', auth()->id())
                ->where('status', 'Selesai')
                ->doesntHave('ulasan')
                ->count();
        }
    @endphp

    <!-- Sidebar Kiri -->
    <aside class="sidebar d-flex flex-column p-3 shadow" id="appSidebar">
        <a href="{{ route('home') }}" class="sidebar-brand d-flex align-items-center text-decoration-none text-warning fs-5 fw-bold px-2 py-2 mb-3 border-bottom border-secondary border-opacity-50">
            <i class="bi bi-music-note-beamed me-2 fs-4"></i>
            <span>Studio Musik Positif</span>
        </a>

        <div class="small text-uppercase text-secondary fw-semibold px-2 mb-2" style="font-size: 0.72rem; letter-spacing: 0.8px;">
            Menu Utama
        </div>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                    <i class="bi bi-house-door"></i> Beranda
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('katalog') || request()->routeIs('studio.detail') ? 'active' : '' }}" href="{{ route('katalog') }}">
                    <i class="bi bi-grid"></i> Katalog Studio
                </a>
            </li>

            @auth
                @if(auth()->user()->role === 'pelanggan')
                    <div class="small text-uppercase text-secondary fw-semibold px-2 mt-3 mb-2" style="font-size: 0.72rem; letter-spacing: 0.8px;">
                        Area Pelanggan
                    </div>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('riwayat*') ? 'active' : '' }}" href="{{ route('riwayat') }}">
                            <i class="bi bi-calendar-check"></i> Reservasi Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('favorit.*') ? 'active' : '' }}" href="{{ route('favorit.index') }}">
                            <i class="bi bi-heart"></i> Studio Favorit
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link justify-content-between {{ request()->routeIs('ulasan.*') ? 'active' : '' }}" href="{{ route('ulasan.index') }}">
                            <span class="d-flex align-items-center gap-2">
                                <i class="bi bi-star"></i> Ulasan & Rating
                            </span>
                            @if($siapDiulasCount > 0)
                                <span class="badge rounded-pill {{ request()->routeIs('ulasan.*') ? 'bg-dark text-warning' : 'bg-warning text-dark' }} fw-bold">
                                    {{ $siapDiulasCount }}
                                </span>
                            @endif
                        </a>
                    </li>
                @endif
            @endauth
        </ul>

        <!-- Bagian Bawah Sidebar: Akun / Login -->
        @if(!request()->routeIs('login', 'register', 'password.request'))
            <div class="pt-3 border-top border-secondary border-opacity-50">
                @guest
                    <div class="d-grid gap-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm rounded-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-warning btn-sm fw-semibold text-dark rounded-3">
                            <i class="bi bi-person-plus me-1"></i> Daftar Akun
                        </a>
                    </div>
                @else
                    <div class="sidebar-profile-card d-flex align-items-center justify-content-between mb-2">
                        <div class="text-truncate">
                            <div class="small fw-semibold text-white text-truncate">
                                <i class="bi bi-person-circle text-warning me-1"></i> {{ auth()->user()->name }}
                            </div>
                            <small class="text-secondary text-capitalize" style="font-size: 0.75rem;">{{ auth()->user()->role }}</small>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100 btn-logout-modern">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                @endguest
            </div>
        @endif
    </aside>

    <!-- Konten Utama Kanan -->
    <div class="main-wrapper">
        <!-- Topbar Mobile -->
        <header class="bg-dark text-white p-3 d-flex justify-content-between align-items-center d-lg-none sticky-top shadow-sm">
            <span class="fw-bold text-warning"><i class="bi bi-music-note-beamed me-1"></i> Studio Musik Positif</span>
            <div class="d-flex align-items-center gap-2">
                @if(auth()->check() && auth()->user()->role === 'pelanggan' && $siapDiulasCount > 0)
                    <a href="{{ route('ulasan.index') }}" class="btn btn-warning btn-sm position-relative">
                        <i class="bi bi-bell-fill"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $siapDiulasCount }}
                        </span>
                    </a>
                @endif
                <button class="btn btn-outline-warning btn-sm" type="button" onclick="document.getElementById('appSidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-5"></i>
                </button>
            </div>
        </header>

        <!-- Topbar Desktop Notifikasi Pelanggan -->
        @if(auth()->check() && auth()->user()->role === 'pelanggan')
            <div class="pelanggan-topbar d-none d-lg-flex justify-content-between align-items-center">
                <div class="small text-white-50">
                    @if($siapDiulasCount > 0)
                        <span class="text-warning fw-semibold">
                            <i class="bi bi-stars me-1"></i> Sesi studio Anda telah selesai! Bagaimana pengalaman Anda di ruangan?
                        </span>
                        <a href="{{ route('ulasan.index') }}" class="text-white fw-bold text-decoration-underline ms-1">
                            Ayo ulas kami sekarang &rarr;
                        </a>
                    @else
                        <span>Selamat datang kembali, <strong class="text-white">{{ auth()->user()->name }}</strong></span>
                    @endif
                </div>

                <!-- Dropdown Lonceng Notifikasi -->
                <div class="dropdown">
                    <button class="btn btn-sm position-relative rounded-pill px-3 py-1"
                            style="background: rgba(255, 193, 7, 0.14); border: 1px solid rgba(255, 193, 7, 0.35); color: #ffc107;"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell-fill me-1"></i> Notifikasi
                        @if($unreadNotifs->count() > 0)
                            <span class="badge rounded-pill bg-danger ms-1">{{ $unreadNotifs->count() }}</span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end notif-dropdown-menu p-0 overflow-hidden mt-2">
                        <div class="px-3 py-2 border-bottom border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                            <span class="small fw-bold text-warning">Pemberitahuan Sesi Studio</span>
                            <span class="badge bg-warning text-dark rounded-pill">{{ $unreadNotifs->count() }} Baru</span>
                        </div>
                        <div style="max-height: 290px; overflow-y: auto;">
                            @forelse($unreadNotifs as $notif)
                                <a href="{{ $notif->data['url'] ?? route('ulasan.index') }}"
                                   class="d-block text-decoration-none p-3 notif-item-luxury">
                                    <div class="small fw-bold text-warning mb-1">
                                        <i class="bi bi-star-fill me-1"></i> {{ $notif->data['judul'] ?? 'Ayo Ulas Kami!' }}
                                    </div>
                                    <div class="small text-light opacity-75">
                                        {{ $notif->data['pesan'] ?? 'Bagaimana pengalaman Anda di studio yang telah dibooking? Ayo ulas kami!' }}
                                    </div>
                                    <small class="text-white-50 d-block mt-1" style="font-size: 0.72rem;">
                                        {{ $notif->created_at->diffForHumans() }} &bull; Klik untuk memberi ulasan
                                    </small>
                                </a>
                            @empty
                                <div class="p-4 text-center text-white-50 small">
                                    <i class="bi bi-bell-slash fs-4 d-block mb-1 text-warning opacity-50"></i>
                                    Belum ada notifikasi baru.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <main class="container-fluid px-4 px-lg-5 my-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white bg-opacity-75 border-top text-secondary py-3 mt-auto">
            <div class="container-fluid px-4 px-lg-5 d-flex justify-content-between align-items-center small">
                <span class="fw-semibold text-dark">Studio Musik Positif</span>
                <span>&copy; {{ date('Y') }} Sistem Reservasi Studio Musik.</span>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>