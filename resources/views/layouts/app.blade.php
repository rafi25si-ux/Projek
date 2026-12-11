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
        .btn-primary, .btn-brand {
            --bs-btn-bg: var(--app-accent);
            --bs-btn-border-color: var(--app-accent);
            --bs-btn-color: #ffffff;
            --bs-btn-hover-bg: var(--app-accent-hover);
            --bs-btn-hover-border-color: var(--app-accent-hover);
            --bs-btn-hover-color: #ffffff;
            --bs-btn-active-bg: var(--app-accent-hover);
            --bs-btn-active-border-color: var(--app-accent-hover);
            background-color: var(--app-accent);
            border-color: var(--app-accent);
            color: #ffffff;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-primary:hover, .btn-brand:hover {
            background-color: var(--app-accent-hover);
            border-color: var(--app-accent-hover);
            color: #ffffff;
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
        .btn-outline-brand:hover {
            background-color: var(--app-accent-soft);
            border-color: var(--app-accent);
            color: var(--app-accent);
        }
        .sidebar {
            width: 252px;
            min-height: 100vh;
            background-color: var(--app-sidebar-bg);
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
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .sidebar .nav-link i {
            font-size: 1rem;
        }
        .sidebar .nav-link:not(.active):hover {
            background-color: rgba(255, 255, 255, 0.07);
            color: #ffffff;
        }
        .sidebar .nav-link.active {
            background-color: var(--app-accent);
            color: #ffffff;
            font-weight: 600;
        }
        .sidebar-profile-card {
            background-color: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            padding: 10px 12px;
        }
        .pelanggan-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--app-border);
            padding: 0.7rem 1.75rem;
        }
        .notif-dropdown-menu {
            width: 360px;
            max-width: 92vw;
            background: #ffffff;
            border: 1px solid var(--app-border);
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.1);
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
            background:
                radial-gradient(circle at 85% 12%, rgba(42, 97, 104, 0.13) 0%, transparent 45%),
                radial-gradient(circle at 12% 88%, rgba(30, 41, 59, 0.08) 0%, transparent 45%),
                linear-gradient(180deg, #dde8ea 0%, #d2dfe2 100%);
        }
        .studio-card {
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid var(--app-border);
            box-shadow: 0 1px 3px rgba(16, 24, 40, 0.05);
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .studio-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 8px 20px rgba(16, 24, 40, 0.07);
        }
        .studio-card .studio-img {
            transition: transform 0.35s ease;
        }
        .studio-card:hover .studio-img {
            transform: scale(1.03);
        }
        .tag-fasilitas {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 500;
            font-size: 0.74rem;
            padding: 0.3em 0.65em;
            border-radius: 6px;
        }
        .surface-card {
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid var(--app-border);
            box-shadow: 0 1px 3px rgba(16, 24, 40, 0.05);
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
                    <div class="sidebar-profile-card d-flex align-items-center justify-content-between mb-2">
                        <div class="text-truncate">
                            <div class="small fw-semibold text-white text-truncate">
                                <i class="bi bi-person-circle me-1 opacity-75"></i> {{ auth()->user()->name }}
                            </div>
                            <small class="text-secondary text-capitalize" style="font-size: 0.74rem;">{{ auth()->user()->role }}</small>
                        </div>
                    </div>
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
        <header class="bg-white border-bottom p-3 d-flex justify-content-between align-items-center d-lg-none sticky-top">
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
                    <span class="d-inline-flex align-items-center gap-2"
                          style="background-color: #ffffff; border: 1.5px solid #94a3b8; color: #1e293b; height: 36px; padding: 0 14px; font-size: 0.84rem; font-weight: 600; border-radius: 8px;">
                        <i class="bi bi-person-circle" style="color: #2a6168;"></i>
                        <span>{{ auth()->user()->name }}</span>
                    </span>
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
    @stack('scripts')
</body>
</html>
