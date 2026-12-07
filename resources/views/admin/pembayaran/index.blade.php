@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran - Admin')
@section('page_title', 'Verifikasi Pembayaran')

@push('styles')
<style>
    .admin-luxury-banner {
        background: linear-gradient(135deg, #1a1d24 0%, #12141a 60%, #0d0f13 100%);
        border: 1px solid rgba(255, 193, 7, 0.25);
        border-radius: 1.25rem;
        padding: 1.5rem 1.75rem;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.25);
        color: #f8f9fa;
    }
    .luxury-panel-dark {
        background: linear-gradient(165deg, #1a1d24 0%, #12141a 60%, #0d0f13 100%);
        border: 1px solid rgba(255, 193, 7, 0.22);
        border-radius: 1.25rem;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        color: #f8f9fa;
    }
    .luxury-select-dark,
    .luxury-input-dark {
        background-color: rgba(255, 255, 255, 0.06) !important;
        border: 1px solid rgba(255, 193, 7, 0.3) !important;
        color: #ffffff !important;
        border-radius: 0.65rem;
    }
    .luxury-select-dark option {
        background-color: #1a1d24;
        color: #ffffff;
    }
    .luxury-input-dark::placeholder {
        color: rgba(255, 255, 255, 0.45);
    }
    .luxury-input-dark:focus,
    .luxury-select-dark:focus {
        border-color: #ffc107 !important;
        box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.18) !important;
    }
    .table-luxury-dark {
        --bs-table-bg: transparent;
        --bs-table-color: #e2e8f0;
        --bs-table-border-color: rgba(255, 255, 255, 0.08);
        --bs-table-hover-bg: rgba(255, 193, 7, 0.05);
        --bs-table-hover-color: #ffffff;
        margin-bottom: 0;
    }
    .table-luxury-dark thead th {
        background-color: rgba(0, 0, 0, 0.38);
        color: #ffc107;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 700;
        padding: 1rem;
        border-bottom: 1px solid rgba(255, 193, 7, 0.2);
    }
    .table-luxury-dark tbody td {
        padding: 1.05rem 1rem;
        vertical-align: middle;
        font-size: 0.9rem;
    }
    .btn-gold-outline-sm {
        border: 1px solid rgba(255, 193, 7, 0.45);
        color: #ffc107;
        background: rgba(255, 193, 7, 0.08);
        font-weight: 600;
        border-radius: 0.65rem;
        padding: 0.38rem 0.85rem;
        font-size: 0.82rem;
        transition: all 0.2s ease;
    }
    .btn-gold-outline-sm:hover {
        background: #ffc107;
        color: #12141a;
    }
    .modal-luxury-dark .modal-content {
        background: linear-gradient(165deg, #1a1d24 0%, #12141a 100%);
        border: 1px solid rgba(255, 193, 7, 0.32);
        border-radius: 1.2rem;
        color: #f8f9fa;
    }
    .modal-luxury-dark .modal-header {
        border-bottom: 1px solid rgba(255, 193, 7, 0.18);
    }
    .modal-luxury-dark .modal-footer {
        border-top: 1px solid rgba(255, 193, 7, 0.18);
    }
</style>
@endpush

@section('content')
<!-- Header Banner -->
<div class="admin-luxury-banner d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <span class="badge rounded-pill px-3 py-1 mb-2 fw-semibold"
              style="background: rgba(255, 193, 7, 0.15); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.35);">
            <i class="bi bi-shield-check me-1"></i> VALIDASI TRANSAKSI
        </span>
        <h3 class="fw-bold mb-1 text-white">Verifikasi Pembayaran</h3>
        <p class="text-white-50 small mb-0">Periksa kesesuaian nominal & bukti transfer pelanggan sebelum mengonfirmasi jadwal studio.</p>
    </div>

    <form action="{{ route('admin.pembayaran.index') }}" method="GET" class="d-flex align-items-center gap-2">
        <label class="text-white-50 small fw-semibold text-nowrap mb-0">Filter Status:</label>
        <select name="status" class="form-select form-select-sm luxury-select-dark px-3 py-2" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach(['Menunggu verifikasi', 'Disetujui', 'Ditolak'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
    </form>
</div>

<!-- Tabel Verifikasi Pembayaran -->
<div class="luxury-panel-dark">
    <div class="table-responsive">
        <table class="table table-hover table-luxury-dark">
            <thead>
                <tr>
                    <th class="ps-4">Kode Booking</th>
                    <th>Pelanggan & Studio</th>
                    <th>Metode & Nominal</th>
                    <th>Bukti Transfer</th>
                    <th>Status</th>
                    <th class="pe-4">Verifikasi & Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayarans as $bayar)
                    @php
                        $kodeBooking = $bayar->reservasi->kode_booking ?? $bayar->reservasi->kode ?? '-';
                        $namaPelanggan = $bayar->reservasi->user->name ?? '-';
                        $namaStudio = $bayar->reservasi->studio->nama ?? $bayar->reservasi->studio->nama_studio ?? '-';
                        $buktiUrl = asset('storage/' . $bayar->bukti_path);
                        $badge = match($bayar->status) {
                            'Menunggu verifikasi' => 'bg-warning text-dark',
                            'Disetujui' => 'bg-success',
                            'Ditolak' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <tr>
                        <td class="ps-4 fw-bold text-warning font-monospace">{{ $kodeBooking }}</td>
                        <td>
                            <div class="fw-semibold text-white">{{ $namaPelanggan }}</div>
                            <small class="text-white-50">{{ $namaStudio }}</small>
                        </td>
                        <td>
                            <div class="fw-bold text-warning">Rp {{ number_format($bayar->jumlah, 0, ',', '.') }}</div>
                            <small class="text-white-50">{{ $bayar->metode_pembayaran }}</small>
                        </td>
                        <td>
                            <button type="button"
                                    class="btn btn-gold-outline-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalBuktiTransfer"
                                    data-kode="{{ $kodeBooking }}"
                                    data-pelanggan="{{ $namaPelanggan }}"
                                    data-nominal="Rp {{ number_format($bayar->jumlah, 0, ',', '.') }}"
                                    data-img="{{ $buktiUrl }}">
                                <i class="bi bi-image me-1"></i> Lihat Bukti
                            </button>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2 {{ $badge }}">{{ $bayar->status }}</span>
                            @if($bayar->alasan_penolakan)
                                <div class="small text-danger mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $bayar->alasan_penolakan }}
                                </div>
                            @endif
                        </td>
                        <td class="pe-4">
                            <div class="d-flex align-items-center gap-2">
                                @if($bayar->status === 'Menunggu verifikasi')
                                    <div class="d-flex flex-column gap-2" style="min-width: 220px;">
                                        <form action="{{ route('admin.pembayaran.verifikasi', $bayar) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="aksi" value="terima">
                                            <button type="submit" class="btn btn-sm btn-success fw-semibold w-100 rounded-3" onclick="return confirm('Setujui pembayaran ini dan konfirmasi jadwal studio?')">
                                                <i class="bi bi-check-circle me-1"></i> Setujui Pembayaran
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.pembayaran.verifikasi', $bayar) }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            <input type="hidden" name="aksi" value="tolak">
                                            <input type="text" name="alasan_penolakan" class="form-control form-control-sm luxury-input-dark" placeholder="Alasan tolak..." required>
                                            <button type="submit" class="btn btn-sm btn-danger fw-semibold rounded-3 px-3">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-white-50 small"><i class="bi bi-check2-all text-warning me-1"></i>Selesai diproses</span>
                                @endif

                                <form action="{{ route('admin.pembayaran.destroy', $bayar) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data pembayaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Pembayaran">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-white-50">
                            <i class="bi bi-receipt-cutoff fs-1 d-block mb-2 text-warning"></i>
                            Belum ada data pembayaran masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $pembayarans->links() }}
</div>

<!-- Modal Pratinjau Bukti Transfer -->
<div class="modal fade modal-luxury-dark" id="modalBuktiTransfer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-0">
                        <i class="bi bi-receipt text-warning me-2"></i>Bukti Transfer <span id="modalKodeBooking" class="text-warning font-monospace"></span>
                    </h5>
                    <small class="text-white-50" id="modalInfoPelanggan"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center p-4 bg-black bg-opacity-50">
                <img id="modalGambarBukti" src="" alt="Bukti Transfer" class="img-fluid rounded-3 border border-warning border-opacity-25" style="max-height: 70vh;">
            </div>
            <div class="modal-footer justify-content-between">
                <a id="modalLinkTabBaru" href="#" target="_blank" class="btn btn-gold-outline-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka Ukuran Penuh
                </a>
                <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalBukti = document.getElementById('modalBuktiTransfer');
        if (modalBukti) {
            modalBukti.addEventListener('show.bs.modal', function (event) {
                const btn = event.relatedTarget;
                const kode = btn.getAttribute('data-kode');
                const pelanggan = btn.getAttribute('data-pelanggan');
                const nominal = btn.getAttribute('data-nominal');
                const imgUrl = btn.getAttribute('data-img');

                document.getElementById('modalKodeBooking').textContent = '#' + kode;
                document.getElementById('modalInfoPelanggan').textContent = pelanggan + ' • Nominal Transfer: ' + nominal;
                document.getElementById('modalGambarBukti').src = imgUrl;
                document.getElementById('modalLinkTabBaru').href = imgUrl;
            });
        }
    });
</script>
@endsection