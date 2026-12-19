<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Studio Musik Positif')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #2a6168;
            --bs-primary-rgb: 42, 97, 104;
            --bs-dark: #1e293b;
            --bs-dark-rgb: 30, 41, 59;
            --app-accent: #2a6168;
            --app-accent-hover: #214e54;
            --app-accent-soft: #eaf3f4;
            --app-sidebar-bg: #1e293b;
            --app-bg: #d7e3e5;
            --app-border: #c6d6d9;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--app-bg);
            color: #1f2937;
            overflow-x: hidden;
        }
        .btn, .topbar-pill-btn {
            position: relative;
            overflow: hidden;
            transition:
                transform 0.18s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.2s ease,
                background-color 0.2s ease,
                border-color 0.2s ease,
                color 0.2s ease,
                filter 0.18s ease;
        }
        .btn:not(:disabled):hover, .topbar-pill-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.1);
        }
        .btn:not(:disabled):active, .topbar-pill-btn:active {
            transform: translateY(1px) scale(0.965) !important;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.14) !important;
            transition-duration: 0.06s;
        }
        .btn:focus-visible, .topbar-pill-btn:focus-visible {
            outline: none;
            box-shadow: 0 0 0 3px rgba(42, 97, 104, 0.28);
        }
        .btn-primary, .btn-brand {
            --bs-btn-bg: var(--app-accent);
            --bs-btn-border-color: var(--app-accent);
            --bs-btn-color: #ffffff;
            --bs-btn-hover-bg: var(--app-accent-hover);
            --bs-btn-hover-border-color: var(--app-accent-hover);
            --bs-btn-hover-color: #ffffff;
            --bs-btn-active-bg: var(--app-accent-hover);
            --bs-btn-active-border-color: var(--app-accent-hover);
            background: linear-gradient(135deg, #2d6a72 0%, #23535a 100%);
            border-color: var(--app-accent);
            color: #ffffff;
            font-weight: 600;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(42, 97, 104, 0.22);
        }
        .btn-primary::after, .btn-brand::after {
            content: '';
            position: absolute;
            top: 0;
            left: -130%;
            width: 55%;
            height: 100%;
            background: linear-gradient(105deg, transparent 0%, rgba(255, 255, 255, 0.26) 50%, transparent 100%);
            transform: skewX(-20deg);
            pointer-events: none;
            transition: left 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .btn-primary:not(:disabled):hover, .btn-brand:not(:disabled):hover {
            background: linear-gradient(135deg, #255960 0%, #1d464c 100%);
            border-color: var(--app-accent-hover);
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(42, 97, 104, 0.32);
        }
        .btn-primary:not(:disabled):hover::after, .btn-brand:not(:disabled):hover::after {
            left: 140%;
        }
        .btn-outline-brand {
            --bs-btn-color: var(--app-accent);
            --bs-btn-border-color: #cbd5e1;
            --bs-btn-bg: #ffffff;
            --bs-btn-hover-bg: var(--app-accent-soft);
            --bs-btn-hover-border-color: var(--app-accent);
            --bs-btn-hover-color: var(--app-accent);
            color: var(--app-accent);
            border-color: #cbd5e1;
            background: #ffffff;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-outline-brand:not(:disabled):hover {
            background-color: var(--app-accent-soft);
            border-color: var(--app-accent);
            color: var(--app-accent);
            box-shadow: 0 6px 16px rgba(42, 97, 104, 0.16);
        }
        .btn-danger:not(:disabled):hover, .btn-outline-danger:not(:disabled):hover {
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.22);
        }
        .btn-success:not(:disabled):hover, .btn-outline-success:not(:disabled):hover {
            box-shadow: 0 6px 16px rgba(22, 163, 74, 0.22);
        }
        .btn-ripple-wave {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.5) 0%, rgba(255, 255, 255, 0.12) 65%, transparent 100%);
            transform: scale(0);
            animation: btnRippleWave 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            pointer-events: none;
        }
        .btn-outline-brand .btn-ripple-wave,
        .btn-outline-secondary .btn-ripple-wave,
        .btn-outline-danger .btn-ripple-wave,
        .btn-light .btn-ripple-wave,
        .topbar-pill-btn .btn-ripple-wave,
        .hour-chip .btn-ripple-wave {
            background: radial-gradient(circle, rgba(42, 97, 104, 0.28) 0%, rgba(42, 97, 104, 0.08) 65%, transparent 100%);
        }
        @keyframes btnRippleWave {
            to {
                transform: scale(2.8);
                opacity: 0;
            }
        }
        .sidebar {
            width: 252px;
            min-height: 100vh;
            background:
                radial-gradient(circle at 20% 0%, rgba(42, 97, 104, 0.26) 0%, transparent 52%),
                linear-gradient(180deg, #1e293b 0%, #17202e 100%);
            color: #e2e8f0;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            transition: transform 0.25s ease;
        }
        .sidebar-brand {
            border-radius: 8px;
            color: #ffffff;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 8px;
            padding: 9px 12px;
            margin-bottom: 4px;
            font-size: 0.92rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: transform 0.16s ease, background-color 0.15s ease, color 0.15s ease, box-shadow 0.18s ease;
        }
        .sidebar .nav-link i {
            font-size: 1rem;
        }
        .sidebar .nav-link:not(.active):hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            transform: translateX(3px);
        }
        .sidebar .nav-link:active {
            transform: scale(0.975);
        }
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #2d6a72 0%, #23535a 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.22);
        }
        .pelanggan-topbar {
            position: sticky;
            top: 0;
            z-index: 1025;
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--app-border);
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
            padding: 0.7rem 1.75rem;
        }
        .glass-pill-navbar {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            padding: 6px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.56) 0%, rgba(255, 255, 255, 0.34) 100%);
            backdrop-filter: blur(14px) saturate(160%);
            -webkit-backdrop-filter: blur(14px) saturate(160%);
            border: 1px solid rgba(255, 255, 255, 0.72);
            border-radius: 14px;
            box-shadow:
                0 8px 24px rgba(15, 23, 42, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }
        .notif-dropdown-menu {
            width: 360px;
            max-width: 92vw;
            z-index: 1060;
            background: #ffffff;
            border: 1px solid rgba(148, 163, 184, 0.38);
            border-radius: 12px;
            box-shadow: 0 22px 48px rgba(15, 23, 42, 0.18), 0 4px 12px rgba(42, 97, 104, 0.08);
            animation: luxuryDropIn 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes luxuryDropIn {
            from {
                opacity: 0;
                transform: translateY(-6px) scale(0.985);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .notif-item-clean {
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.15s ease;
        }
        .notif-item-clean.notif-unread {
            background: #f4f9f9;
        }
        .notif-item-clean:hover {
            background: #f8fafc;
        }
        .main-wrapper {
            margin-left: 252px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #d7e3e5;
            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160' viewBox='0 0 160 160'%3E%3Cg fill='none' stroke='%232a6168' stroke-opacity='0.065' stroke-width='1.2'%3E%3Cpath d='M0 40 Q40 16 80 40 T160 40'/%3E%3Cpath d='M0 80 Q40 56 80 80 T160 80'/%3E%3Cpath d='M0 120 Q40 96 80 120 T160 120'/%3E%3Ccircle cx='80' cy='80' r='56' stroke-dasharray='4 6'/%3E%3C/g%3E%3C/svg%3E"),
                radial-gradient(circle at 86% 10%, rgba(42, 97, 104, 0.16) 0%, transparent 46%),
                radial-gradient(circle at 12% 88%, rgba(30, 41, 59, 0.11) 0%, transparent 48%),
                linear-gradient(165deg, #e4eef0 0%, #d5e2e5 52%, #cad9dd 100%);
            background-attachment: fixed;
        }
        .studio-card {
            position: relative;
            border-radius: 16px;
            background: #ffffff;
            border: 1px solid var(--app-border);
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.24s ease;
        }
        .studio-card:hover {
            transform: translateY(-5px);
            border-color: rgba(42, 97, 104, 0.42);
            box-shadow: 0 20px 38px -12px rgba(15, 23, 42, 0.16), 0 4px 12px rgba(42, 97, 104, 0.08);
        }
        .studio-card .studio-img {
            transition: transform 0.48s cubic-bezier(0.22, 1, 0.36, 1), filter 0.35s ease;
        }
        .studio-card:hover .studio-img {
            transform: scale(1.045);
            filter: brightness(1.03);
        }
        .tag-fasilitas {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 500;
            font-size: 0.74rem;
            padding: 0.3em 0.65em;
            border-radius: 6px;
            transition: background-color 0.18s ease, color 0.18s ease;
        }
        .studio-card:hover .tag-fasilitas {
            background-color: #e6f1f2;
            color: #1e293b;
        }
        .surface-card {
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.98);
            border: 1px solid var(--app-border);
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.055), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: box-shadow 0.24s ease, border-color 0.24s ease;
        }
        .btn-brand, .btn-primary {
            box-shadow: 0 4px 12px rgba(42, 97, 104, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }
        .table-clean thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid var(--app-border);
            padding: 0.85rem 1rem;
        }
        .table-clean tbody td {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .table-clean tbody tr:hover {
            background-color: #f8fafc;
        }
        .alert {
            border-radius: 10px;
        }
        .pagination .page-link {
            color: #334155;
            border-radius: 6px;
            margin: 0 2px;
            border-color: #e2e8f0;
        }
        .pagination .page-item.active .page-link {
            background-color: var(--app-accent);
            border-color: var(--app-accent);
            color: #ffffff;
            font-weight: 600;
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
    <aside class="sidebar d-flex flex-column p-3" id="appSidebar">
        <a href="{{ route('home') }}" class="sidebar-brand d-flex align-items-center gap-3 text-decoration-none fs-6 fw-bold px-2 py-2 mb-3 border-bottom border-white border-opacity-10">
            @include('partials.brand-logo', ['size' => 54])
            <span style="line-height: 1.25;">Studio Musik Positif</span>
        </a>

        <div class="small text-uppercase text-secondary fw-semibold px-2 mb-2" style="font-size: 0.7rem; letter-spacing: 0.7px;">
            Menu Utama
        </div>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('home') || request()->routeIs('katalog') || request()->routeIs('studio.detail') ? 'active' : '' }}" href="{{ route('home') }}">
                    <i class="bi bi-house-door"></i> Beranda
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}" href="{{ route('jadwal.index') }}">
                    <i class="bi bi-calendar3-week"></i> Jadwal Studio
                </a>
            </li>

            @auth
                @if(auth()->user()->role === 'pelanggan')
                    <div class="small text-uppercase text-secondary fw-semibold px-2 mt-3 mb-2" style="font-size: 0.7rem; letter-spacing: 0.7px;">
                        Menu Pelanggan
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
                                <span class="badge rounded-pill {{ request()->routeIs('ulasan.*') ? 'bg-white text-dark' : 'bg-light text-dark' }} fw-semibold">
                                    {{ $siapDiulasCount }}
                                </span>
                            @endif
                        </a>
                    </li>
                @endif
            @endauth
        </ul>

        <!-- Bagian Bawah Sidebar -->
        @if(!request()->routeIs('login', 'register', 'password.request'))
            <div class="pt-3 border-top border-white border-opacity-10">
                @guest
                    <div class="d-grid gap-2">
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm rounded-2">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-brand btn-sm rounded-2">
                            Daftar Akun
                        </a>
                    </div>
                @else
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-2 opacity-75">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                @endguest
            </div>
        @endif
    </aside>

    <!-- Konten Utama -->
    <div class="main-wrapper">
        <!-- Topbar Mobile -->
        <header class="bg-white border-bottom p-3 d-flex justify-content-between align-items-center d-lg-none sticky-top" style="z-index: 1025;">
            <span class="fw-bold text-dark d-inline-flex align-items-center gap-2">
                @include('partials.brand-logo', ['size' => 34])
                <span>Studio Musik Positif</span>
            </span>
            <div class="d-flex align-items-center gap-2">
                @if(auth()->check() && auth()->user()->role === 'pelanggan')
                    @include('partials.notif-dropdown')
                @endif
                <button class="btn btn-light border btn-sm" type="button" onclick="document.getElementById('appSidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-5"></i>
                </button>
            </div>
        </header>

        <!-- Topbar Desktop -->
        @if(auth()->check() && auth()->user()->role === 'pelanggan')
            @php
                $latestUnread = $unreadNotifs->first();
            @endphp
            <div class="pelanggan-topbar d-none d-lg-flex justify-content-between align-items-center">
                <div class="small text-secondary">
                    @if($latestUnread)
                        <span class="fw-semibold text-dark">{{ $latestUnread->data['judul'] ?? 'Pemberitahuan Baru' }}:</span>
                        <span class="ms-1">{{ \Illuminate\Support\Str::limit($latestUnread->data['pesan'] ?? '', 75) }}</span>
                        <a href="{{ route('notifikasi.baca', $latestUnread->id) }}" class="fw-semibold text-decoration-none ms-2" style="color: var(--app-accent);">
                            Buka &rarr;
                        </a>
                    @elseif($siapDiulasCount > 0)
                        <span>Anda memiliki <strong class="text-dark">{{ $siapDiulasCount }}</strong> sesi selesai yang belum diulas.</span>
                        <a href="{{ route('ulasan.index') }}" class="fw-semibold text-decoration-none ms-1" style="color: var(--app-accent);">
                            Beri ulasan &rarr;
                        </a>
                    @else
                        <span>Halo, <strong class="text-dark">{{ auth()->user()->name }}</strong></span>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-2">
                    @include('partials.notif-dropdown')
                    <a href="{{ route('profil.edit') }}"
                       class="d-inline-flex align-items-center gap-2 text-decoration-none topbar-pill-btn"
                       style="background-color: #ffffff; border: 1.5px solid #94a3b8; color: #1e293b; height: 36px; padding: 0 14px; font-size: 0.84rem; font-weight: 600; border-radius: 8px;"
                       title="Pengaturan Profil &amp; Ganti Kata Sandi">
                        <i class="bi bi-person-circle" style="color: #2a6168;"></i>
                        <span>{{ auth()->user()->name }}</span>
                        <span class="text-secondary fw-medium" style="font-size: 0.76rem;">&bull; Pelanggan</span>
                        <i class="bi bi-sliders2 text-secondary" style="font-size: 0.76rem;"></i>
                    </a>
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

        <footer class="bg-white border-top text-secondary py-3 mt-auto">
            <div class="container-fluid px-4 px-lg-5 d-flex justify-content-between align-items-center small">
                <span class="fw-semibold text-dark">Studio Musik Positif</span>
                <span>&copy; {{ date('Y') }} Sistem Reservasi Studio Musik.</span>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('pointerdown', function (e) {
            const target = e.target.closest('.btn:not(:disabled), .topbar-pill-btn, .hour-chip:not(.booked):not(.past)');
            if (!target) return;

            const rect = target.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const ripple = document.createElement('span');
            ripple.className = 'btn-ripple-wave';
            ripple.style.width = size + 'px';
            ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - (size / 2)) + 'px';
            ripple.style.top = (e.clientY - rect.top - (size / 2)) + 'px';

            target.appendChild(ripple);
            ripple.addEventListener('animationend', () => ripple.remove());
        });
    </script>
    @stack('scripts')
</body>
</html>