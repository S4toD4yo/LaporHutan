@extends('auth.layout')
@section('title', 'Masuk')

@section('back')
    <a class="back" href="{{ route('home') }}"><x-auth.icon name="back" /> Beranda</a>
@endsection

@section('content')
    <h1>Masuk ke LaporHutan</h1>
    <p class="intro">Masuk untuk memantau laporanmu dan melihat hasil verifikasi petugas.</p>

    <form id="login" method="post" data-next="{{ route('home') }}" novalidate>
        <x-auth.field id="email" label="Email" type="email" icon="mail"
                      placeholder="Masukkan email" autocomplete="username" maxlength="254" />
        <x-auth.field id="password" label="Kata Sandi" type="password" icon="lock"
                      placeholder="Masukkan kata sandi" autocomplete="current-password" />
        <div class="options">
            <button class="link" type="button" data-open="recovery">Lupa kata sandi?</button>
        </div>
        <button class="primary" type="submit">Masuk</button>
    </form>
    <p class="switch">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection

@section('mission')
    <p>Jaga hutan,<br><em>jaga masa depan.</em></p>
    <p>Laporkan kebakaran, penebangan liar, dan kerusakan hutan di sekitarmu.</p>
@endsection

@section('dialogs')
    <dialog id="recovery" aria-labelledby="recovery-title">
        <button type="button" class="close" aria-label="Tutup pemulihan" data-close><x-auth.icon name="close" /></button>
        <h2 id="recovery-title">Lupa kata sandi?</h2>
        <p>Masukkan email akunmu untuk meminta tautan pengaturan ulang kata sandi.</p>
        <form id="recover" method="post" novalidate>
            <x-auth.field id="recovery_email" label="Email" type="email" icon="mail"
                          placeholder="Masukkan email" autocomplete="email" maxlength="254" />
            <button class="primary" type="submit">Kirim Tautan</button>
        </form>
    </dialog>
    <dialog id="recovered" aria-labelledby="recovered-title">
        <h2 id="recovered-title">Permintaan diterima</h2>
        <p>Pada aplikasi yang terhubung ke server, tautan pemulihan akan dikirim ke email terdaftar. Demo ini tidak mengirim email.</p>
        <button class="primary" type="button" data-close>Kembali ke Halaman Masuk</button>
    </dialog>
@endsection
