@props(['active' => null])

@php
    $beranda = url('/');
    $peta = Route::has('peta.index') ? route('peta.index') : '#';
    $buat = Route::has('laporan.create') ? route('laporan.create') : '#';

    $menu = [
        'beranda' => ['Beranda', $beranda],
        'laporan' => ['Laporan', route('laporan.index')],
        'peta' => ['Peta', $peta],
    ];
@endphp

<header x-data="{ menuTerbuka: false }" class="border-b border-[#34343414] bg-white">
    <div class="mx-auto flex h-[88px] w-full max-w-[1440px] items-center justify-between px-6 xl:px-0">
        <div class="flex items-center gap-14">
            <a href="{{ $beranda }}" class="flex items-center gap-2">
                <span class="flex size-9 items-center justify-center rounded-[10px] bg-[#15803d] text-white">
                    <x-laporan.icon name="leaf" class="size-5" />
                </span>
                <span class="font-bold leading-6">LaporHutan</span>
            </a>

            <nav class="hidden items-center gap-1 md:flex">
                @foreach ($menu as $key => [$label, $href])
                    <a href="{{ $href }}"
                       @class([
                           'rounded-[10px] px-4 py-2.5',
                           'bg-[#15803d14] font-semibold text-[#15803d]' => $active === $key,
                           'font-medium text-[#343434] hover:bg-[#34343408]' => $active !== $key,
                       ])>{{ $label }}</a>
                @endforeach
            </nav>
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ $buat }}" class="flex items-center justify-center gap-2 rounded-xl bg-[#ea580c] px-[18px] py-2.5 font-semibold text-[#f8f8ff] hover:bg-[#c2410c]">
                <x-laporan.icon name="plus" class="size-5" />
                <span class="hidden sm:inline">Buat Laporan</span>
            </a>

            {{-- TODO: avatar user yang login --}}
            <span class="hidden size-11 items-center justify-center rounded-full bg-[#34343414] text-[#34343499] sm:flex">
                <x-laporan.icon name="user" class="size-5" />
            </span>

            <button type="button" class="flex size-11 items-center justify-center rounded-[10px] border border-[#34343414] md:hidden"
                    @click="menuTerbuka = ! menuTerbuka" :aria-expanded="menuTerbuka" aria-label="Menu">
                <x-laporan.icon name="menu" class="size-6" x-show="! menuTerbuka" />
                <x-laporan.icon name="x" class="size-6" x-show="menuTerbuka" x-cloak />
            </button>
        </div>
    </div>

    <nav x-show="menuTerbuka" x-cloak class="flex flex-col gap-1 border-t border-[#34343414] px-6 py-3 md:hidden">
        @foreach ($menu as $key => [$label, $href])
            <a href="{{ $href }}"
               @class([
                   'rounded-[10px] px-4 py-3',
                   'bg-[#15803d14] font-semibold text-[#15803d]' => $active === $key,
                   'font-medium' => $active !== $key,
               ])>{{ $label }}</a>
        @endforeach
    </nav>
</header>
