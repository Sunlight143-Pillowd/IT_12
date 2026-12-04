@props(['name'])

<svg {{ $attributes->merge(['class' => 'store-icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('arrow-right')
            <path d="M4 12h15m-6-6 6 6-6 6" />
            @break
        @case('arrow-left')
            <path d="M20 12H5m6-6-6 6 6 6" />
            @break
        @case('chevron-down')
            <path d="m6 9 6 6 6-6" />
            @break
        @case('pin')
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
            <circle cx="12" cy="10" r="2.5" />
            @break
        @case('phone')
            <path d="M7 3H4a1 1 0 0 0-1 1c0 9.4 7.6 17 17 17a1 1 0 0 0 1-1v-3l-5-2-1.5 2a14 14 0 0 1-7.5-7.5L9 8 7 3Z" />
            @break
        @case('cart')
            <path d="M3 4h2l2.1 9.2a1 1 0 0 0 1 .8h8.9a1 1 0 0 0 1-.76L18.9 7H6.1" />
            <circle cx="10" cy="18" r="1.25" />
            <circle cx="17" cy="18" r="1.25" />
            @break
        @case('user')
            <circle cx="12" cy="8" r="4" />
            <path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2" />
            @break
        @case('box')
            <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm0 9 8-4.5M12 12 4 7.5M12 12v9" />
            @break
        @case('bolt')
            <path d="m13.5 2-9 12h6l-1 8 10-12h-6l1-8Z" fill="currentColor" stroke="none" />
            @break
    @endswitch
</svg>
