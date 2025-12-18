{{-- ===================================================================
   COMPOSANTS SVG - THÈME BLUES
   Icônes stylisées inspirées du moodboard pour le thème blues
   =================================================================== --}}

{{-- Guitare électrique stylisée --}}
@php
    $guitarColor = $color ?? '#016ad2';
    $guitarSize = $size ?? 24;
@endphp

@if($icon === 'guitar')
<svg xmlns="http://www.w3.org/2000/svg" width="{{ $guitarSize }}" height="{{ $guitarSize }}" viewBox="0 0 24 24" fill="none" stroke="{{ $guitarColor }}" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="blues-icon-guitar">
    {{-- Corps de la guitare --}}
    <path d="M8 12h8" stroke-width="2"/>
    <ellipse cx="12" cy="12" rx="4" ry="6" fill="none"/>
    {{-- Manche --}}
    <line x1="12" y1="6" x2="12" y2="18" stroke-width="1.5"/>
    {{-- Cordes --}}
    <line x1="10" y1="8" x2="10" y2="16" stroke-width="0.5" opacity="0.6"/>
    <line x1="12" y1="8" x2="12" y2="16" stroke-width="0.5" opacity="0.6"/>
    <line x1="14" y1="8" x2="14" y2="16" stroke-width="0.5" opacity="0.6"/>
    {{-- Rosette --}}
    <circle cx="12" cy="12" r="2" fill="none" stroke-width="1" opacity="0.4"/>
</svg>
@endif

{{-- Saxophone stylisé --}}
@if($icon === 'saxophone')
<svg xmlns="http://www.w3.org/2000/svg" width="{{ $size ?? 24 }}" height="{{ $size ?? 24 }}" viewBox="0 0 24 24" fill="none" stroke="{{ $color ?? '#2a1aa6' }}" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="blues-icon-saxophone">
    {{-- Corps du saxophone --}}
    <path d="M6 8c0-2 2-4 4-4s4 2 4 4v8c0 2-2 4-4 4s-4-2-4-4V8z" fill="none"/>
    {{-- Pavillon --}}
    <path d="M10 20c2 0 4-2 4-4" stroke-width="2"/>
    {{-- Clés --}}
    <circle cx="8" cy="10" r="1" fill="{{ $color ?? '#2a1aa6' }}" opacity="0.6"/>
    <circle cx="12" cy="12" r="1" fill="{{ $color ?? '#2a1aa6' }}" opacity="0.6"/>
    <circle cx="10" cy="14" r="1" fill="{{ $color ?? '#2a1aa6' }}" opacity="0.6"/>
</svg>
@endif

{{-- Note de musique stylisée --}}
@if($icon === 'note')
<svg xmlns="http://www.w3.org/2000/svg" width="{{ $size ?? 24 }}" height="{{ $size ?? 24 }}" viewBox="0 0 24 24" fill="none" stroke="{{ $color ?? '#f96600' }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="blues-icon-note">
    {{-- Note de musique --}}
    <path d="M9 18V5l12-2v13"/>
    <circle cx="6" cy="18" r="3" fill="{{ $color ?? '#f96600' }}" opacity="0.3"/>
    <circle cx="18" cy="16" r="3" fill="{{ $color ?? '#f96600' }}" opacity="0.3"/>
</svg>
@endif

{{-- Microphone vintage --}}
@if($icon === 'microphone')
<svg xmlns="http://www.w3.org/2000/svg" width="{{ $size ?? 24 }}" height="{{ $size ?? 24 }}" viewBox="0 0 24 24" fill="none" stroke="{{ $color ?? '#e9930c' }}" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="blues-icon-microphone">
    {{-- Corps du micro --}}
    <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z" fill="none"/>
    {{-- Support --}}
    <line x1="12" y1="12" x2="12" y2="22" stroke-width="2"/>
    <line x1="8" y1="22" x2="16" y2="22" stroke-width="2"/>
    {{-- Grille --}}
    <circle cx="12" cy="5" r="2" fill="none" stroke-width="1" opacity="0.5"/>
</svg>
@endif

{{-- Vinyle/Disque --}}
@if($icon === 'vinyl')
<svg xmlns="http://www.w3.org/2000/svg" width="{{ $size ?? 24 }}" height="{{ $size ?? 24 }}" viewBox="0 0 24 24" fill="none" stroke="{{ $color ?? '#412f95' }}" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="blues-icon-vinyl">
    {{-- Disque --}}
    <circle cx="12" cy="12" r="10" fill="none"/>
    {{-- Centre --}}
    <circle cx="12" cy="12" r="2" fill="{{ $color ?? '#412f95' }}"/>
    {{-- Rainures --}}
    <circle cx="12" cy="12" r="5" fill="none" stroke-width="0.5" opacity="0.3"/>
    <circle cx="12" cy="12" r="7" fill="none" stroke-width="0.5" opacity="0.3"/>
</svg>
@endif

{{-- Étoile blues (pour badges) --}}
@if($icon === 'star')
<svg xmlns="http://www.w3.org/2000/svg" width="{{ $size ?? 20 }}" height="{{ $size ?? 20 }}" viewBox="0 0 24 24" fill="{{ $color ?? '#e2c000' }}" stroke="{{ $color ?? '#e2c000' }}" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="blues-icon-star">
    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
</svg>
@endif
