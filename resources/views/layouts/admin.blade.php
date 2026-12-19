<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - Studio Musik Positif')</title>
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
        .btn-primary, .btn-admin-primary {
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
        .btn-primary::after, .btn-admin-primary::after {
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
        .btn-primary:not(:disabled):hover, .btn-admin-primary:not(:disabled):hover {
            background: linear-gradient(135deg, #255960 0%, #1d464c 100%);
            border-color: var(--app-accent-hover);
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(42, 97, 104, 0.32);
        }
        .btn-primary:not(:disabled):hover::after, .btn-admin-primary:not(:disabled):hover::after {
            left: 140%;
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
        .btn-outline-secondary .btn-ripple-wave,
        .btn-outline-danger .btn-ripple-wave,
        .btn-outline-dark .btn-ripple-wave,
        .btn-light .btn-ripple-wave,
        .topbar-pill-btn .btn-ripple-wave,
        .admin-subtab-link:not(.active) .btn-ripple-wave {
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
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            transition: transform 0.25s ease;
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
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.22);
        }
        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 1025;
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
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
        .admin-main-wrapper {
            min-width: 0;
            background-color: #d7e3e5;
            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160' viewBox='0 0 160 160'%3E%3Cg fill='none' stroke='%232a6168' stroke-opacity='0.065' stroke-width='1.2'%3E%3Cpath d='M0 40 Q40 16 80 40 T160 40'/%3E%3Cpath d='M0 80 Q40 56 80 80 T160 80'/%3E%3Cpath d='M0 120 Q40 96 80 120 T160 120'/%3E%3Ccircle cx='80' cy='80' r='56' stroke-dasharray='4 6'/%3E%3C/g%3E%3C/svg%3E"),
                radial-gradient(circle at 86% 10%, rgba(42, 97, 104, 0.16) 0%, transparent 46%),
                radial-gradient(circle at 12% 88%, rgba(30, 41, 59, 0.11) 0%, transparent 48%),
                linear-gradient(165deg, #e4eef0 0%, #d5e2e5 52%, #cad9dd 100%);
            background-attachment: fixed;
        }
        .admin-card {
            border-radius: 16px;
            border: 1px solid var(--app-border);
            box-shadow: 0 6px 22px rgba(15, 23, 42, 0.055), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            background: rgba(255, 255, 255, 0.98);
            transition: box-shadow 0.24s ease, border-color 0.24s ease;
        }
        .admin-subtabs {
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
        .admin-subtab-link {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 15px;
            border-radius: 9px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #1e293b;
            background: transparent;
            text-decoration: none;
            transition: background-color 0.18s ease, color 0.18s ease, transform 0.16s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.18s ease;
        }
        .admin-subtab-link:hover {
            background-color: rgba(255, 255, 255, 0.58);
            color: var(--app-accent);
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.8);
        }
        .admin-subtab-link:active {
            transform: scale(0.965);
        }
        .admin-subtab-link.active {
            background: linear-gradient(135deg, #2d6a72 0%, #23535a 100%);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(42, 97, 104, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }
        .btn-admin-primary, .btn-primary {
            box-shadow: 0 4px 12px rgba(42, 97, 104, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }
        .admin-card-header {
            background-color: #f8fafc;
            color: #1e293b;
            border-bottom: 1px solid var(--app-border);
            padding: 0.95rem 1.25rem;
        }
        .table-admin thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid var(--app-border);
            padding: 0.85rem 1rem;
        }
        .table-admin tbody td {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .table-admin tbody tr:hover {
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
                position: fixed;
                left: 0;
                top: 0;
                z-index: 1040;
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    <aside class="sidebar d-flex flex-column flex-shrink-0 p-3" id="adminSidebar">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-3 text-decoration-none text-white fw-bold fs-6 px-2 py-2 mb-3 border-bottom border-white border-opacity-10">
            @include('partials.brand-logo', ['size' => 54])
            <span class="d-flex flex-column" style="line-height: 1.2;">
                <span>Admin Studio</span>
                <span class="fw-semibold" style="font-size: 0.85rem; color: #9ecfd4;">Positif</span>
            </span>
        </a>

        @php
            $pendingBayarCount = \App\Models\Pembayaran::where('status', 'Menunggu verifikasi')->count();
            $isStudioGroup = request()->routeIs('admin.studio.*', 'admin.fasilitas.*', 'admin.layanan.*', 'admin.promo.*');
            $isReservasiGroup = request()->routeIs('admin.reservasi.*', 'admin.jadwal.*', 'admin.laporan.*');
        @endphp
        <div class="small text-uppercase text-secondary fw-semibold px-2 mb-2" style="font-size: 0.7rem; letter-spacing: 0.7px;">
            Menu Utama
        </div>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.studio.index') }}" class="nav-link {{ $isStudioGroup ? 'active' : '' }}">
                    <i class="bi bi-speaker"></i> Studio &amp; Layanan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.reservasi.index') }}" class="nav-link {{ $isReservasiGroup ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i> Jadwal &amp; Reservasi
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.pembayaran.index') }}" class="nav-link justify-content-between {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                    <span class="d-flex align-items-center gap-2">
                        <i class="bi bi-credit-card"></i> Verifikasi Pembayaran
                    </span>
                    @if($pendingBayarCount > 0)
                        <span class="badge rounded-pill {{ request()->routeIs('admin.pembayaran.*') ? 'bg-white text-dark' : 'bg-danger text-white' }}">
                            {{ $pendingBayarCount }}
                        </span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Data Pelanggan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.ulasan.index') }}" class="nav-link {{ request()->routeIs('admin.ulasan.*') ? 'active' : '' }}">
                    <i class="bi bi-star-half"></i> Ulasan &amp; Rating
                </a>
            </li>
        </ul>

        <div class="pt-3 border-top border-white border-opacity-10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-2 opacity-75">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column admin-main-wrapper">
        <header class="px-4 py-3 d-flex justify-content-between align-items-center admin-topbar border-bottom">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light border btn-sm d-lg-none" type="button" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard Admin')</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                @include('partials.notif-dropdown')
                <a href="{{ route('admin.profil.edit') }}"
                   class="d-inline-flex align-items-center gap-2 text-decoration-none topbar-pill-btn"
                   style="background-color: #ffffff; border: 1.5px solid #94a3b8; color: #1e293b; height: 36px; padding: 0 14px; font-size: 0.84rem; font-weight: 600; border-radius: 8px;"
                   title="Pengaturan Profil &amp; Password Admin">
                    <i class="bi bi-person-badge" style="color: #2a6168;"></i>
                    <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    <i class="bi bi-sliders2 text-secondary d-none d-sm-inline" style="font-size: 0.78rem;"></i>
                </a>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('pointerdown', function (e) {
        const target = e.target.closest('.btn:not(:disabled), .topbar-pill-btn, .admin-subtab-link');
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
