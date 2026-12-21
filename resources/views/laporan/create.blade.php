@extends('layouts.app')

@section('title', 'Buat Laporan | LaporHutan')
@section('focus', true)

@php
    // Urutan kartu kategori mengikuti Figma: 3 di atas, 2 di bawah.
    $urutanKategori = ['lumber', 'hunting', 'littering', 'smoke', 'fire'];
    $kategoriForm = collect($kategoriList)->sortBy(fn ($k) => array_search($k->value, $urutanKategori))->values();

    // Error dari server (kalau validasi backend gagal) dipetakan ke bagian form.
    $serverErrors = collect($errors->getMessages())->mapWithKeys(fn ($pesan, $field) => [
        match (true) {
            str_starts_with($field, 'photos') => 'photos',
            in_array($field, ['latitude', 'longitude']) => 'location',
            default => $field,
        } => $pesan[0],
    ]);
    // Browser tidak bisa mengisi ulang input file, jadi foto harus dipilih ulang.
    // (Kecuali kalau ditolak karena batas kirim; foto belum perlu dipilih ulang sekarang.)
    if ($errors->any() && ! $serverErrors->has('photos') && ! $errors->has('limit')) {
        $serverErrors['photos'] = 'Pilih ulang foto kejadian.';
    }

    $config = [
        'geocodeUrl' => route('lokasi.alamat'),
        'errors' => (object) $serverErrors->all(),
        'old' => [
            'category' => old('category'),
            'title' => old('title'),
            'description' => old('description'),
            'latitude' => old('latitude') !== null ? (float) old('latitude') : null,
            'longitude' => old('longitude') !== null ? (float) old('longitude') : null,
        ],
    ];

    $kembali = url()->previous() !== url()->current() ? url()->previous() : route('home');
@endphp

