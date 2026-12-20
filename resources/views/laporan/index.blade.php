@extends('layouts.app')

@section('title', 'Laporan | LaporHutan')

@section('content')
    <x-page-header title="Laporan">
        <form method="GET" action="{{ route('laporan.index') }}" role="search" class="search-box">
            <i class="ph ph-magnifying-glass" aria-hidden="true"></i>
            <input type="search" name="q" value="{{ $pencarian }}" placeholder="Cari wilayah atau desa..." aria-label="Cari laporan">
            @if ($kategoriAktif)
                <input type="hidden" name="kategori" value="{{ $kategoriAktif->value }}">
            @endif
        </form>

        {{-- Filter kategori: ketuk sekali untuk memfilter, ketuk lagi untuk membatalkan --}}
        <nav class="filter-chips" aria-label="Filter kategori">
            @foreach ($kategoriList as $kategori)
                @php $aktif = $kategoriAktif === $kategori; @endphp
                <a href="{{ route('laporan.index', array_filter(['kategori' => $aktif ? null : $kategori->value, 'q' => $pencarian])) }}"
                   @class(['filter-chip', 'active' => $aktif]) @if ($aktif) aria-current="true" @endif>
                    <x-category-chip :category="$kategori" />
                </a>
            @endforeach
        </nav>
    </x-page-header>

    <div class="laporan-list">
        @if ($pencarian !== '' || $kategoriAktif)
            <p class="sp laporan-summary">
                {{ $laporan->total() }} laporan
                @if ($kategoriAktif) kategori {{ $kategoriAktif->label() }} @endif
                @if ($pencarian !== '') untuk "{{ $pencarian }}" @endif
            </p>
        @endif

        @forelse ($laporan as $report)
            <x-report-card :report="$report" />
        @empty
            <p class="sp laporan-empty">
                @if ($pencarian !== '' || $kategoriAktif)
                    Belum ada laporan yang cocok dengan pencarianmu.
                @else
                    Belum ada laporan. Jadilah yang pertama melapor.
                @endif
            </p>
        @endforelse

        @if ($laporan->hasPages())
            <nav class="pagination" aria-label="Halaman">
                @if ($laporan->onFirstPage())
                    <span class="button button-outline disabled">Sebelumnya</span>
                @else
                    <a href="{{ $laporan->previousPageUrl() }}" class="button button-outline">Sebelumnya</a>
                @endif

                <span class="sp">{{ $laporan->currentPage() }} / {{ $laporan->lastPage() }}</span>

                @if ($laporan->hasMorePages())
                    <a href="{{ $laporan->nextPageUrl() }}" class="button button-outline">Berikutnya</a>
                @else
                    <span class="button button-outline disabled">Berikutnya</span>
                @endif
            </nav>
        @endif
    </div>
@endsection
