<div class="admin-subtabs mb-4">
    <a href="{{ route('admin.studio.index') }}"
       class="admin-subtab-link {{ request()->routeIs('admin.studio.*') ? 'active' : '' }}">
        <i class="bi bi-speaker"></i> Ruang Studio
    </a>
    <a href="{{ route('admin.fasilitas.index') }}"
       class="admin-subtab-link {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}">
        <i class="bi bi-tools"></i> Fasilitas
    </a>
    <a href="{{ route('admin.layanan.index') }}"
       class="admin-subtab-link {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
        <i class="bi bi-sliders"></i> Sewa Alat / Add-On
    </a>
    <a href="{{ route('admin.promo.index') }}"
       class="admin-subtab-link {{ request()->routeIs('admin.promo.*') ? 'active' : '' }}">
        <i class="bi bi-ticket-perforated"></i> Kode Promo
    </a>
</div>
