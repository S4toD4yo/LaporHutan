@props(['items'])

<ol>
    @foreach ($items as $item)
        @php($terakhir = $loop->last)
        <li class="flex items-start gap-4">
            
            <div class="flex w-6 shrink-0 flex-col items-center gap-1 self-stretch">
                @if ($item['state'] === 'done')
                    <span class="flex size-6 items-center justify-center rounded-full bg-[#15803d] text-white">
                        <x-laporan.icon name="check" class="size-3.5" stroke-width="3" />
                    </span>
                @elseif ($item['state'] === 'current')
                    <span class="flex size-6 items-center justify-center rounded-full bg-[#ea580c26]">
                        <span class="size-2.5 rounded-full bg-[#ea580c]"></span>
                    </span>
                @else
                    <span class="size-6 rounded-full bg-[#3434341a]"></span>
                @endif

                @unless ($terakhir)
                    <span class="w-0.5 flex-1 rounded-sm {{ $item['state'] === 'done' ? 'bg-[#15803d]' : 'bg-[#3434341f]' }}"></span>
                @endunless
            </div>

            <div class="flex min-w-0 flex-1 flex-col gap-1 leading-[1.5] {{ $terakhir ? '' : 'pb-6' }}">
                <div class="flex items-center justify-between gap-4">
                    <p class="font-medium {{ $item['state'] === 'pending' ? 'text-[#34343480]' : 'text-[#343434]' }}">{{ $item['judul'] }}</p>
                    <p class="shrink-0 text-sm text-[#34343499]">{{ $item['waktu'] ?? 'Belum ada' }}</p>
                </div>
                <p class="text-sm text-[#343434b3]">{{ $item['keterangan'] }}</p>
            </div>
        </li>
    @endforeach
</ol>
