@props(['report'])

<article class="report-card">
    <div class="report-card-thumbnail">
        @if ($report->thumbnail)
            <img src="{{ $report->thumbnail->url() }}" alt="Foto laporan: {{ $report->title }}" loading="lazy">
        @else
            <i class="ph ph-image report-card-no-photo" aria-hidden="true"></i>
        @endif
        <x-category-chip :category="$report->category" class="report-card-category" />
    </div>

    <div class="report-card-body">
        <div class="report-card-meta">
            <x-status-badge :status="$report->status" />
            <span class="report-card-time sp">
                <i class="ph ph-clock" aria-hidden="true"></i>
                <time datetime="{{ $report->created_at->toIso8601String() }}">{{ $report->created_at->diffForHumans() }}</time>
            </span>
        </div>

        <div class="report-card-title">
            <h3 class="h3">{{ $report->title }}</h3>
            <span class="report-card-location sp">
                <i class="ph ph-map-pin" aria-hidden="true"></i>
                {{ $report->city ? $report->city.', '.$report->province : 'Lokasi tidak dicantumkan' }}
            </span>
        </div>

        <hr class="divider">

        <div class="report-card-footer">
            <span class="report-card-author">
                <span class="avatar" aria-hidden="true">{{ $report->user->initials() }}</span>
                <span class="sp">{{ $report->user->name }}</span>
            </span>
            {{-- Link ini menutupi seluruh kartu (lihat .report-card-link::after) --}}
            <a href="{{ route('laporan.show', $report) }}" class="report-card-link sp">
                Lihat Detail <i class="ph ph-caret-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</article>
