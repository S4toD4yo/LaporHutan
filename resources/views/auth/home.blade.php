@extends('auth.layout')
@section('title', 'Beranda')
@section('surface', 'scenic overview')

@section('content')
    <h1>Beranda</h1>
    <p class="intro">Pantau perkembangan laporan yang kamu kirim ke LaporHutan.</p>

    <section class="report-box" aria-label="Contoh laporan">
        <div class="report-line">
            <div>
                <h2>{{ $report['number'] }} · Data contoh</h2>
                <strong>{{ $report['title'] }}</strong>
            </div>
            <span class="status"><x-auth.icon name="time" /> {{ $report['status'] }}</span>
        </div>
        <a class="report-link" href="{{ route('reports.confirmation') }}">Lihat Konfirmasi Laporan</a>
    </section>
    <div id="guest-actions">
        <a href="{{ route('login') }}" class="primary">Masuk</a>
        <a href="{{ route('register') }}" class="outline-button">Daftar</a>
    </div>
    <a id="leave" class="outline-button" href="{{ route('login') }}" hidden>Keluar</a>
@endsection
