<div class="admin-subtabs mb-4 no-print">
    <a href="{{ route('admin.reservasi.index') }}"
       class="admin-subtab-link {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> Data Reservasi
    </a>
    <a href="{{ route('admin.jadwal.index') }}"
       class="admin-subtab-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
        <i class="bi bi-calendar3-week"></i> Papan Jadwal
    </a>
    <a href="{{ route('admin.laporan.index') }}"
       class="admin-subtab-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan Keuangan
    </a>
</div>
