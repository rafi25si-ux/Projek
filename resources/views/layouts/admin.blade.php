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
        .btn-primary, .btn-admin-primary {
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
        .btn-primary:hover, .btn-admin-primary:hover {
            background-color: var(--app-accent-hover);
            border-color: var(--app-accent-hover);
            color: #ffffff;
        }
        .sidebar {
            width: 252px;
            min-height: 100vh;
            background-color: var(--app-sidebar-bg);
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
            color: #ffffff !important;
            font-weight: 600;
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
        .admin-main-wrapper {
            min-width: 0;
            background:
                radial-gradient(circle at 85% 12%, rgba(42, 97, 104, 0.13) 0%, transparent 45%),
                radial-gradient(circle at 12% 88%, rgba(30, 41, 59, 0.08) 0%, transparent 45%),
                linear-gradient(180deg, #dde8ea 0%, #d2dfe2 100%);
        }
        .admin-card {
            border-radius: 12px;
            border: 1px solid var(--app-border);
            box-shadow: 0 1px 3px rgba(16, 24, 40, 0.05);
            background: #ffffff;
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

        <div class="small text-uppercase text-secondary fw-semibold px-2 mb-2" style="font-size: 0.7rem; letter-spacing: 0.7px;">
            Manajemen
        </div>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.studio.index') }}" class="nav-link {{ request()->routeIs('admin.studio.*') ? 'active' : '' }}">
                    <i class="bi bi-speaker"></i> Kelola Studio
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.fasilitas.index') }}" class="nav-link {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}">
                    <i class="bi bi-tools"></i> Fasilitas
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.promo.index') }}" class="nav-link {{ request()->routeIs('admin.promo.*') ? 'active' : '' }}">
                    <i class="bi bi-ticket-perforated"></i> Kode Promo
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.reservasi.index') }}" class="nav-link {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i> Data Reservasi
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.pembayaran.index') }}" class="nav-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i> Verifikasi Pembayaran
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Data Pelanggan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.ulasan.index') }}" class="nav-link {{ request()->routeIs('admin.ulasan.*') ? 'active' : '' }}">
                    <i class="bi bi-star-half"></i> Ulasan & Rating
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
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center sticky-top">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light border btn-sm d-lg-none" type="button" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard Admin')</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                @include('partials.notif-dropdown')
                <span class="d-none d-sm-inline-flex align-items-center gap-2"
                      style="background-color: #ffffff; border: 1.5px solid #94a3b8; color: #1e293b; height: 36px; padding: 0 14px; font-size: 0.84rem; font-weight: 600; border-radius: 8px;">
                    <i class="bi bi-person-badge" style="color: #2a6168;"></i>
                    <span>{{ auth()->user()->name }}</span>
                </span>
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
@stack('scripts')
</body>
</html>
