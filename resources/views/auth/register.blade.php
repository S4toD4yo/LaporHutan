@extends('auth.layout')
@section('title', 'Daftar')

@section('back')
    <a class="back" href="{{ route('login') }}"><x-auth.icon name="back" /> Kembali</a>
@endsection

@section('content')
    <h1>Buat Akun</h1>
    <p class="intro">Cukup sekali daftar, setelah itu kamu bisa melapor kapan saja.</p>

    <form id="register" method="post" novalidate>
        <x-auth.field id="name" label="Nama Lengkap" icon="person"
                      placeholder="Masukkan nama lengkap" autocomplete="name" maxlength="255" />
        <x-auth.field id="email" label="Email" type="email" icon="mail"
                      placeholder="Masukkan email" autocomplete="email" maxlength="254" />
        <x-auth.field id="phone" label="Nomor HP" type="tel" icon="phone"
                      placeholder="Contoh 0812 3456 7890" autocomplete="tel" maxlength="22" />
        <x-auth.field id="password" label="Kata Sandi" type="password" icon="lock"
                      placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" />
        <button class="primary" type="submit">Daftar</button>
    </form>
    <p class="switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection

@section('mission')
    <p>Lihat api<br><em>di hutan?</em></p>
    <p>Laporkan lokasi dan tanda kebakaran yang kamu lihat agar petugas bisa segera memeriksanya.</p>
@endsection

@section('dialogs')
    <dialog id="registered" aria-labelledby="registered-title">
        <h2 id="registered-title">Formulir sudah lengkap</h2>
        <p>Simulasi pendaftaran selesai. Kamu bisa mencoba masuk dengan data contoh. Akun baru tidak disimpan.</p>
        <a class="primary" href="{{ route('login') }}">Lanjut ke Halaman Masuk</a>
    </dialog>
@endsection
