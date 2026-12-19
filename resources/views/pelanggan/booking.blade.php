@extends('layouts.app')

@section('title', 'Booking ' . ($studio->nama ?? $studio->nama_studio) . ' - Studio Musik Positif')

@push('styles')
<style>
    .slot-grid-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 1rem 1.1rem;
    }
    .slot-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(84px, 1fr));
        gap: 0.5rem;
    }
    .hour-chip {
        position: relative;
        overflow: hidden;
        border-radius: 8px;
        padding: 0.5rem;
        font-size: 0.82rem;
        font-weight: 600;
        text-align: center;
        transition:
            transform 0.16s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.18s ease,
            background-color 0.15s ease,
            border-color 0.15s ease,
            color 0.15s ease;
        user-select: none;
    }
    .hour-chip.available {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #1e293b;
        cursor: pointer;
    }
    .hour-chip.available:hover {
        border-color: var(--app-accent);
        background: var(--app-accent-soft);
        color: var(--app-accent);
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(42, 97, 104, 0.14);
    }
    .hour-chip.selected {
        background: linear-gradient(135deg, #2d6a72 0%, #23535a 100%) !important;
        border: 1px solid var(--app-accent) !important;
        color: #ffffff !important;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(42, 97, 104, 0.28);
    }
    .hour-chip.selected:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 16px rgba(42, 97, 104, 0.35);
    }
    .hour-chip.available:active, .hour-chip.selected:active {
        transform: scale(0.95) !important;
    }
    .hour-chip.booked {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        cursor: not-allowed;
        opacity: 0.85;
    }
    .hour-chip.past {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #94a3b8;
        cursor: not-allowed;
        opacity: 0.85;
    }
    .readonly-info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #1e293b;
        border-radius: 8px;
        height: 38px;
        padding: 0.375rem 0.75rem;
        font-size: 0.92rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .summary-sticky {
        position: sticky;
        top: 1.5rem;
    }
    .summary-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.55rem 0;
        border-bottom: 1px dashed #e2e8f0;
        font-size: 0.9rem;
    }
    .summary-line:last-child {
        border-bottom: none;
    }
</style>
@endpush

@section('content')
@php
    $namaStudio = $studio->nama ?? $studio->nama_studio;
    $fotoUtama = $studio->fotos->firstWhere('is_utama', true) ?? $studio->fotos->first();
    $fotoPath = $fotoUtama ? ($fotoUtama->path_foto ?? $fotoUtama->path) : null;
    $tanggalAktif = old('tanggal', $tanggal ?? request('tanggal', now()->toDateString()));
    $isHariIni = $tanggalAktif === now()->toDateString();
    $nowMenit = ($isHariIni ? ((now()->hour * 60) + now()->minute) : -1);

    $bookedSlotsJson = ($jadwalTerisi ?? collect())->map(function ($item) {
        return [
            'mulai' => substr($item->jam_mulai, 0, 5),
            'selesai' => substr($item->jam_selesai, 0, 5),
            'status' => $item->status,
        ];
    })->values();
@endphp

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-dark fw-semibold">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('katalog') }}" class="text-decoration-none text-dark fw-semibold">Katalog</a></li>
        <li class="breadcrumb-item"><a href="{{ route('studio.detail', $studio) }}" class="text-decoration-none text-dark fw-semibold">{{ $namaStudio }}</a></li>
        <li class="breadcrumb-item active text-muted">Reservasi Studio</li>
    </ol>
</nav>

@if(session('error'))
    <div class="alert alert-danger border-0 shadow rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-exclamation-octagon-fill fs-5"></i>
        <div><strong>Jadwal Tidak Tersedia:</strong> {{ session('error') }}</div>
    </div>
@endif

