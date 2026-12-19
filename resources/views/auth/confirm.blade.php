@extends('auth.layout')
@section('title', 'Konfirmasi Laporan')
@section('surface', 'scenic receipt')

@section('content')
    <div class="success"><x-auth.icon name="check" /></div>
    <h1>Laporan Terkirim!</h1>
    <p class="intro">Terima kasih sudah peduli. Laporanmu sedang menunggu verifikasi.</p>

    <section class="report-box" aria-label="Status laporan">
        <div class="report-line">
            <div>
                <h2>No. Laporan</h2>
                <div class="report-number">
                    <strong id="number">{{ $report['number'] }}</strong>
                    <button id="copy" type="button" aria-label="Salin nomor laporan" title="Salin nomor laporan">
                        <x-auth.icon name="copy" />
                    </button>
                </div>
            </div>
            <span class="status"><x-auth.icon name="time" /> {{ $report['status'] }}</span>
        </div>
        <p class="copy-result" role="status"></p>
        <details class="progress">
            <summary>Proses Verifikasi <x-auth.icon name="down" /></summary>
            <ol>
                <li>Laporanmu sudah diterima.</li>
                <li>Petugas akan memeriksa informasi dan lokasi yang kamu kirim.</li>
                <li>Hasil verifikasi bisa kamu lihat di detail laporan.</li>
            </ol>
        </details>
    </section>

    <button class="primary" type="button" data-open="report">Lihat Detail Laporan</button>
    <a class="outline-button" href="{{ route('home') }}">Kembali ke Beranda</a>
@endsection

@section('dialogs')
    <dialog id="report" aria-labelledby="report-title">
        <button type="button" class="close" aria-label="Tutup detail" data-close><x-auth.icon name="close" /></button>
        <h2 id="report-title">Detail Laporan</h2>
        <p>{{ $report['number'] }} · Data contoh</p>
        <dl>
            <dt>Status</dt>
            <dd>{{ $report['status'] }}</dd>
            <dt>Jenis Masalah</dt>
            <dd>{{ $report['category'] }}</dd>
            <dt>Judul</dt>
            <dd>{{ $report['title'] }}</dd>
            <dt>Deskripsi</dt>
            <dd>{{ $report['description'] }}</dd>
            <dt>Lokasi</dt>
            <dd>{{ $report['location'] }}</dd>
        </dl>
        <button class="primary" type="button" data-close>Tutup</button>
    </dialog>
@endsection
