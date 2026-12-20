<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LaporHutan')</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- Halaman dengan @section('focus') (form laporan, konfirmasi) tampil tanpa footer & bottom nav --}}
<body @class(['page-focus' => View::hasSection('focus')])>
    <x-navbar />

    <main>
        @yield('content')
    </main>

    @sectionMissing('focus')
        <x-footer />

        <x-bottom-nav />
    @endif
</body>
</html>
