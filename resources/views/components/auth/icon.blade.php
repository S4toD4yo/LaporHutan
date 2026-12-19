@props(['name'])
<svg {{ $attributes->class('icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('mail')
            <rect x="2.5" y="4.5" width="19" height="15" rx="3"/>
            <path d="m3.5 6.5 7.3 5.6a2 2 0 0 0 2.4 0l7.3-5.6"/>
            @break
        @case('lock')
            <rect x="4.5" y="10" width="15" height="11" rx="2.5"/>
            <path d="M7.5 10V7a4.5 4.5 0 0 1 9 0v3M12 14.5v2"/>
            @break
        @case('person')
            <circle cx="12" cy="7.5" r="4"/>
            <path d="M4.5 20.5a7.5 6 0 0 1 15 0"/>
            @break
        @case('phone')
            <path d="M7.8 2.8H4.6a2 2 0 0 0-2 2.2 18.8 18.8 0 0 0 16.5 16.4 2 2 0 0 0 2.1-2v-3.2a2 2 0 0 0-1.7-2 12.2 12.2 0 0 1-2.8-.7 2 2 0 0 0-2.1.4L13 15.4A14.3 14.3 0 0 1 8.5 11l1.6-1.6a2 2 0 0 0 .4-2.1 12.2 12.2 0 0 1-.7-2.8 2 2 0 0 0-2-1.7Z"/>
            @break
        @case('back')
            <path d="m15 5-7 7 7 7"/>
            @break
        @case('copy')
            <rect x="9" y="9" width="12" height="12" rx="2"/>
            <path d="M15 6V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h1"/>
            @break
        @case('time')
            <circle cx="12" cy="12" r="9.5"/>
            <path d="M12 6.8v5.5l3.4 1.9"/>
            @break
        @case('down')
            <path d="m6 9 6 6 6-6"/>
            @break
        @case('eye')
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
            <circle cx="12" cy="12" r="3"/>
            @break
        @case('eye-off')
            <path d="m3 3 18 18M10 5.2a10 10 0 0 1 2-.2c6.5 0 10 7 10 7a20 20 0 0 1-3 4M6.2 6.4A21 21 0 0 0 2 12s3.5 7 10 7c1.9 0 3.6-.5 5.1-1.5M10 10a3 3 0 0 0 4 4"/>
            @break
        @case('help')
            <circle cx="12" cy="12" r="9.5"/>
            <path d="M9.4 9a2.7 2.7 0 1 1 4.1 2.3c-1.2.7-1.5 1.2-1.5 2.2m0 3.3v.1"/>
            @break
        @case('check')
            <path d="m4.5 12.5 5 5 10-11"/>
            @break
        @case('close')
            <path d="m6 6 12 12M6 18 18 6"/>
            @break
    @endswitch
</svg>
