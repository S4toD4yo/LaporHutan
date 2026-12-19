@php
    $peta = Route::has('peta.index') ? route('peta.index', ['lat' => $laporan['lat'], 'lng' => $laporan['lng']]) : '#';
@endphp

<x-laporan.layout :title="$laporan['judul']" active="laporan">
    <div class="mx-auto flex w-full max-w-[1440px] flex-col gap-8 px-6 pb-[120px] pt-8 xl:px-0">

        <nav class="flex items-center gap-3 text-sm font-medium" aria-label="Breadcrumb">
            <a href="{{ route('laporan.index') }}" aria-label="Kembali ke daftar laporan"
               class="flex rounded-full border border-[#34343414] bg-[#f8f8ff] p-2 shadow-[0_4px_8px_#34343429]">
                <x-laporan.icon name="caret-left" class="size-6" />
            </a>
            <a href="{{ route('laporan.index') }}" class="text-[#34343499]">Laporan</a>
            <x-laporan.icon name="caret-right" class="text-[#34343499]" />
            <span>Detail Laporan</span>
        </nav>

        <div class="flex flex-col gap-10 lg:flex-row lg:items-start">

            <article class="flex min-w-0 flex-1 flex-col gap-6">
                <div class="h-[518px] w-full overflow-hidden rounded-2xl bg-[#34343414]">
                    @if ($laporan['thumbnail'])
                        <img src="{{ $laporan['thumbnail'] }}" alt="Foto laporan: {{ $laporan['judul'] }}" class="size-full object-cover">
                    @else
                        <div class="flex size-full items-center justify-center text-[#34343440]">
                            <x-laporan.icon name="image" class="size-16" />
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <x-laporan.category-badge :kategori="$laporan['kategori']" />
                    <x-laporan.status-badge :status="$laporan['status']" />
                </div>

                <h1 class="text-[40px] font-bold leading-[1.2]">{{ $laporan['judul'] }}</h1>

                <div class="flex items-center gap-3">
                    @if ($laporan['pelapor']['avatar'])
                        <img src="{{ $laporan['pelapor']['avatar'] }}" alt="" class="size-12 rounded-full object-cover">
                    @else
                        <span class="flex size-12 items-center justify-center rounded-full bg-[#34343414] text-[#34343499]">
                            <x-laporan.icon name="user" class="size-6" />
                        </span>
                    @endif
                    <div class="flex flex-col gap-0.5 leading-[1.5]">
                        <p class="font-medium">{{ $laporan['pelapor']['nama'] }}</p>
                        <p class="text-sm text-[#34343499]">{{ $laporan['dikirim_pada'] }} ・ {{ $laporan['kode'] }}</p>
                    </div>
                </div>

                <div class="h-px w-full bg-[#34343414]"></div>

                <section class="flex flex-col gap-3">
                    <h2 class="text-xl font-semibold leading-[1.4]">Deskripsi</h2>
                    <p class="text-lg leading-[1.5]">{{ $laporan['deskripsi'] }}</p>
                </section>
            </article>

            <aside class="flex w-full shrink-0 flex-col gap-6 lg:w-[480px]">

                <section class="flex flex-col gap-5 rounded-2xl border border-[#3434340f] bg-white p-8">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-semibold leading-[1.4]">Lokasi Kejadian</h2>
                        <a href="{{ $peta }}" class="flex items-center gap-1.5 font-semibold text-[#15803d]">
                            Buka di Peta <x-laporan.icon name="arrow-right" class="size-5" />
                        </a>
                    </div>

                    {{-- TODO: peta interaktif --}}
                    <div id="peta-lokasi" data-lat="{{ $laporan['lat'] }}" data-lng="{{ $laporan['lng'] }}"
                         class="flex h-[220px] w-full items-center justify-center rounded-xl bg-[#15803d14] text-[#15803d]">
                        <x-laporan.icon name="map-pin" class="size-10" />
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-[10px] bg-[#15803d14] text-[#15803d]">
                            <x-laporan.icon name="map-pin" class="size-6" />
                        </span>
                        <div class="flex min-w-0 flex-1 flex-col gap-0.5 text-sm leading-[1.5]">
                            <p>{{ $laporan['alamat'] }}</p>
                            <p class="font-medium text-[#34343499]">{{ $laporan['lat'] }}, {{ $laporan['lng'] }}</p>
                        </div>
                    </div>
                </section>

                <section class="flex flex-col gap-6 rounded-2xl border border-[#3434340f] bg-white p-8">
                    <h2 class="text-xl font-semibold leading-[1.4]">Perkembangan Laporan</h2>
                    <x-laporan.timeline :items="$laporan['perkembangan']" />
                </section>
            </aside>
        </div>
    </div>
</x-laporan.layout>
