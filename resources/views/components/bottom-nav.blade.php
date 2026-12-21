{{-- Navigasi bawah, hanya tampil di mobile. Menu aktif memakai ikon versi fill. --}}
@php
    $items = [
        ['url' => url('/'), 'match' => '/', 'icon' => 'house', 'label' => 'Beranda'],
        ['url' => route('laporan.index'), 'match' => 'laporan*', 'icon' => 'newspaper', 'label' => 'Laporan'],
        ['url' => route('peta'), 'match' => 'peta*', 'icon' => 'map-trifold', 'label' => 'Peta'],
    ];
    if (auth()->user()?->isAdmin()) {
        $items[] = ['url' => route('admin.index'), 'match' => 'admin*', 'icon' => 'shield-check', 'label' => 'Admin'];
    }
@endphp

<nav class="bottom-nav" aria-label="Navigasi utama">
    @foreach ($items as $item)
        @php $active = request()->is($item['match']); @endphp
        <a href="{{ $item['url'] }}" @class(['bottom-nav-item', 'active' => $active]) @if ($active) aria-current="page" @endif>
            <i class="{{ $active ? 'ph-fill' : 'ph' }} ph-{{ $item['icon'] }}" aria-hidden="true"></i>
            <span class="sp">{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
