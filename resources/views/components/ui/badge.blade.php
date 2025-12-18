{{-- ========================================
    Blues & Boy's - Badge Component
    Composant de badge réutilisable
======================================== --}}

@props([
    'variant' => 'default',
    'size' => 'md',
    'icon' => null,
    'pulse' => false
])

@php
    $baseClasses = 'bb-badge';
    $variantClasses = "bb-badge--{$variant}";
    $sizeClasses = "bb-badge--{$size}";
    $pulseClasses = $pulse ? 'bb-badge--pulse' : '';
    
    $classes = trim("{$baseClasses} {$variantClasses} {$sizeClasses} {$pulseClasses}");
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <x-svg.icons :name="$icon" :size="$size === 'sm' ? 10 : 12" class="bb-badge__icon" />
    @endif
    <span class="bb-badge__text">{{ $slot }}</span>
</span>
