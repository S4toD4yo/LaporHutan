@props(['kategori'])

@php($k = config("laporan.kategori.$kategori"))

@if ($k)
    <span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-1 rounded-lg border border-[#34343414] bg-[#f8f8ff] p-1 text-sm leading-[1.5] tracking-[0.015em] text-[#343434] shadow-[0_4px_8px_#34343429]']) }}>
        <x-laporan.icon :name="$k['icon']" :style="'color: '.$k['color']" />
        {{ $k['label'] }}
    </span>
@endif
