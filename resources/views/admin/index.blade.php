@extends('layouts.app')

@section('title', 'Panel Admin | LaporHutan')

@section('content')
    <x-page-header title="Panel Admin">
        <form method="GET" action="{{ route('admin.index') }}" role="search" class="search-box">
            <i class="ph ph-magnifying-glass" aria-hidden="true"></i>
            <input type="search" name="q" value="{{ $pencarian }}" placeholder="Cari kode, judul, atau wilayah..." aria-label="Cari laporan">
            @if ($statusAktif)
                <input type="hidden" name="status" value="{{ $statusAktif->value }}">
            @endif
        </form>

        {{-- Filter status, dengan jumlah laporan di tiap status --}}
        <nav class="filter-chips" aria-label="Filter status">
            <a href="{{ route('admin.index', array_filter(['q' => $pencarian])) }}"
               @class(['filter-chip', 'admin-tab', 'active' => ! $statusAktif])>
                <span class="sp">Semua</span> <span class="admin-count sp">{{ $totalSemua }}</span>
            </a>
            @foreach ($statusList as $status)
                <a href="{{ route('admin.index', array_filter(['status' => $status->value, 'q' => $pencarian])) }}"
                   @class(['filter-chip', 'admin-tab', 'active' => $statusAktif === $status])>
                    <span class="sp">{{ $status->label() }}</span> <span class="admin-count sp">{{ $jumlah[$status->value] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>
    </x-page-header>

    <div class="admin-list">
        @forelse ($laporan as $report)
            <article class="card admin-row">
                <div class="admin-row-thumb">
                    @if ($report->thumbnail)
                        <img src="{{ $report->thumbnail->url() }}" alt="" loading="lazy">
                    @else
                        <i class="ph ph-image" aria-hidden="true"></i>
                    @endif
                </div>

                <div class="admin-row-body">
                    <div class="admin-row-meta">
                        <x-status-badge :status="$report->status" />
                        <x-category-chip :category="$report->category" />
                    </div>
                    <h2 class="p admin-row-title">{{ $report->title }}</h2>
                    <p class="sp admin-row-info">
                        <span class="nowrap">{{ $report->code }}</span> ・
                        {{ $report->user->name }} ・
                        {{ $report->city ? $report->city.', '.$report->province : 'Tanpa lokasi' }} ・
                        <time datetime="{{ $report->created_at->toIso8601String() }}">{{ $report->created_at->diffForHumans() }}</time>
                    </p>
                </div>

                <a href="{{ route('admin.laporan.show', $report) }}" class="button button-primary admin-row-action">
                    {{ $report->status === \App\Enums\ReportStatus::Verifying ? 'Verifikasi' : 'Kelola' }}
                    <i class="ph ph-arrow-right" aria-hidden="true"></i>
                </a>
            </article>
        @empty
            <p class="sp laporan-empty">
                @if ($pencarian !== '' || $statusAktif)
                    Tidak ada laporan yang cocok.
                @else
                    Belum ada laporan masuk.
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
