@php
    $size = $size ?? 32;
@endphp
<img src="{{ asset('images/logo-studio.jpg') }}"
     alt="Logo Studio Musik Positif"
     width="{{ $size }}"
     height="{{ $size }}"
     class="brand-emblem flex-shrink-0 rounded-circle"
     style="object-fit: cover;">
