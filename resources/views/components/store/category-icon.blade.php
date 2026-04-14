@props([
    'slug',
    'class' => 'h-6 w-6',
])

@switch($slug)
    @case('beras')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" {{ $attributes->merge(['class' => $class]) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 8.5c0-1.933 1.79-3.5 4-3.5s4 1.567 4 3.5v7c0 2.485-1.79 4.5-4 4.5s-4-2.015-4-4.5v-7Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 11c.8.667 1.467 1 2 1s1.2-.333 2-1" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 10.5c-1.333.833-2 2.167-2 4 0 3.314 2.239 6 5 6m10-10c1.333.833 2 2.167 2 4 0 3.314-2.239 6-5 6" />
        </svg>
        @break

    @case('minyak')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" {{ $attributes->merge(['class' => $class]) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 3h4v2l1.5 1.5V9H8.5V6.5L10 5V3Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 9h7v9.25A2.75 2.75 0 0 1 12.75 21h-1.5A2.75 2.75 0 0 1 8.5 18.25V9Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 13h3" />
        </svg>
        @break

    @case('gula-tepung')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" {{ $attributes->merge(['class' => $class]) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 5h10l1 4-1.5 10H7.5L6 9l1-4Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 9h6" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 13h4" />
        </svg>
        @break

    @case('mie-instan')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" {{ $attributes->merge(['class' => $class]) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 11c.75 2.667 3.083 4 7 4s6.25-1.333 7-4" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 11h16l-1.25 5.625A2 2 0 0 1 16.8 18H7.2a2 2 0 0 1-1.95-1.375L4 11Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 8c0-1 1-2 3-2s3 1 3 2" />
        </svg>
        @break

    @case('minuman')
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" {{ $attributes->merge(['class' => $class]) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 4h8l-1 14H9L8 4Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 4V2h4v2" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 9h6" />
        </svg>
        @break

    @default
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" {{ $attributes->merge(['class' => $class]) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5v-7Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12.5 20 8" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12.5 4 8" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 20v-7.5" />
        </svg>
@endswitch
