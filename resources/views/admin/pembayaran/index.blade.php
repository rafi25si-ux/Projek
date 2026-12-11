@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran - Admin')
@section('page_title', 'Verifikasi Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Verifikasi Pembayaran</h4>
        <p class="text-muted small mb-0">Periksa kesesuaian nominal dan bukti transfer pelanggan sebelum mengonfirmasi jadwal.</p>
    </div>

    <form action="{{ route('admin.pembayaran.index') }}" method="GET" class="d-flex align-items-center gap-2">
        <label class="text-muted small fw-semibold text-nowrap mb-0">Filter Status:</label>
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach(['Menunggu verifikasi', 'Disetujui', 'Ditolak'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-admin mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Kode Booking</th>
                    <th>Pelanggan &amp; Studio</th>
                    <th>Metode &amp; Nominal</th>
                    <th>Bukti Transfer</th>
                    <th>Status</th>
                    <th class="pe-4">Verifikasi &amp; Aksi</th>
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
                        <td class="ps-4 fw-bold text-dark font-monospace">{{ $kodeBooking }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $namaPelanggan }}</div>
                            <small class="text-muted">{{ $namaStudio }}</small>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">Rp {{ number_format($bayar->jumlah, 0, ',', '.') }}</div>
                            <small class="text-muted">{{ $bayar->metode_pembayaran }}</small>
                        </td>
                        <td>
                            <button type="button"
                                    class="btn btn-sm btn-outline-secondary rounded-2"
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
                            <span class="badge px-3 py-2 {{ $badge }}">{{ $bayar->status }}</span>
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
                                            <button type="submit" class="btn btn-sm btn-success fw-semibold w-100 rounded-2" onclick="return confirm('Setujui pembayaran ini dan konfirmasi jadwal studio?')">
                                                <i class="bi bi-check-circle me-1"></i> Setujui Pembayaran
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.pembayaran.verifikasi', $bayar) }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            <input type="hidden" name="aksi" value="tolak">
                                            <input type="text" name="alasan_penolakan" class="form-control form-control-sm" placeholder="Alasan tolak..." required>
                                            <button type="submit" class="btn btn-sm btn-danger fw-semibold rounded-2 px-3">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small"><i class="bi bi-check2-all text-success me-1"></i>Selesai diproses</span>
                                @endif

                                <form action="{{ route('admin.pembayaran.destroy', $bayar) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data pembayaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" title="Hapus Pembayaran">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            Belum ada data pembayaran masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($pembayarans->hasPages())
    <div class="mt-4 d-flex justify-content-center">{{ $pembayarans->links() }}</div>
@endif

<!-- Modal Pratinjau Bukti Transfer -->
<div class="modal fade" id="modalBuktiTransfer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-dark mb-0">
                        Bukti Transfer <span id="modalKodeBooking" class="font-monospace" style="color: var(--app-accent);"></span>
                    </h5>
                    <small class="text-muted" id="modalInfoPelanggan"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center p-4 bg-light">
                <img id="modalGambarBukti" src="" alt="Bukti Transfer" class="img-fluid rounded-2 border" style="max-height: 70vh;">
            </div>
            <div class="modal-footer justify-content-between">
                <a id="modalLinkTabBaru" href="#" target="_blank" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka Ukuran Penuh
                </a>
                <button type="button" class="btn btn-secondary rounded-2 px-4" data-bs-dismiss="modal">Tutup</button>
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
