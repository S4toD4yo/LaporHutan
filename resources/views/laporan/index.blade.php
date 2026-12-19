<x-laporan.layout title="Laporan" active="laporan">
    <div class="mx-auto w-full max-w-[1440px] px-6 pb-24 pt-12 xl:px-0"
         x-data="{
             kategori: @js($kategoriAktif ?? ''),
             q: @js($pencarian),
             cocok(kategori, teks) {
                 return (! this.kategori || this.kategori === kategori) && teks.includes(this.q.trim().toLowerCase())
             },
             get jumlah() {
                 return [...this.$root.querySelectorAll('[data-kategori]')]
                     .filter(el => this.cocok(el.dataset.kategori, el.dataset.teks)).length
             },
         }">

        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div class="flex flex-col gap-2">
                <h1 class="text-[40px] font-bold leading-[1.2]">Laporan</h1>
                <p class="text-lg text-[#343434b3]">Pantau laporan warga tentang kondisi hutan di sekitarmu.</p>
            </div>

            <form method="GET" action="{{ route('laporan.index') }}" role="search" @submit.prevent
                  class="flex h-[52px] w-full items-center gap-3 rounded-[10px] border border-[#34343429] bg-white px-4 lg:w-[480px]">
                <x-laporan.icon name="search" class="size-[22px] text-[#34343499]" />
                <input type="search" name="q" value="{{ $pencarian }}" x-model="q" placeholder="Cari wilayah atau desa..."
                       class="min-w-0 flex-1 bg-transparent outline-none placeholder:text-[#34343466]">
                <input type="hidden" name="kategori" value="{{ $kategoriAktif }}" :value="kategori">
            </form>
        </div>

        <div class="mt-8 flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('laporan.index', array_filter(['q' => $pencarian])) }}" @click.prevent="kategori = ''"
                   @class([
                       'rounded-lg border border-[#34343414] bg-[#f8f8ff] px-3 py-[5px] text-sm font-medium',
                       'bg-[#15803d]! text-[#f8f8ff]!' => ! $kategoriAktif,
                   ])
                   :class="{ 'bg-[#15803d]! text-[#f8f8ff]!': ! kategori }">Semua</a>

                @foreach (config('laporan.kategori') as $key => $k)
                    <a href="{{ route('laporan.index', array_filter(['kategori' => $key, 'q' => $pencarian])) }}"
                       @click.prevent="kategori = kategori === '{{ $key }}' ? '' : '{{ $key }}'"
                       @class(['rounded-lg', 'ring-2 ring-[#15803d]' => $kategoriAktif === $key])
                       :class="{ 'ring-2 ring-[#15803d]': kategori === '{{ $key }}' }">
                        <x-laporan.category-badge :kategori="$key" />
                    </a>
                @endforeach
            </div>

            <p class="text-sm text-[#34343499]">
                Menampilkan <span x-text="jumlah">{{ count($laporan) }}</span> dari {{ number_format($total, 0, ',', '.') }} laporan
            </p>
        </div>

        <div class="mt-8 grid gap-9 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($laporan as $item)
                <div data-kategori="{{ $item['kategori'] }}"
                     data-teks="{{ Str::lower($item['judul'].' '.$item['lokasi'].' '.$item['alamat']) }}"
                     x-show="cocok($el.dataset.kategori, $el.dataset.teks)">
                    <x-laporan.report-card :laporan="$item" />
                </div>
            @endforeach
        </div>

        <p x-show="jumlah === 0" x-cloak class="mt-16 text-center text-[#343434b3]">
            Belum ada laporan yang cocok dengan pencarianmu.
        </p>

        {{-- TODO: pagination --}}
    </div>
</x-laporan.layout>
