{{-- Bar judul halaman di mobile. Isi tambahan (pencarian, filter) lewat slot. --}}
@props(['title', 'back' => null])

<header class="page-header">
    <div class="page-header-title">
        @if ($back)
            <a href="{{ $back }}" class="back-button" aria-label="Kembali">
                <i class="ph ph-caret-left" aria-hidden="true"></i>
            </a>
        @endif
        <h1 class="h3">{{ $title }}</h1>
    </div>

    {{ $slot }}
</header>
