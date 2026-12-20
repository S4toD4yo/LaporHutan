@extends('layouts.app')

@section('title', 'Daftar | LaporHutan')
@section('focus', true)

@section('content')
    <x-page-header title="Daftar" :back="route('login')" />

    <div class="auth">
        <div class="auth-intro">
            <x-logo />
            <div class="auth-title">
                <h1 class="h2">Buat Akun</h1>
                <p class="sp">Cukup sekali daftar, setelah itu kamu bisa melapor kapan saja.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('register') }}" class="auth-form" novalidate>
            @csrf

            <div class="form-fields">
                <x-input name="name" label="Nama Lengkap" icon="user" placeholder="Isi nama lengkap"
                         autocomplete="name" maxlength="100" required autofocus />
                <x-input name="email" type="email" label="Email" icon="envelope" placeholder="Isi email"
                         autocomplete="email" inputmode="email" required />
                <x-input name="phone" type="tel" label="Nomor HP" icon="phone" placeholder="Isi nomor hp"
                         autocomplete="tel" inputmode="tel" required />
                <x-input name="password" type="password" label="Kata Sandi" icon="lock" placeholder="Minimal 8 karakter"
                         autocomplete="new-password" minlength="8" required />
            </div>

            <div class="auth-actions">
                <button type="submit" class="button button-primary">Daftar</button>
                <p class="sp auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>
        </form>
    </div>
@endsection
