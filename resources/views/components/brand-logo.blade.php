@props(['dark' => false, 'size' => 'md'])

@php
    $iconClass = match ($size) {
        'sm' => 'h-7 w-7',
        'lg' => 'h-10 w-10',
        default => 'h-8 w-8',
    };
    $textClass = match ($size) {
        'sm' => 'text-lg',
        'lg' => 'text-2xl',
        default => 'text-xl',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 whitespace-nowrap shrink-0 select-none']) }}>
    <svg class="{{ $iconClass }} shrink-0" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M18 2.5L5.5 7.4V17.1C5.5 25.2 10.9 31.8 18 33.8C25.1 31.8 30.5 25.2 30.5 17.1V7.4L18 2.5Z"
              fill="{{ $dark ? '#1E3A5F' : '#0F294A' }}"
              stroke="{{ $dark ? '#14B8A6' : '#0D9488' }}"
              stroke-width="1.6"/>
        <path d="M18 9.2L10 13.1L18 17L26 13.1L18 9.2Z" fill="#14B8A6"/>
        <path d="M13.2 15.8V19.4C13.2 21 15.4 22.3 18 22.3C20.6 22.3 22.8 21 22.8 19.4V15.8"
              stroke="#FFFFFF"
              stroke-width="1.6"
              stroke-linecap="round"/>
        <path d="M14.3 25.2L16.9 27.7L22.2 22.4"
              stroke="#14B8A6"
              stroke-width="2.2"
              stroke-linecap="round"
              stroke-linejoin="round"/>
    </svg>
    <span class="font-display font-bold tracking-tight {{ $textClass }}">
        <span class="{{ $dark ? 'text-white' : 'text-navy-900' }}">Edu</span><span class="{{ $dark ? 'text-verity-500' : 'text-verity-600' }}">Verity</span>
    </span>
</span>
