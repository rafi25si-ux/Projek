@php
    $user = auth()->user();
    $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
    $recentNotifs = $user ? $user->notifications()->latest()->take(8)->get() : collect();
@endphp

<div class="dropdown">
    <button class="btn position-relative topbar-pill-btn"
            style="background-color: #ffffff; border: 1.5px solid #94a3b8; color: #1e293b; height: 36px; padding: 0 14px; font-size: 0.84rem; font-weight: 600; border-radius: 8px; display: inline-flex; align-items: center; gap: 7px;"
            type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-bell" style="color: #2a6168;"></i>
        <span>Notifikasi</span>
        @if($unreadCount > 0)
            <span class="badge rounded-pill bg-danger">{{ $unreadCount }}</span>
        @endif
    </button>

    <div class="dropdown-menu dropdown-menu-end notif-dropdown-menu p-0 overflow-hidden mt-2">
        <div class="px-3 py-2 bg-light border-bottom d-flex justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="small fw-semibold text-dark">Notifikasi</span>
                @if($unreadCount > 0)
                    <span class="badge rounded-pill text-white" style="background: #2a6168; font-size: 0.7rem;">{{ $unreadCount }} baru</span>
                @endif
            </div>
            @if($unreadCount > 0)
                <form action="{{ route('notifikasi.baca_semua') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none text-secondary" style="font-size: 0.75rem;">
                        Tandai dibaca
                    </button>
                </form>
            @endif
        </div>

        <div style="max-height: 330px; overflow-y: auto;">
            @forelse($recentNotifs as $notif)
                @php
                    $isUnread = is_null($notif->read_at);
                    $warna = $notif->data['warna'] ?? 'warning';
                    $ikon = $notif->data['ikon'] ?? 'bi-bell';
                    $badgeColor = match($warna) {
                        'success' => '#15803d',
                        'danger' => '#b91c1c',
                        'info' => '#0369a1',
                        default => '#2a6168',
                    };
                    $bgTint = match($warna) {
                        'success' => '#dcfce7',
                        'danger' => '#fee2e2',
                        'info' => '#e0f2fe',
                        default => '#e6f1f2',
                    };
                @endphp
                <a href="{{ route('notifikasi.baca', $notif->id) }}"
                   class="d-flex align-items-start gap-2 text-decoration-none p-3 notif-item-clean {{ $isUnread ? 'notif-unread' : '' }}">
                    <span class="rounded-2 d-inline-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                          style="width: 30px; height: 30px; background: {{ $bgTint }}; color: {{ $badgeColor }};">
                        <i class="bi {{ $ikon }}" style="font-size: 0.85rem;"></i>
                    </span>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <span class="small fw-semibold text-dark text-truncate">{{ $notif->data['judul'] ?? 'Pemberitahuan' }}</span>
                            @if($isUnread)
                                <span class="rounded-circle flex-shrink-0" style="width: 7px; height: 7px; background: #2a6168;"></span>
                            @endif
                        </div>
                        <div class="small text-secondary mt-1" style="line-height: 1.35; font-size: 0.8rem;">
                            {{ $notif->data['pesan'] ?? '' }}
                        </div>
                        <div class="text-muted mt-1" style="font-size: 0.72rem;">
                            {{ $notif->created_at->diffForHumans() }} &middot; {{ $notif->data['aksi_label'] ?? 'Lihat detail' }}
                        </div>
                    </div>
                </a>
            @empty
                <div class="p-4 text-center text-muted small">
                    Belum ada notifikasi.
                </div>
            @endforelse
        </div>
    </div>
</div>
