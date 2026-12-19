<?php

it('offers sign-in, recovery and registration', function (): void {
    $this->get('/login')
        ->assertOk()
        ->assertSeeTextInOrder(['Masuk ke LaporHutan', 'Email', 'Kata Sandi', 'Lupa kata sandi?'])
        ->assertSee('href="'.route('register').'"', false)
        ->assertSee('data-next="'.route('home').'"', false)
        ->assertSee('id="recover"', false);
});

it('lets visitors register with a mobile number and one password', function (): void {
    $this->get('/register')
        ->assertOk()
        ->assertSeeTextInOrder(['Buat Akun', 'Nama Lengkap', 'Email', 'Nomor HP', 'Kata Sandi'])
        ->assertSee('type="tel"', false)
        ->assertSee('minlength="8"', false)
        ->assertDontSee('password_confirmation')
        ->assertSee('href="'.route('login').'"', false);
});

it('links the sample report to its confirmation', function (): void {
    $this->get('/beranda')
        ->assertOk()
        ->assertSeeText('LH-120126-001')
        ->assertSee('href="'.route('reports.confirmation').'"', false);
});

it('confirms a report and displays its current status and details', function (): void {
    $this->get('/konfirmasi')
        ->assertOk()
        ->assertSeeTextInOrder(['Laporan Terkirim!', 'No. Laporan', 'LH-120126-001', 'Menunggu Verifikasi',
            'Proses Verifikasi', 'Lihat Detail Laporan', 'Kembali ke Beranda'])
        ->assertSee('href="'.route('home').'"', false)
        ->assertSee('id="report"', false)
        ->assertSeeText('Asap & Titik Panas')
        ->assertDontSee('one-time-code');
});
