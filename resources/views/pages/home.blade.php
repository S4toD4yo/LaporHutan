@extends('layouts.app')

@section('content')
    <section class="home-hero">
        {{-- Header mobile: di desktop diganti navbar atas --}}
        <header class="home-header">
            <a href="{{ url('/') }}" class="logo-white">
                <span class="logo-white-icon">
                    {{-- Daun yang sama dengan logo-original.svg --}}
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                    </svg>
                </span>
                <span class="logo-white-text">LaporHutan</span>
            </a>

            @auth
                <span class="avatar avatar-lg" title="{{ auth()->user()->name }}">{{ auth()->user()->initials() }}</span>
            @else
                <a href="{{ url('/login') }}" class="home-signin">
                    <i class="ph ph-sign-in" aria-hidden="true"></i>
                    <span>Masuk</span>
                </a>
            @endauth
        </header>

        <div class="home-hero-titles">
            <h1>Lihat Api di Hutan?<br>Laporkan Dalam 1 Menit!</h1>
            <p class="sp">Kirim foto, lokasi, dan jenis masalah. Laporanmu langsung tercatat di peta dan diteruskan ke petugas.</p>
        </div>

        <div class="home-hero-buttons">
            <a href="{{ url('/peta') }}" class="button button-light">
                <i class="ph ph-map-trifold" aria-hidden="true"></i>
                <span>Lihat Peta</span>
            </a>
            <a href="{{ url('/laporan/buat') }}" class="button button-accent">
                <i class="ph ph-plus" aria-hidden="true"></i>
                <span>Buat Laporan</span>
            </a>
        </div>
    </section>

    <div class="home-content">
        <div class="home-summary">
        {{-- Ringkasan BMKG: isi statis, perbarui manual sesuai factsheet terbaru --}}
        <section class="card home-alert">
            <div class="home-alert-heading">
                <span class="icon-box icon-box-danger"><i class="ph ph-fire" aria-hidden="true"></i></span>
                <h2 class="h3">Status Siaga Karhutla</h2>
                <span class="badge badge-danger sp">Tinggi</span>
            </div>
            <p>BMKG mendeteksi 401 titik panas di Kalimantan, terbanyak di Kalimantan Tengah (232 titik).</p>
            <p class="sp">Sumber: BMKG, 12 Sep 2026</p>
        </section>

        <section class="home-stats" aria-label="Statistik laporan">
            <div class="card home-stat">
                <strong class="h3">{{ number_format($stats['total'], 0, ',', '.') }}</strong>
                <span class="sp">Laporan</span>
            </div>
            <div class="card home-stat home-stat-handled">
                <strong class="h3">{{ number_format($stats['handled'], 0, ',', '.') }}</strong>
                <span class="sp">Ditangani</span>
            </div>
            <div class="card home-stat home-stat-finished">
                <strong class="h3">{{ number_format($stats['finished'], 0, ',', '.') }}</strong>
                <span class="sp">Selesai</span>
            </div>
        </section>
        </div>

        <section class="home-section">
            <h2 class="h3">Apa yang bisa dilaporkan?</h2>
            <div class="home-categories">
                @foreach ($categories as $category)
                    <x-category-chip :category="$category" />
                @endforeach
            </div>
        </section>

        <section class="card home-howto">
            <div class="home-alert-heading">
                <span class="icon-box icon-box-primary"><i class="ph ph-info" aria-hidden="true"></i></span>
                <h2 class="h3">Cara Melapor</h2>
            </div>
            <ol class="home-steps">
                <li>
                    <p>Foto Kejadian</p>
                    <p class="sp">Ambil foto api, asap, atau kerusakan dari jarak aman.</p>
                </li>
                <li>
                    <p>Tandai Lokasi</p>
                    <p class="sp">Pakai GPS otomatis atau geser pin di peta.</p>
                </li>
                <li>
                    <p>Kirim &amp; Pantau</p>
                    <p class="sp">LaporHutan memverifikasi, kamu akan dapat kabar perkembangannya.</p>
                </li>
            </ol>
        </section>

        <section class="home-section">
            <div class="home-section-heading">
                <h2 class="h3">Laporan Terbaru</h2>
                <a href="{{ route('laporan.index') }}" class="link-arrow">
                    Lihat Semua <i class="ph ph-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="home-reports">
                @forelse ($latestReports as $report)
                    <x-report-card :report="$report" />
                @empty
                    <p class="sp home-empty">Belum ada laporan. Jadilah yang pertama melapor.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
