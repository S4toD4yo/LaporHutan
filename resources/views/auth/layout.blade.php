<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Security-Policy" content="form-action 'none'">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#15803d">
    <meta name="description" content="LaporHutan membantu kamu melaporkan kerusakan hutan dan memantau proses verifikasi laporan.">
    <title>@yield('title') · LaporHutan</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/laporhutan.svg') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth @yield('surface', 'split')">
    @hasSection('back')
        <div class="account">
            <header class="topbar">
                <x-auth.brand />
                @yield('back')
            </header>
            <main>
                @yield('content')
                <noscript>Aktifkan JavaScript untuk mencoba formulir ini.</noscript>
            </main>
            <footer>
                <span>© {{ now()->year }} LaporHutan</span>
                <button type="button" data-open="help"><x-auth.icon name="help" /> Bantuan demo</button>
            </footer>
        </div>
        <aside class="forest" aria-label="Tentang LaporHutan">
            <img class="landscape" src="{{ asset('images/hutan-firman-fatthul.webp') }}" width="1365" height="2048"
                 fetchpriority="high" alt="">
            <div class="mission">
                @yield('mission')
            </div>
        </aside>
    @else
        <img class="panorama" width="1365" height="2048" src="{{ asset('images/hutan-firman-fatthul.webp') }}" alt="" fetchpriority="high">
        <header class="topbar">
            <x-auth.brand />
            <button type="button" data-open="help"><x-auth.icon name="help" /> Bantuan demo</button>
        </header>
        <main class="paper">
            @yield('content')
        </main>
    @endif

    <dialog id="help" aria-labelledby="help-title">
        <button type="button" class="close" aria-label="Tutup bantuan" data-close><x-auth.icon name="close" /></button>
        <h2 id="help-title">Mencoba LaporHutan</h2>
        <p>Gunakan data contoh. Demo ini tidak membuat akun, mengirim email, atau meneruskan laporan ke petugas.</p>
        <details>
            <summary>Bagaimana cara masuk?</summary>
            <p>Masukkan alamat email contoh dan kata sandi fiktif untuk melihat beranda. Kamu juga bisa mencoba formulir pendaftaran.</p>
        </details>
        <details>
            <summary>Apa yang perlu diisi saat mendaftar?</summary>
            <p>Isi nama, email, nomor HP, dan kata sandi minimal 8 karakter. Gunakan format 08 atau +62 untuk nomor HP.</p>
        </details>
        <details>
            <summary>Kapan konfirmasi muncul?</summary>
            <p>Setelah laporan dikirim, kamu akan melihat nomor laporan dan status verifikasinya. Di demo ini, kamu bisa membuka contoh dari beranda.</p>
        </details>
        @if (request()->routeIs('reports.confirmation'))
            <button class="primary" type="button" data-close>Kembali ke Konfirmasi</button>
        @else
            <a class="primary" href="{{ route('reports.confirmation') }}">Lihat Contoh Konfirmasi</a>
        @endif
    </dialog>

    @yield('dialogs')
</body>
</html>
