@php
    $darkMode = $dark ?? false;
    $labelClass = $darkMode ? 'text-white-50' : 'text-dark';
    $textareaClass = $darkMode
        ? 'form-control bg-dark text-white border-secondary'
        : 'form-control border-secondary border-opacity-25';
    $selectedRating = (int) old('rating', 5);
    $ratingLabels = [
        1 => 'Buruk',
        2 => 'Kurang',
        3 => 'Cukup',
        4 => 'Puas',
        5 => 'Sangat Puas',
    ];
@endphp

<form action="{{ route('ulasan.store', $reservasi) }}" method="POST" class="star-rating-form">
    @csrf
    <input type="hidden" name="rating" value="{{ $selectedRating }}" class="star-rating-input">

    <div class="mb-3">
        <label class="form-label fw-semibold small {{ $labelClass }} d-block mb-2">Pilih Rating Bintang</label>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="d-inline-flex align-items-center gap-1 star-rating-group" role="radiogroup" aria-label="Rating Studio">
                @for($star = 1; $star <= 5; $star++)
                    <button type="button"
                            class="btn btn-link p-0 border-0 text-decoration-none star-btn"
                            data-value="{{ $star }}"
                            aria-label="{{ $star }} Bintang"
                            style="font-size: 1.55rem; line-height: 1; transition: transform 0.15s ease;">
                        <i class="bi {{ $star <= $selectedRating ? 'bi-star-fill text-warning' : 'bi-star text-secondary' }}"></i>
                    </button>
                @endfor
            </div>
            <span class="badge bg-warning text-dark fw-semibold px-3 py-1 rounded-pill star-rating-label">
                {{ $selectedRating }}/5 &ndash; {{ $ratingLabels[$selectedRating] ?? 'Sangat Puas' }}
            </span>
        </div>
        @error('rating')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold small {{ $labelClass }}">Komentar Ulasan</label>
        <textarea name="komentar"
                  rows="3"
                  class="{{ $textareaClass }} @error('komentar') is-invalid @enderror"
                  required
                  placeholder="Bagaimana kualitas suara, peralatan, kenyamanan ruangan, dan pelayanan studio?">{{ old('komentar') }}</textarea>
        @error('komentar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-detail-gold px-4">
        <i class="bi bi-send-fill me-1"></i> Kirim Ulasan & Rating
    </button>
</form>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels = { 1: 'Buruk', 2: 'Kurang', 3: 'Cukup', 4: 'Puas', 5: 'Sangat Puas' };

    document.querySelectorAll('.star-rating-form').forEach(function (form) {
        const input = form.querySelector('.star-rating-input');
        const buttons = form.querySelectorAll('.star-btn');
        const labelEl = form.querySelector('.star-rating-label');

        function renderStars(val) {
            buttons.forEach(function (btn) {
                const starVal = parseInt(btn.dataset.value, 10);
                const icon = btn.querySelector('i');
                if (starVal <= val) {
                    icon.classList.remove('bi-star', 'text-secondary');
                    icon.classList.add('bi-star-fill', 'text-warning');
                } else {
                    icon.classList.remove('bi-star-fill', 'text-warning');
                    icon.classList.add('bi-star', 'text-secondary');
                }
            });
            if (labelEl) {
                labelEl.textContent = val + '/5 – ' + (labels[val] || '');
            }
        }

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const val = parseInt(this.dataset.value, 10);
                input.value = val;
                renderStars(val);
            });
            btn.addEventListener('mouseenter', function () {
                renderStars(parseInt(this.dataset.value, 10));
            });
            btn.addEventListener('mouseleave', function () {
                renderStars(parseInt(input.value, 10) || 5);
            });
        });
    });
});
</script>
@endpush
@endonce
