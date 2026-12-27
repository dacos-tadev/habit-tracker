@props(['name'])
{{-- Iconos de Lucide: resources/icons/LUCIDE-LICENSE. --}}
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('check')
            <path d="M20 6 9 17l-5-5" />
            @break
        @case('plus')
            <path d="M5 12h14" />
            <path d="M12 5v14" />
            @break
    @endswitch
</svg>
