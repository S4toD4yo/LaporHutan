@props(['status'])

@php
    $warna = match ($status) {
        'ditangani' => 'bg-[#ea580c14] text-[#ea580c]',
        default => 'bg-[#2b55f714] text-[#2b55f7]', // diverifikasi
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center justify-center rounded px-2 py-1 text-sm leading-[1.5] tracking-[0.015em] $warna"]) }}>
    {{ config("laporan.status.$status", ucfirst($status)) }}
</span>
