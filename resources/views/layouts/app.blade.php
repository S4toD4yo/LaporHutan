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
{{--
    @section('focus')       -> tanpa footer & bottom nav (form laporan, konfirmasi, masuk/daftar)
    @section('tanpa-footer') -> tanpa footer, bottom nav tetap ada (peta layar penuh)
--}}
<body @class(['page-focus' => View::hasSection('focus')])>
    <x-navbar />

    <main>
        @yield('content')
    </main>

    @sectionMissing('focus')
        @sectionMissing('tanpa-footer')
            <x-footer />
        @endif

        <x-bottom-nav />
    @endif
</body>
</html>
