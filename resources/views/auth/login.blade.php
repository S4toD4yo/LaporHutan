@extends('layouts.app')

@section('title', 'Masuk | LaporHutan')
@section('focus', true)

@section('content')
    <x-page-header title="Masuk" :back="route('home')" />

    <div class="auth">
        <div class="auth-intro">
            <x-logo />
            <div class="auth-title">
                <h1 class="h2">Masuk ke LaporHutan</h1>
                <p class="sp">Masuk supaya laporanmu bisa dipantau dan diverifikasi petugas.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('login') }}" class="auth-form" novalidate>
            @csrf

            <div class="form-fields">
                <x-input name="email" type="email" label="Email" icon="envelope" placeholder="Isi email"
                         autocomplete="email" inputmode="email" required autofocus />
                <x-input name="password" type="password" label="Kata Sandi" icon="lock" placeholder="Isi kata sandi"
                         autocomplete="current-password" required />
            </div>

            <div class="auth-actions">
                <button type="submit" class="button button-primary">Masuk</button>
                <p class="sp auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
            </div>
        </form>
    </div>
@endsection
