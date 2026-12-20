@props(['report'])

<article class="report-card">
    <div class="report-card-thumbnail">
        @if ($report->thumbnail)
            <img src="{{ $report->thumbnail->url() }}" alt="Foto laporan: {{ $report->title }}" loading="lazy">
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
                {{ $report->city }}, {{ $report->province }}
            </span>
        </div>

        <hr class="report-card-divider">

        <div class="report-card-footer">
            <span class="report-card-author">
                <span class="avatar" aria-hidden="true">{{ $report->user->initials() }}</span>
                <span class="sp">{{ $report->user->name }}</span>
            </span>
            <a href="{{ url('/reports/'.$report->id) }}" class="report-card-link sp">
                Lihat Detail <i class="ph ph-caret-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</article>