@section('content')
<div x-data="reportForm(@js($config))">
    <header class="page-header">
        <div class="page-header-title">
            <a href="{{ $kembali }}" class="back-button" aria-label="Kembali" x-show="step === 1">
                <i class="ph ph-caret-left" aria-hidden="true"></i>
            </a>
            <button type="button" class="back-button" aria-label="Kembali ke langkah 1" x-show="step === 2" x-cloak @click="back()">
                <i class="ph ph-caret-left" aria-hidden="true"></i>
            </button>
            <h1 class="h3" x-text="step === 1 ? 'Form Laporan' : 'Tinjau Laporan'">Form Laporan</h1>
        </div>

        <div class="form-steps">
            <div class="form-steps-info">
                <span class="sp form-steps-count" x-text="`Langkah ${step} / 2`">Langkah 1 / 2</span>
                <span class="sp" x-text="step === 1 ? 'Isi data laporan' : 'Periksa sebelum dikirim'">Isi data laporan</span>
            </div>
            <div class="progress" role="progressbar" aria-valuemin="1" aria-valuemax="2" :aria-valuenow="step">
                <div class="progress-bar" :style="`width: ${step * 50}%`" style="width: 50%"></div>
            </div>
        </div>
    </header>

    {{-- Ditolak karena batas kirim laporan (5/menit, 20/hari) --}}
    @error('limit')
        <p class="sp form-alert" role="alert">
            <i class="ph ph-warning-circle" aria-hidden="true"></i> {{ $message }}
        </p>
    @enderror

    <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data" novalidate @submit="submit($event)">
        @csrf
        <input type="file" name="photos[]" multiple hidden x-ref="photoField">
        <input type="hidden" name="latitude" :value="hasLocation ? latitude : ''">
        <input type="hidden" name="longitude" :value="hasLocation ? longitude : ''">

        {{-- ================= LANGKAH 1: ISI DATA ================= --}}
        <div class="form-content" x-show="step === 1">

            {{-- Foto --}}
            <section class="card form-card" :class="{ 'is-invalid': errors.photos }">
                <div class="form-card-heading">
                    <h2 class="p">Foto Kejadian*</h2>
                    <p class="sp">Maksimal 5 foto JPG/PNG.</p>
                </div>

                <input type="file" id="photo-picker" accept="image/jpeg,image/png" multiple class="visually-hidden" @change="addPhotos($event)">

                <label for="photo-picker" class="upload-box" x-show="photos.length === 0">
                    <i class="ph ph-camera" aria-hidden="true"></i>
                    <span x-text="processingPhotos ? 'Memproses foto...' : 'Ambil atau upload foto'">Ambil atau upload foto</span>
                </label>

                <div class="photo-grid" x-show="photos.length > 0" x-cloak>
                    <template x-for="(photo, index) in photos" :key="photo.url">
                        <div class="photo-thumb">
                            <img :src="photo.url" alt="">
                            <button type="button" class="photo-remove" @click="removePhoto(index)" :aria-label="`Hapus foto ${index + 1}`">
                                <i class="ph ph-x" aria-hidden="true"></i>
                            </button>
                        </div>
                    </template>
                    <label for="photo-picker" class="photo-add" x-show="photos.length < 5">
                        <i class="ph" :class="processingPhotos ? 'ph-spinner' : 'ph-plus'" aria-hidden="true"></i>
                        <span class="visually-hidden">Tambah foto</span>
                    </label>
                </div>

                <p class="sp field-error" x-show="errors.photos" x-text="errors.photos" x-cloak></p>
            </section>

            {{-- Jenis masalah --}}
            <section class="card form-card" :class="{ 'is-invalid': errors.category }">
                <div class="form-card-heading">
                    <h2 class="p">Jenis Masalah*</h2>
                    <p class="sp">Pilih yang paling sesuai</p>
                </div>

                <div class="category-grid" role="radiogroup" aria-label="Jenis masalah">
                    @foreach ($kategoriForm as $kategori)
                        <label class="category-tile category-{{ $kategori->value }}">
                            <input type="radio" name="category" value="{{ $kategori->value }}" class="visually-hidden"
                                   x-model="category" @change="clearError('category')">
                            <span class="category-tile-box">
                                <span class="category-tile-icon"><i class="ph-fill ph-{{ $kategori->icon() }}" aria-hidden="true"></i></span>
                            </span>
                            <span class="sp">{{ $kategori->label() }}</span>
                        </label>
                    @endforeach
                </div>

                <p class="sp field-error" x-show="errors.category" x-text="errors.category" x-cloak></p>
            </section>

            {{-- Lokasi --}}
            <section class="card form-card" :class="{ 'is-invalid': errors.location }">
                <div class="form-card-heading">
                    <h2 class="p">Lokasi Kejadian</h2>
                    <p class="sp">Opsional. Geser peta untuk menyesuaikan titik kejadian.</p>
                </div>

                <div class="map-picker">
                    <div class="map-picker-map" x-ref="map"></div>
                    <i class="ph-fill ph-map-pin map-picker-pin" aria-hidden="true"></i>
                    <button type="button" class="map-picker-gps" @click="useGps()" aria-label="Pakai lokasi saya (GPS)">
                        <i class="ph ph-gps-fix" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="detail-address">
                    <span class="icon-box icon-box-primary"><i class="ph ph-map-pin" aria-hidden="true"></i></span>
                    <div>
                        <p class="sp" x-show="locating" x-cloak>Mencari alamat...</p>
                        <template x-if="!locating && location">
                            <div>
                                <p class="sp"><strong x-text="location.address"></strong></p>
                                <p class="sp" x-text="coordinates"></p>
                            </div>
                        </template>
                        <p class="sp" x-show="!locating && !location && latitude === null && !errors.location">Lokasi belum dipilih. Geser peta atau ketuk tombol GPS, atau lewati bagian ini.</p>
                        <p class="sp field-error" x-show="!locating && locationError" x-text="locationError" x-cloak></p>
                        <p class="sp" x-show="!locating && locationError" x-cloak>Laporan tetap bisa dikirim tanpa lokasi.</p>
                        <button type="button" class="sp map-picker-clear" x-show="latitude !== null" x-cloak @click="clearLocation()">
                            <i class="ph ph-x" aria-hidden="true"></i> Hapus lokasi
                        </button>
                    </div>
                </div>

                <p class="sp field-error" x-show="errors.location && errors.location !== locationError" x-text="errors.location" x-cloak></p>
            </section>

            {{-- Detail --}}
            <section class="card form-card" :class="{ 'is-invalid': errors.title || errors.description }">
                <div class="form-card-heading">
                    <h2 class="p">Detail Kejadian*</h2>
                </div>

                <div class="form-fields">
                    <div class="form-field">
                        <label for="title" class="sp">Judul Laporan</label>
                        <div class="input-field" :class="{ 'has-error': errors.title }">
                            <i class="ph ph-article" aria-hidden="true"></i>
                            <input type="text" id="title" name="title" maxlength="150" x-model="title" @input="clearError('title')"
                                   placeholder="Contoh: Kebakaran di hutan kalimantan">
                        </div>
                        <p class="sp field-error" x-show="errors.title" x-text="errors.title" x-cloak></p>
                    </div>

                    <div class="form-field">
                        <label for="description" class="sp">Deskripsi Kejadian</label>
                        <div class="input-field input-field-textarea" :class="{ 'has-error': errors.description }">
                            <textarea id="description" name="description" rows="4" maxlength="500" x-model="description"
                                      @input="clearError('description')" placeholder="Jelaskan kejadian..."></textarea>
                            <span class="sp input-counter" x-text="`${description.length}/500`">0/500</span>
                        </div>
                        <p class="sp" :class="{ 'field-error': errors.description }" x-text="errors.description || 'Minimal 20 karakter.'">Minimal 20 karakter.</p>
                    </div>
                </div>
            </section>
        </div>

        {{-- ================= LANGKAH 2: TINJAU ================= --}}
        <div class="form-content" x-show="step === 2" x-cloak>
            <section class="card review-card">
                <div class="photo-grid">
                    <template x-for="photo in photos" :key="photo.url">
                        <div class="photo-thumb"><img :src="photo.url" alt=""></div>
                    </template>
                </div>

                <hr class="divider">

                <div class="review-item">
                    <p class="sp review-label">Jenis Masalah</p>
                    @foreach ($kategoriList as $kategori)
                        <x-category-chip :category="$kategori" x-show="category === '{{ $kategori->value }}'" class="review-chip" />
                    @endforeach
                </div>

                <hr class="divider">

                <div class="review-item">
                    <p class="sp review-label">Judul</p>
                    <p class="sp" x-text="title"></p>
                </div>

                <hr class="divider">

                <div class="review-item">
                    <p class="sp review-label">Deskripsi</p>
                    <p class="sp review-text" x-text="description"></p>
                </div>

                <hr class="divider">

                <div class="review-item">
                    <p class="sp review-label">Lokasi</p>
                    <div x-show="hasLocation">
                        <p class="sp"><strong x-text="location?.address"></strong></p>
                        <p class="sp" x-text="coordinates"></p>
                    </div>
                    <p class="sp" x-show="!hasLocation" x-cloak>Tidak dicantumkan</p>
                    <div class="map-picker map-preview" x-show="hasLocation">
                        <div class="map-picker-map" x-ref="reviewMap"></div>
                        <i class="ph-fill ph-map-pin map-picker-pin" aria-hidden="true"></i>
                    </div>
                </div>
            </section>

            <label class="checkbox" :class="{ 'is-invalid': errors.agreement }">
                <input type="checkbox" name="agreement" value="1" class="visually-hidden" x-model="agreement" @change="clearError('agreement')">
                <span class="checkbox-box"><i class="ph ph-check" aria-hidden="true"></i></span>
                <span class="sp">Saya menyatakan laporan ini benar dan dibuat dengan itikad baik.</span>
            </label>
            <p class="sp field-error" x-show="errors.agreement" x-text="errors.agreement" x-cloak></p>
        </div>

        {{-- Tombol di bawah layar --}}
        <div class="action-bar">
            <button type="button" class="button button-primary" x-show="step === 1" @click="next()">Selanjutnya</button>

            <template x-if="step === 2">
                <div class="action-bar-row">
                    <button type="button" class="button button-secondary action-bar-small" @click="back()">Ubah</button>
                    <button type="submit" class="button button-primary" :disabled="submitting"
                            x-text="submitting ? 'Mengirim...' : 'Kirim Laporan'">Kirim Laporan</button>
                </div>
            </template>
        </div>
    </form>
</div>
@endsection
