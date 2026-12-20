@extends('layouts.app')

@section('title', 'Laporan Terkirim | LaporHutan')
@section('focus', true)

@php
    $tahap = match ($laporan->status) {
        \App\Enums\ReportStatus::Verifying => 'Proses Verifikasi',
        \App\Enums\ReportStatus::Verified => 'Sudah Diverifikasi',
        \App\Enums\ReportStatus::Handled => 'Sedang Ditangani',
        \App\Enums\ReportStatus::Finished => 'Selesai',
        \App\Enums\ReportStatus::Hoax => 'Ditandai Hoax',
    };
@endphp

@section('content')
    <div class="sent">
        <div class="sent-message">
            <span class="sent-icon"><i class="ph ph-check-circle" aria-hidden="true"></i></span>
            <h1 class="h2">Laporan Terkirim!</h1>
            <p class="sp">Terima kasih sudah peduli. Laporanmu sedang menunggu verifikasi.</p>
        </div>

        <section class="card sent-card">
            <div>
                <p class="sp">No Laporan</p>
                <div class="sent-code">
                    <strong class="p">{{ $laporan->code }}</strong>
                    <x-status-badge :status="$laporan->status" />
                </div>
            </div>
            <hr class="divider">
            <p class="h2 sent-stage">{{ $tahap }}</p>
        </section>

        <div class="sent-buttons">
            <a href="{{ route('laporan.show', $laporan) }}" class="button button-primary">Lihat Detail Laporan</a>
            <a href="{{ route('home') }}" class="button button-secondary">Kembali ke Beranda</a>
        </div>
    </div>
@endsection
