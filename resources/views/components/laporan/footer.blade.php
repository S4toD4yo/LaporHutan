@php
    $peta = Route::has('peta.index') ? route('peta.index') : '#';
    $buat = Route::has('laporan.create') ? route('laporan.create') : '#';
@endphp

<footer class="border-t border-[#34343414] bg-[#f8f8ff]">
    <div class="mx-auto flex w-full max-w-[1440px] flex-col gap-8 px-6 pb-10 pt-14 xl:px-0">
        <div class="flex flex-col justify-between gap-10 md:flex-row">
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-2">
                    <span class="flex size-9 items-center justify-center rounded-[10px] bg-[#15803d] text-white">
                        <x-laporan.icon name="leaf" class="size-5" />
                    </span>
                    <span class="font-bold leading-6">LaporHutan</span>
                </div>
                <p class="max-w-[440px] text-[#343434b3]">
                    Platform pelaporan warga untuk kebakaran hutan, penebangan liar, dan kerusakan hutan lainnya.
                </p>
            </div>

            <div class="flex flex-col gap-3 font-medium">
                <p class="text-sm text-[#3434348c]">Navigasi</p>
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('laporan.index') }}">Laporan</a>
                <a href="{{ $peta }}">Peta</a>
                <a href="{{ $buat }}">Buat Laporan</a>
            </div>
        </div>

        <div class="h-px w-full bg-[#34343414]"></div>

        <div class="flex flex-col justify-between gap-2 text-sm text-[#343434b3] sm:flex-row">
            <p>©2026 SatoWorks</p>
            <p>Mendukung SDGs 15: Life on Land</p>
        </div>
    </div>
</footer>
