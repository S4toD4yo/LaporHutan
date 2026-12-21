@extends('layouts.app')

@section('title', $laporan->title.' | LaporHutan')

@php
    // Tombol kembali: ke halaman sebelumnya (supaya filter/pencarian tetap), kalau tidak ada ke daftar laporan.
    $kembali = url()->previous() !== url()->current() ? url()->previous() : route('laporan.index');
@endphp

@section('content')
    <x-page-header title="Detail Laporan" :back="$kembali" />

    <article class="detail">
        <div class="detail-photo">
            @if ($laporan->photos->isNotEmpty())
                <img src="{{ $laporan->photos->first()->url() }}" alt="Foto laporan: {{ $laporan->title }}">
            @else
                <i class="ph ph-image" aria-hidden="true"></i>
            @endif
        </div>

        <div class="detail-body">
            <section class="detail-section">
                <div class="detail-badges">
                    <x-category-chip :category="$laporan->category" />
                    <x-status-badge :status="$laporan->status" />
                </div>

                <h2 class="h3">{{ $laporan->title }}</h2>

                <div class="detail-reporter">
                    <span class="avatar" aria-hidden="true">{{ $laporan->user->initials() }}</span>
                    <div>
                        <p class="sp">{{ $laporan->user->name }}</p>
                        <p class="sp">{{ \App\Models\Report::formatTime($laporan->created_at) }} ・ <span class="nowrap">{{ $laporan->code }}</span></p>
                    </div>
                </div>
            </section>

            <hr class="divider">

            <section class="detail-section">
                <h2 class="h3">Deskripsi</h2>
                <p class="sp">{{ $laporan->description }}</p>
            </section>

            <hr class="divider">

            <section class="detail-section">
                <div class="detail-heading">
                    <h2 class="h3">Lokasi Kejadian</h2>
                    @if ($laporan->latitude !== null)
                        <a href="{{ route('peta', ['laporan' => $laporan->code]) }}" class="link-arrow">
                            Buka di Peta <i class="ph ph-arrow-right" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>

                @if ($laporan->latitude !== null)
                    {{-- TODO: ganti dengan peta Leaflet --}}
                    <div class="detail-map" data-lat="{{ $laporan->latitude }}" data-lng="{{ $laporan->longitude }}">
                        <i class="ph ph-map-trifold" aria-hidden="true"></i>
                    </div>
                @endif

                <div class="detail-address">
                    <span class="icon-box icon-box-primary"><i class="ph ph-map-pin" aria-hidden="true"></i></span>
                    <div>
                        @if ($laporan->latitude !== null)
                            <p class="sp"><strong>{{ $laporan->address }}</strong></p>
                            <p class="sp">{{ $laporan->latitude }}, {{ $laporan->longitude }}</p>
                        @else
                            <p class="sp">Pelapor tidak mencantumkan lokasi.</p>
                        @endif
                    </div>
                </div>
            </section>

            <hr class="divider">

            <section class="detail-section">
                <h2 class="h3">Perkembangan Laporan</h2>
                <ol class="timeline">
                    @foreach ($laporan->timeline() as $step)
                        <li class="timeline-{{ $step['state'] }}">
                            <div class="timeline-heading">
                                <p class="timeline-title">{{ $step['title'] }}</p>
                                <p class="sp">{{ $step['time'] ?? 'Belum ada' }}</p>
                            </div>
                            <p class="sp">{{ $step['note'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>
    </article>
@endsection
