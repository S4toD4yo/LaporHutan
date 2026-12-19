@props(['title' => 'LaporHutan', 'active' => null])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · LaporHutan</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-white font-['Plus_Jakarta_Sans',ui-sans-serif,system-ui,sans-serif] text-base text-[#343434] antialiased">
    <x-laporan.topnav :active="$active" />

    <main>{{ $slot }}</main>

    <x-laporan.footer />
</body>
</html>
