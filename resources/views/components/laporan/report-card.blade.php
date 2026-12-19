@props(['laporan'])

<a href="{{ route('laporan.show', $laporan['kode']) }}"
   class="flex flex-col overflow-hidden rounded-2xl border border-[#3434340f] bg-[#f8f8ff] transition hover:shadow-[0_8px_24px_#3434341f]">
    <div class="relative h-64 w-full overflow-hidden bg-[#34343414]">
        @if ($laporan['thumbnail'])
            <img src="{{ $laporan['thumbnail'] }}" alt="" class="size-full object-cover" loading="lazy">
        @else
            <div class="flex size-full items-center justify-center text-[#34343440]">
                <x-laporan.icon name="image" class="size-12" />
            </div>
        @endif
        <x-laporan.category-badge :kategori="$laporan['kategori']" class="absolute left-4 top-4" />
    </div>

    <div class="flex flex-col gap-4 p-6">
        <div class="flex items-center justify-between">
            <x-laporan.status-badge :status="$laporan['status']" />
            <span class="flex items-center gap-1.5 text-sm text-[#343434b3]">
                <x-laporan.icon name="clock" /> {{ $laporan['waktu_relatif'] }}
            </span>
        </div>

        <h2 class="line-clamp-2 h-14 text-xl font-semibold leading-[1.4] text-[#343434]">{{ $laporan['judul'] }}</h2>

        <p class="flex items-center gap-1.5 text-sm text-[#343434b3]">
            <x-laporan.icon name="map-pin" /> {{ $laporan['lokasi'] }}
        </p>

        <div class="h-px w-full bg-[#34343414]"></div>

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                @if ($laporan['pelapor']['avatar'])
                    <img src="{{ $laporan['pelapor']['avatar'] }}" alt="" class="size-9 rounded-full object-cover">
                @else
                    <span class="flex size-9 items-center justify-center rounded-full bg-[#34343414] text-[#34343499]">
                        <x-laporan.icon name="user" class="size-5" />
                    </span>
                @endif
                <span class="text-sm font-medium text-[#343434]">{{ $laporan['pelapor']['nama'] }}</span>
            </div>
            <span class="flex items-center gap-1 text-sm font-medium text-[#15803d]">
                Lihat Detail <x-laporan.icon name="caret-right" />
            </span>
        </div>
    </div>
</a>
