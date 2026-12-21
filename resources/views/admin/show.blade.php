@extends('layouts.app')

@section('title', 'Kelola '.$laporan->code.' | LaporHutan')

@php
    // Keterangan singkat tiap status, ditampilkan di pilihan status.
    $keterangan = [
        'verifying' => 'Belum dicek petugas',
        'verified' => 'Laporan benar, siap ditangani',
        'handled' => 'Petugas sedang menangani',
        'finished' => 'Penanganan selesai',
        'hoax' => 'Laporan palsu, disembunyikan dari peta',
    ];
@endphp

@section('content')
    <x-page-header title="Kelola Laporan" :back="route('admin.index')" />

    <div class="admin-detail">
        {{-- ===== Ubah status ===== --}}
        <section class="card admin-status-card">
            @if (session('berhasil'))
                <p class="sp admin-flash" role="status">
                    <i class="ph ph-check-circle" aria-hidden="true"></i> {{ session('berhasil') }}
                </p>
            @endif

            <div class="admin-status-heading">
                <h2 class="h3">Status Laporan</h2>
                <x-status-badge :status="$laporan->status" />
            </div>

            <form method="POST" action="{{ route('admin.laporan.status', $laporan) }}" class="admin-status-form">
                @csrf
                @method('PATCH')

                <fieldset class="admin-status-options">
                    <legend class="sp form-label">Ubah status menjadi</legend>
                    @foreach ($statusList as $status)
                        <label class="admin-status-option">
                            <input type="radio" name="status" value="{{ $status->value }}"
                                   @checked(old('status', $laporan->status->value) === $status->value)>
                            <span class="admin-status-option-box">
                                <span class="badge status-{{ $status->value }} sp">{{ $status->label() }}</span>
                                <span class="sp">{{ $keterangan[$status->value] }}</span>
                            </span>
                        </label>
                    @endforeach
                </fieldset>
                @error('status') <p class="sp field-error">{{ $message }}</p> @enderror

                <div class="form-field">
                    <label for="note" class="sp form-label">Catatan untuk pelapor (opsional)</label>
                    <div @class(['input-field', 'input-field-textarea', 'has-error' => $errors->has('note')])>
                        <textarea id="note" name="note" rows="3" maxlength="255"
                                  placeholder="Misal: Diverifikasi oleh Damkar Kalimantan Tengah">{{ old('note') }}</textarea>
                    </div>
                    @error('note') <p class="sp field-error">{{ $message }}</p> @enderror
                    <p class="sp admin-hint">Catatan tampil di "Perkembangan Laporan" pada halaman detail.</p>
                </div>

                <button type="submit" class="button button-primary">
                    <i class="ph ph-floppy-disk" aria-hidden="true"></i> Simpan Status
                </button>
            </form>
        </section>

        {{-- ===== Isi laporan ===== --}}
        <article class="card admin-report">
            <div class="detail-badges">
                <x-category-chip :category="$laporan->category" />
                <span class="sp nowrap">{{ $laporan->code }}</span>
            </div>
            <h2 class="h3">{{ $laporan->title }}</h2>

            @if ($laporan->photos->isNotEmpty())
                <div class="admin-photos">
                    @foreach ($laporan->photos as $foto)
                        <a href="{{ $foto->url() }}" target="_blank" rel="noopener">
                            <img src="{{ $foto->url() }}" alt="Foto {{ $loop->iteration }} laporan {{ $laporan->code }}" loading="lazy">
                        </a>
                    @endforeach
                </div>
            @endif

            <section class="detail-section">
                <h3 class="p form-label">Deskripsi</h3>
                <p class="sp">{{ $laporan->description }}</p>
            </section>

            <hr class="divider">

            <section class="detail-section">
                <h3 class="p form-label">Lokasi</h3>
                @if ($laporan->latitude !== null)
                    <p class="sp">{{ $laporan->address }}</p>
                    <p class="sp">
                        {{ $laporan->latitude }}, {{ $laporan->longitude }} ・
                        <a href="{{ route('peta', ['laporan' => $laporan->code]) }}" class="admin-link">Buka di Peta</a>
                    </p>
                @else
                    <p class="sp">Pelapor tidak mencantumkan lokasi.</p>
                @endif
            </section>

            <hr class="divider">

            <section class="detail-section">
                <h3 class="p form-label">Pelapor</h3>
                <div class="detail-reporter">
                    <span class="avatar" aria-hidden="true">{{ $laporan->user->initials() }}</span>
                    <div>
                        <p class="sp">{{ $laporan->user->name }}</p>
                        <p class="sp">
                            {{ $laporan->user->email }}@if ($laporan->user->phone) ・ {{ $laporan->user->phone }}@endif
                        </p>
                        <p class="sp">Dikirim {{ \App\Models\Report::formatTime($laporan->created_at) }}</p>
                    </div>
                </div>
            </section>

            <hr class="divider">

            <section class="detail-section">
                <h3 class="p form-label">Perkembangan Laporan</h3>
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

            <a href="{{ route('laporan.show', $laporan) }}" class="link-arrow" target="_blank" rel="noopener">
                Lihat halaman publik <i class="ph ph-arrow-up-right" aria-hidden="true"></i>
            </a>
        </article>
    </div>
@endsection
