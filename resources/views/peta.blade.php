@extends('layouts.app')

@section('title', 'Peta Laporan | LaporHutan')
@section('tanpa-footer', true)

@php
    $config = [
        'points' => $titik,
        'icons' => collect($kategoriList)->mapWithKeys(fn ($k) => [$k->value => $k->icon()]),
        'focus' => $fokus,
    ];
@endphp

@section('content')
<div class="peta" x-data="reportMap(@js($config))" @keydown.escape.window="close()">
    <div class="peta-map" x-ref="map" role="application" aria-label="Peta persebaran laporan"></div>

    {{-- Filter kategori mengambang di atas peta --}}
    <nav class="filter-chips peta-filter" aria-label="Filter kategori">
        @foreach ($kategoriList as $kategori)
            <button type="button" class="filter-chip" :class="{ active: category === '{{ $kategori->value }}' }"
                    :aria-pressed="category === '{{ $kategori->value }}'" @click="toggleCategory('{{ $kategori->value }}')">
                <x-category-chip :category="$kategori" />
            </button>
        @endforeach
    </nav>

    {{-- Tombol lokasi saya: untuk menghitung "x km dari kamu" --}}
    <button type="button" class="peta-locate" @click="locate()" :disabled="locating" aria-label="Tampilkan lokasi saya"
            x-show="!selected">
        <i class="ph" :class="locating ? 'ph-spinner' : 'ph-gps-fix'" aria-hidden="true"></i>
    </button>

    <p class="sp peta-toast" x-show="locationError" x-text="locationError" x-cloak x-transition.opacity></p>
    <p class="sp peta-toast" x-show="!selected && !locationError && category && visibleCount === 0" x-cloak>
        Belum ada laporan untuk kategori ini.
    </p>

    {{-- Pop-up laporan yang dipilih --}}
    <section class="card peta-sheet" x-ref="sheet" x-show="selected" x-cloak x-transition.opacity
             role="dialog" aria-label="Ringkasan laporan" @click.stop>
        <template x-if="selected">
            <div class="peta-sheet-body">
                <div class="peta-sheet-info">
                    <div class="peta-sheet-photo">
                        <template x-if="selected.photo"><img :src="selected.photo" alt=""></template>
                        <template x-if="!selected.photo"><i class="ph ph-image" aria-hidden="true"></i></template>
                    </div>
                    <div class="peta-sheet-text">
                        <div class="peta-sheet-badges">
                            @foreach ($kategoriList as $kategori)
                                <x-category-chip :category="$kategori" x-show="selected.category === '{{ $kategori->value }}'" />
                            @endforeach
                            <span class="badge sp" :class="`status-${selected.status}`" x-text="selected.statusLabel"></span>
                        </div>
                        <p class="peta-sheet-title" x-text="selected.title"></p>
                    </div>
                </div>

                <div class="peta-sheet-meta">
                    <span class="sp report-card-location"><i class="ph ph-map-pin" aria-hidden="true"></i><span x-text="placeLabel(selected)"></span></span>
                    <span class="sp report-card-time"><i class="ph ph-clock" aria-hidden="true"></i><span x-text="selected.time"></span></span>
                </div>

                <a :href="selected.url" class="button button-primary">Lihat Detail Laporan</a>
            </div>
        </template>
    </section>
</div>
@endsection
