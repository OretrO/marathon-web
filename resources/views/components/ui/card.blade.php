{{-- ========================================
    Blues & Boy's - Card Component
    Composant de carte réutilisable et moderne
======================================== --}}

@props([
    'variant' => 'default',
    'hover' => true,
    'padding' => 'md',
    'animated' => true
])

@php
    $baseClasses = 'bb-card';
    $variantClasses = "bb-card--{$variant}";
    $paddingClasses = "bb-card--padding-{$padding}";
    $hoverClasses = $hover ? 'bb-card--hover' : '';
    $animatedClasses = $animated ? 'bb-card--animated' : '';
    
    $classes = trim("{$baseClasses} {$variantClasses} {$paddingClasses} {$hoverClasses} {$animatedClasses}");
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    <div class="bb-card__glow"></div>
    <div class="bb-card__content">
        {{ $slot }}
    </div>
</div>
