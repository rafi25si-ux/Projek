@extends('layouts.admin')

@section('title', 'Kelola Pengguna - Admin')
@section('page_title', 'Data Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Daftar Akun Pelanggan</h3>
        <p class="text-muted mb-0">Pantau data pelanggan terdaftar dan kelola status aktif akun.</p>
    </div>
    <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2">
        <div class="input-group">
            <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
            <input type="text"
                   name="cari"
                   class="form-control"
                   placeholder="Cari nama, email, atau no. HP..."
                   value="{{ request('cari') }}"
                   style="min-width: 240px;">
        </div>
        <button type="submit" class="btn btn-primary">Cari</button>
        @if(request()->filled('cari'))
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary" title="Reset Pencarian">
                <i class="bi bi-x-lg"></i>
            </a>
        @endif
    </form>
</div>

<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-admin mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama Lengkap</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Total Reservasi</th>
                    <th>Status Akun</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="ps-4 fw-bold text-dark">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->no_hp ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border px-3 py-2">{{ $user->reservasis_count }} Kali</span></td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2 {{ $user->status === 'aktif' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <form action="{{ route('admin.users.toggle_status', $user) }}" method="POST" onsubmit="return confirm('Ubah status akun pengguna ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm rounded-3 {{ $user->status === 'aktif' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                    {{ $user->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            {{ request()->filled('cari') ? 'Pelanggan yang dicari tidak ditemukan.' : 'Belum ada pelanggan terdaftar.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">{{ $users->links() }}</div>
@endsection