@extends('layouts.app')

@section('content')
    <section class="home-hero">
        {{-- Header mobile: di desktop diganti navbar atas --}}
        <header class="home-header">
            <x-logo white />

            @auth
                {{-- Menu akun: tidak ada di Figma, tapi tombol keluar tetap dibutuhkan --}}
                <div class="account-menu" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                    <button type="button" class="avatar avatar-button" @click="open = !open" :aria-expanded="open"
                            aria-label="Menu akun {{ auth()->user()->name }}">
                        {{ auth()->user()->initials() }}
                    </button>
                    <div class="account-menu-panel" x-show="open" x-cloak x-transition.opacity>
                        <p class="sp"><strong>{{ auth()->user()->name }}</strong></p>
                        <p class="sp account-menu-email">{{ auth()->user()->email }}</p>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.index') }}" class="account-menu-logout sp">
                                <i class="ph ph-shield-check" aria-hidden="true"></i> Panel Admin
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="account-menu-logout sp">
                                <i class="ph ph-sign-out" aria-hidden="true"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="home-signin">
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
            <a href="{{ route('peta') }}" class="button button-light">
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