<div class="row g-4">
    <!-- Kolom Kiri: Form Reservasi -->
    <div class="col-lg-8">
        <div class="surface-card overflow-hidden">
            <div class="p-4 border-bottom bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h4 class="mb-0 fw-bold text-dark">Atur Jadwal Latihan</h4>
                    <p class="text-muted small mb-0">{{ $namaStudio }}</p>
                </div>
                <span class="badge bg-white text-dark border px-3 py-2 small fw-medium">
                    <i class="bi bi-clock me-1 text-secondary"></i> Operasional: 09:00 &ndash; 22:00
                </span>
            </div>

            <div class="p-4">
                <!-- Peta Ketersediaan Jam Visual -->
                <div class="slot-grid-box mb-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <span class="small fw-bold text-dark">
                            <i class="bi bi-calendar3 me-1 text-secondary"></i>
                            Ketersediaan Jam &mdash; {{ \Carbon\Carbon::parse($tanggalAktif)->translatedFormat('d F Y') }}
                        </span>
                        <div class="d-flex align-items-center flex-wrap gap-3 small text-muted">
                            <span><i class="bi bi-square-fill me-1" style="color: var(--app-accent);"></i> Dipilih</span>
                            <span><i class="bi bi-square border me-1"></i> Kosong</span>
                            <span class="text-danger"><i class="bi bi-lock-fill me-1"></i> Terisi</span>
                            @if($isHariIni)
                                <span class="text-secondary"><i class="bi bi-clock-history me-1"></i> Lewat</span>
                            @endif
                        </div>
                    </div>

                    <div class="slot-grid" id="visualSlotGrid">
                        @for($hour = 9; $hour <= 21; $hour++)
                            @php
                                $jamStr = str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00';
                            @endphp
                            <div class="hour-chip available" data-hour="{{ $jamStr }}" onclick="pilihJamDariGrid('{{ $jamStr }}')">
                                <div>{{ $jamStr }}</div>
                                <div class="slot-sublabel" style="font-size: 0.68rem; font-weight: 500; opacity: 0.8;">Tersedia</div>
                            </div>
                        @endfor
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2 pt-1">
                        <span class="small text-muted" style="font-size: 0.78rem;">
                            Klik slot jam di atas untuk memilih jadwal otomatis, atau klik lagi jam terpilih untuk membatalkan.
                        </span>
                        <button type="button" id="btnResetJam" onclick="clearJamSelection()" class="btn btn-link btn-sm p-0 text-decoration-none text-danger small d-none">
                            <i class="bi bi-x-circle me-1"></i>Batalkan Pilihan Jam
                        </button>
                    </div>
                </div>

                <!-- Alert Bentrok Real-time -->
                <div id="alertBentrokRealtime" class="alert alert-danger d-none align-items-center gap-2 mb-4">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div class="small" id="teksBentrokRealtime"></div>
                </div>

                <form action="{{ route('booking.store', $studio) }}" method="POST" id="formBooking">
                    @csrf
                    <input type="hidden" name="jam_mulai" id="jam_mulai" value="{{ $jamMulaiDefault ?? old('jam_mulai', '09:00') }}">
                    <input type="hidden" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai', '') }}">
                    <input type="hidden" name="durasi_jam" id="durasi_jam" value="{{ old('durasi_jam', 1) }}">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="tanggal" class="form-label fw-semibold small text-dark">Tanggal Main</label>
                            <input type="date"
                                   name="tanggal"
                                   id="tanggal"
                                   class="form-control @error('tanggal') is-invalid @enderror"
                                   value="{{ $tanggalAktif }}"
                                   min="{{ now()->toDateString() }}"
                                   required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Jam Mulai</label>
                            <div class="readonly-info-box">
                                <span id="displayJamMulai">09:00</span>
                                <i class="bi bi-clock text-secondary"></i>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small text-dark">Jam Selesai &amp; Durasi</label>
                            <div class="readonly-info-box">
                                <span id="displayJamSelesai">10:00 (1 Jam)</span>
                                <i class="bi bi-hourglass-split text-secondary"></i>
                            </div>
                        </div>

                        @if(isset($layananTambahans) && $layananTambahans->isNotEmpty())
                            <div class="col-12 mt-3">
                                <label class="form-label fw-semibold small text-dark d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-sliders me-1" style="color: var(--app-accent);"></i> Sewa Alat &amp; Layanan Tambahan (Opsional)</span>
                                    <span class="text-muted fw-normal" style="font-size: 0.76rem;">Klik untuk memilih</span>
                                </label>
                                <div class="row g-2">
                                    @foreach($layananTambahans as $layanan)
                                        @php
                                            $checkedAddon = in_array($layanan->id, array_map('intval', old('layanan_ids', [])));
                                        @endphp
                                        <div class="col-md-6">
                                            <label class="d-flex align-items-start gap-2 p-3 rounded-3 border bg-light bg-opacity-50 h-100" style="cursor: pointer;" for="addon_{{ $layanan->id }}">
                                                <input class="form-check-input addon-checkbox mt-1 flex-shrink-0"
                                                       type="checkbox"
                                                       name="layanan_ids[]"
                                                       id="addon_{{ $layanan->id }}"
                                                       value="{{ $layanan->id }}"
                                                       data-harga="{{ (int) $layanan->harga }}"
                                                       data-satuan="{{ $layanan->satuan }}"
                                                       {{ $checkedAddon ? 'checked' : '' }}
                                                       onchange="hitungTotal()">
                                                <span class="d-flex flex-column flex-grow-1">
                                                    <span class="fw-semibold text-dark small">{{ $layanan->nama }}</span>
                                                    @if($layanan->deskripsi)
                                                        <span class="text-muted" style="font-size: 0.75rem;">{{ $layanan->deskripsi }}</span>
                                                    @endif
                                                    <span class="fw-bold mt-1" style="color: var(--app-accent); font-size: 0.8rem;">
                                                        + Rp {{ number_format($layanan->harga, 0, ',', '.') }} <span class="text-muted fw-normal">/ {{ $layanan->satuan }}</span>
                                                    </span>
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="col-12 mt-3">
                            <button type="button"
                                    class="btn btn-link p-0 text-decoration-none small fw-semibold"
                                    style="color: var(--app-accent);"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#voucherCollapse"
                                    aria-expanded="{{ old('kode_promo') ? 'true' : 'false' }}"
                                    aria-controls="voucherCollapse">
                                <i class="bi bi-ticket-perforated me-1"></i>Punya kode voucher / promo?
                            </button>
                            <div class="collapse {{ old('kode_promo') ? 'show' : '' }} mt-2" id="voucherCollapse">
                                <label for="kode_promo" class="form-label fw-semibold small text-dark">
                                    Kode Voucher / Promo (Opsional)
                                </label>
                                <div class="input-group">
                                    <input type="text"
                                           name="kode_promo"
                                           id="kode_promo"
                                           class="form-control text-uppercase"
                                           placeholder="Masukkan kode voucher"
                                           value="{{ old('kode_promo') }}">
                                    <button type="button" id="btnCekPromo" class="btn btn-outline-brand">
                                        Gunakan Promo
                                    </button>
                                </div>
                                <div id="promoFeedback" class="small mt-2"></div>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <label for="catatan" class="form-label fw-semibold small text-dark">Catatan Tambahan (Opsional)</label>
                            <textarea name="catatan"
                                      id="catatan"
                                      rows="3"
                                      class="form-control @error('catatan') is-invalid @enderror"
                                      placeholder="Contoh: Request tambahan mic vocal, stand keyboard, atau setting amplifier...">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <a href="{{ route('studio.detail', $studio) }}" class="btn btn-outline-secondary rounded-2 px-4 py-2">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" id="btnSubmitBooking" class="btn btn-brand px-4 py-2">
                            <i class="bi bi-check2-circle me-1"></i> Konfirmasi Reservasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Kartu Ringkasan Biaya -->
    <div class="col-lg-4">
        <div class="surface-card summary-sticky overflow-hidden">
            @if($fotoPath)
                <div class="position-relative bg-light">
                    <img src="{{ asset('storage/' . $fotoPath) }}"
                         class="w-100" style="height: 185px; object-fit: cover;" alt="{{ $namaStudio }}">
                    <span class="badge bg-white text-dark border position-absolute bottom-0 start-0 m-3 px-3 py-2">
                        <i class="bi bi-people me-1"></i> Kapasitas {{ $studio->kapasitas }} Orang
                    </span>
                </div>
            @else
                <div class="p-4 text-center border-bottom bg-light">
                    <div class="d-inline-flex mb-2">
                        @include('partials.brand-logo', ['size' => 56])
                    </div>
                    <div class="fw-bold text-dark fs-6">{{ $namaStudio }}</div>
                    <div class="text-muted small mb-2">Studio Musik Positif</div>
                    <span class="badge bg-white text-dark border px-3 py-2 fw-medium">
                        <i class="bi bi-people me-1"></i> Kapasitas {{ $studio->kapasitas }} Orang
                    </span>
                </div>
            @endif

            <div class="p-4">
                @if($fotoPath)
                    <h5 class="fw-bold text-dark mb-1">{{ $namaStudio }}</h5>
                @endif
                <p class="text-muted small mb-3 {{ $fotoPath ? '' : 'fw-semibold text-dark' }}">Ringkasan biaya sesi latihan</p>

                <div class="mb-3">
                    <div class="summary-line">
                        <span class="text-muted">Tanggal</span>
                        <span class="fw-semibold text-dark" id="labelTanggal">{{ \Carbon\Carbon::parse($tanggalAktif)->format('d M Y') }}</span>
                    </div>
                    <div class="summary-line">
                        <span class="text-muted">Waktu Sesi</span>
                        <span class="fw-semibold" style="color: var(--app-accent);" id="labelWaktu">09:00 - 10:00</span>
                    </div>
                    <div class="summary-line">
                        <span class="text-muted">Tarif per Jam</span>
                        <span class="fw-semibold text-dark">Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-line">
                        <span class="text-muted">Durasi Sewa</span>
                        <span class="fw-semibold text-dark" id="labelDurasi">1 Jam</span>
                    </div>
                    <div class="summary-line d-none" id="summaryAddonRow">
                        <span class="text-muted">Sewa Alat / Add-On</span>
                        <span class="fw-semibold text-dark" id="labelAddon">Rp 0</span>
                    </div>
                    <div class="summary-line">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold text-dark" id="labelSubtotal">Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-line d-none" id="summaryDiskonRow">
                        <span class="text-muted">Diskon Promo</span>
                        <span class="fw-bold text-success" id="labelDiskon">- Rp 0</span>
                    </div>
                </div>

                <div class="p-3 rounded-3 bg-light border mb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Total Pembayaran</div>
                        <div class="text-muted" style="font-size: 0.76rem;">Termasuk fasilitas studio</div>
                    </div>
                    <span class="fs-4 fw-bold" style="color: var(--app-accent);" id="labelTotal">Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}</span>
                </div>

                <div class="small text-muted d-flex align-items-start gap-2 p-2 rounded-2 bg-light border">
                    <i class="bi bi-info-circle text-secondary mt-1"></i>
                    <span>Selesaikan pembayaran dalam <strong>5 menit</strong> setelah konfirmasi agar jadwal tidak terlepas otomatis.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const hargaPerJam = {{ (int) $studio->harga_per_jam }};
    const bookedSlots = @json($bookedSlotsJson);
    const jamBukaMenit = 9 * 60;
    const jamTutupMenit = 22 * 60;
    const isHariIni = {{ $isHariIni ? 'true' : 'false' }};
    const nowMenit = {{ $nowMenit }};
    let diskonAktif = 0;

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function timeToMinutes(timeStr) {
        const [h, m] = timeStr.split(':').map(Number);
        return (h * 60) + (m || 0);
    }

    function minutesToTime(totalMenit) {
        const h = Math.floor(totalMenit / 60) % 24;
        const m = totalMenit % 60;
        return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
    }

    function isHourPast(hourStr) {
        if (!isHariIni) return false;
        return timeToMinutes(hourStr) <= nowMenit;
    }

    function isHourBooked(hourStr) {
        const startMin = timeToMinutes(hourStr);
        const endMin = startMin + 60;
        for (const slot of bookedSlots) {
            const bookedStart = timeToMinutes(slot.mulai);
            const bookedEnd = timeToMinutes(slot.selesai);
            if (startMin < bookedEnd && endMin > bookedStart) {
                return slot;
            }
        }
        return null;
    }

    function isHourUnavailable(hourStr) {
        return isHourPast(hourStr) || Boolean(isHourBooked(hourStr));
    }

    function rangeConflictMessage(startMin, endMin) {
        if (isHariIni && startMin <= nowMenit) {
            return 'Jam mulai pada tanggal hari ini sudah terlewat. Silakan pilih jam yang masih akan datang.';
        }
        if (endMin <= startMin || startMin < jamBukaMenit || endMin > jamTutupMenit) {
            return 'Rentang jam harus berada dalam jam operasional studio (09:00 – 22:00).';
        }
        for (const slot of bookedSlots) {
            const bookedStart = timeToMinutes(slot.mulai);
            const bookedEnd = timeToMinutes(slot.selesai);
            if (startMin < bookedEnd && endMin > bookedStart) {
                return `Jadwal bentrok dengan pesanan lain pada pukul ${slot.mulai} – ${slot.selesai}.`;
            }
        }
        return null;
    }

    function getMaxDurasiTersedia(jamMulaiStr) {
        const startMin = timeToMinutes(jamMulaiStr);
        let maxJam = 0;

        for (let i = 0; i < 13; i++) {
            const cekStart = startMin + (i * 60);
            const cekEnd = cekStart + 60;
            if (cekEnd > jamTutupMenit) break;
            if (isHariIni && cekStart <= nowMenit) break;

            let tabrakan = false;
            for (const slot of bookedSlots) {
                const bookedStart = timeToMinutes(slot.mulai);
                const bookedEnd = timeToMinutes(slot.selesai);
                if (cekStart < bookedEnd && cekEnd > bookedStart) {
                    tabrakan = true;
                    break;
                }
            }
            if (tabrakan) break;
            maxJam++;
        }
        return maxJam;
    }

    function setRangeSelection(jamMulaiVal, jamSelesaiVal) {
        const inputMulai = document.getElementById('jam_mulai');
        const inputSelesai = document.getElementById('jam_selesai');
        const inputDurasi = document.getElementById('durasi_jam');

        inputMulai.value = jamMulaiVal || '';
        inputSelesai.value = jamSelesaiVal || '';

        if (jamMulaiVal && jamSelesaiVal) {
            const durasi = Math.max(1, Math.round((timeToMinutes(jamSelesaiVal) - timeToMinutes(jamMulaiVal)) / 60));
            inputDurasi.value = durasi;
        } else {
            inputDurasi.value = 0;
        }
    }

    function clearJamSelection() {
        setRangeSelection('', '');
        hitungTotal();
    }

    function renderGridSlots() {
        const jamMulaiVal = document.getElementById('jam_mulai').value;
        const durasi = parseInt(document.getElementById('durasi_jam').value) || 0;
        const hasSelection = Boolean(jamMulaiVal && durasi > 0);
        const selStart = hasSelection ? timeToMinutes(jamMulaiVal) : -1;
        const selEnd = hasSelection ? selStart + (durasi * 60) : -1;

        document.querySelectorAll('.hour-chip').forEach(chip => {
            const hourStr = chip.dataset.hour;
            const hStart = timeToMinutes(hourStr);
            const hEnd = hStart + 60;
            const sublabel = chip.querySelector('.slot-sublabel');
            const bookedInfo = isHourBooked(hourStr);
            const pastInfo = isHourPast(hourStr);

            chip.classList.remove('booked', 'past', 'selected', 'available');

            if (bookedInfo) {
                chip.classList.add('booked');
                sublabel.innerText = 'Terisi';
            } else if (pastInfo) {
                chip.classList.add('past');
                sublabel.innerText = 'Lewat';
            } else if (hasSelection && hStart >= selStart && hEnd <= selEnd) {
                chip.classList.add('selected');
                sublabel.innerText = 'Dipilih';
            } else {
                chip.classList.add('available');
                sublabel.innerText = 'Tersedia';
            }
        });
    }

    function pilihJamDariGrid(hourStr) {
        if (isHourUnavailable(hourStr)) return;

        const inputMulai = document.getElementById('jam_mulai');
        const inputSelesai = document.getElementById('jam_selesai');
        const clickedMin = timeToMinutes(hourStr);

        // Jika belum ada jam yang dipilih, langsung pilih slot yang diklik (1 jam)
        if (!inputMulai.value || !inputSelesai.value) {
            setRangeSelection(hourStr, minutesToTime(clickedMin + 60));
            hitungTotal();
            return;
        }

        const currentStart = timeToMinutes(inputMulai.value);
        const currentEnd = timeToMinutes(inputSelesai.value);
        const durasiSaatIni = Math.round((currentEnd - currentStart) / 60);

        // Jika klik slot yang sedang terpilih:
        if (clickedMin >= currentStart && clickedMin < currentEnd) {
            // Hanya 1 slot terpilih -> 1 klik pada jam yang sama langsung batalkan pilihan
            if (durasiSaatIni <= 1) {
                clearJamSelection();
                return;
            }
            // Lebih dari 1 slot: klik slot terakhir mengurangi 1 jam, klik slot awal menggeser mulai +1 jam
            if (clickedMin === currentEnd - 60) {
                setRangeSelection(inputMulai.value, minutesToTime(clickedMin));
                hitungTotal();
                return;
            }
            if (clickedMin === currentStart) {
                setRangeSelection(minutesToTime(currentStart + 60), inputSelesai.value);
                hitungTotal();
                return;
            }
            clearJamSelection();
            return;
        }

        // Jika klik jam setelah jam mulai saat ini dan seluruh rentangnya kosong, perpanjang durasi
        if (clickedMin > currentStart) {
            const targetEndMin = clickedMin + 60;
            if (!rangeConflictMessage(currentStart, targetEndMin)) {
                setRangeSelection(inputMulai.value, minutesToTime(targetEndMin));
                hitungTotal();
                return;
            }
        }

        // Klik jam baru di luar rentang: mulai dari jam tersebut (1 jam)
        setRangeSelection(hourStr, minutesToTime(clickedMin + 60));
        hitungTotal();
    }

    function hitungBiayaTambahan(durasi) {
        let totalAddon = 0;
        document.querySelectorAll('.addon-checkbox:checked').forEach(cb => {
            const harga = parseInt(cb.dataset.harga) || 0;
            const satuan = cb.dataset.satuan || 'Per Sesi';
            const qty = satuan === 'Per Jam' ? Math.max(1, durasi) : 1;
            totalAddon += harga * qty;
        });
        return totalAddon;
    }

    function hitungTotal() {
        const inputMulai = document.getElementById('jam_mulai');
        const inputSelesai = document.getElementById('jam_selesai');
        const inputDurasi = document.getElementById('durasi_jam');
        const btnResetJam = document.getElementById('btnResetJam');
        const alertBox = document.getElementById('alertBentrokRealtime');
        const alertTeks = document.getElementById('teksBentrokRealtime');
        const btnSubmit = document.getElementById('btnSubmitBooking');
        const anyFreeSlot = Array.from(document.querySelectorAll('.hour-chip')).some(c => !isHourUnavailable(c.dataset.hour));

        if (!inputMulai.value || !inputSelesai.value) {
            inputDurasi.value = 0;
            document.getElementById('displayJamMulai').innerText = 'Belum dipilih';
            document.getElementById('displayJamSelesai').innerText = 'Belum dipilih';
            document.getElementById('labelWaktu').innerText = 'Belum dipilih';
            document.getElementById('labelDurasi').innerText = '0 Jam';
            document.getElementById('labelAddon').innerText = formatRupiah(0);
            document.getElementById('summaryAddonRow').classList.add('d-none');
            document.getElementById('labelSubtotal').innerText = formatRupiah(0);
            document.getElementById('labelDiskon').innerText = '- ' + formatRupiah(0);
            document.getElementById('summaryDiskonRow').classList.add('d-none');
            document.getElementById('labelTotal').innerText = formatRupiah(0);
            if (btnResetJam) btnResetJam.classList.add('d-none');

            renderGridSlots();

            if (!anyFreeSlot) {
                alertBox.classList.remove('d-none');
                alertBox.classList.add('d-flex');
                alertTeks.innerText = 'Semua jam operasional pada tanggal ini sudah terlewati atau penuh terisi. Silakan pilih tanggal lain.';
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<i class="bi bi-lock-fill me-1"></i> Jadwal Tidak Tersedia';
            } else {
                alertBox.classList.add('d-none');
                alertBox.classList.remove('d-flex');
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<i class="bi bi-clock me-1"></i> Pilih Jam Terlebih Dahulu';
            }
            return;
        }

        const jamMulaiVal = inputMulai.value;
        const jamSelesaiStr = inputSelesai.value;
        const startMin = timeToMinutes(jamMulaiVal);
        const endMin = timeToMinutes(jamSelesaiStr);
        const durasi = Math.max(1, Math.round((endMin - startMin) / 60));
        inputDurasi.value = durasi;

        // Perbarui tampilan otomatis Jam Mulai, Jam Selesai & ringkasan kanan
        document.getElementById('displayJamMulai').innerText = jamMulaiVal;
        document.getElementById('displayJamSelesai').innerText = `${jamSelesaiStr} (${durasi} Jam)`;
        if (btnResetJam) btnResetJam.classList.remove('d-none');

        const biayaTambahan = hitungBiayaTambahan(durasi);
        const subtotal = (hargaPerJam * durasi) + biayaTambahan;
        const diskonFinal = Math.min(diskonAktif, subtotal);
        const total = subtotal - diskonFinal;

        document.getElementById('labelWaktu').innerText = `${jamMulaiVal} - ${jamSelesaiStr}`;
        document.getElementById('labelDurasi').innerText = `${durasi} Jam`;
        document.getElementById('labelAddon').innerText = '+ ' + formatRupiah(biayaTambahan);
        document.getElementById('summaryAddonRow').classList.toggle('d-none', biayaTambahan <= 0);
        document.getElementById('labelSubtotal').innerText = formatRupiah(subtotal);
        document.getElementById('labelDiskon').innerText = '- ' + formatRupiah(diskonFinal);
        document.getElementById('summaryDiskonRow').classList.toggle('d-none', diskonFinal <= 0);
        document.getElementById('labelTotal').innerText = formatRupiah(total);

        renderGridSlots();

        // Validasi konflik & status tombol submit
        const conflict = rangeConflictMessage(startMin, endMin);

        if (!anyFreeSlot) {
            alertBox.classList.remove('d-none');
            alertBox.classList.add('d-flex');
            alertTeks.innerText = 'Semua jam operasional pada tanggal ini sudah terlewati atau penuh terisi. Silakan pilih tanggal lain.';
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="bi bi-lock-fill me-1"></i> Jadwal Tidak Tersedia';
        } else if (conflict) {
            alertBox.classList.remove('d-none');
            alertBox.classList.add('d-flex');
            alertTeks.innerText = conflict;
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="bi bi-lock-fill me-1"></i> Jadwal Bentrok';
        } else {
            alertBox.classList.add('d-none');
            alertBox.classList.remove('d-flex');
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Konfirmasi Reservasi';
        }
    }

    document.getElementById('tanggal').addEventListener('change', function () {
        if (this.value) {
            window.location.href = "{{ route('booking.create', $studio) }}?tanggal=" + encodeURIComponent(this.value);
        }
    });

    document.getElementById('btnCekPromo').addEventListener('click', function () {
        const kode = document.getElementById('kode_promo').value.trim();
        const durasi = parseInt(document.getElementById('durasi_jam').value) || 0;
        const subtotal = (hargaPerJam * durasi) + hitungBiayaTambahan(durasi);
        const feedback = document.getElementById('promoFeedback');

        if (!durasi) {
            feedback.innerHTML = '<span class="text-warning"><i class="bi bi-exclamation-circle me-1"></i>Pilih jam bermain terlebih dahulu sebelum mengecek promo.</span>';
            return;
        }

        if (!kode) {
            feedback.innerHTML = '<span class="text-warning"><i class="bi bi-exclamation-circle me-1"></i>Masukkan kode promo terlebih dahulu.</span>';
            return;
        }

        fetch("{{ route('promo.cek') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ kode: kode, subtotal: subtotal })
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            if (ok && data.valid) {
                diskonAktif = data.diskon;
                feedback.innerHTML = '<span class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>' + data.message + '</span>';
            } else {
                diskonAktif = 0;
                feedback.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i>' + (data.message || 'Kode promo tidak valid.') + '</span>';
            }
            hitungTotal();
        })
        .catch(() => {
            feedback.innerHTML = '<span class="text-danger">Terjadi kesalahan saat memeriksa promo.</span>';
        });
    });

    // Inisialisasi: otomatis pilih jam pertama yang tersedia jika default tidak tersedia
    const firstFree = Array.from(document.querySelectorAll('.hour-chip')).find(c => !isHourUnavailable(c.dataset.hour));
    const inputMulaiInit = document.getElementById('jam_mulai');
    const inputSelesaiInit = document.getElementById('jam_selesai');
    if (isHourUnavailable(inputMulaiInit.value)) {
        if (firstFree) {
            const firstMin = timeToMinutes(firstFree.dataset.hour);
            setRangeSelection(firstFree.dataset.hour, minutesToTime(firstMin + 60));
        } else {
            setRangeSelection('', '');
        }
    } else if (inputMulaiInit.value && !inputSelesaiInit.value) {
        const initMin = timeToMinutes(inputMulaiInit.value);
        const initDur = parseInt(document.getElementById('durasi_jam').value) || 1;
        setRangeSelection(inputMulaiInit.value, minutesToTime(initMin + (initDur * 60)));
    }
    hitungTotal();
</script>
@endpush