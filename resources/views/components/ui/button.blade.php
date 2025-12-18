{{-- ========================================
    Blues & Boy's - Button Component
    Composant de bouton réutilisable et stylé
======================================== --}}

@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
    'iconPosition' => 'left',
    'loading' => false,
    'disabled' => false
])

@php
    $baseClasses = 'bb-btn';
    $variantClasses = "bb-btn--{$variant}";
    $sizeClasses = "bb-btn--{$size}";
    $stateClasses = $disabled ? 'bb-btn--disabled' : '';
    $loadingClasses = $loading ? 'bb-btn--loading' : '';
    
    $classes = trim("{$baseClasses} {$variantClasses} {$sizeClasses} {$stateClasses} {$loadingClasses}");
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }} @if($disabled) aria-disabled="true" tabindex="-1" @endif>
        @if($loading)
            <span class="bb-btn__spinner"></span>
        @endif
        @if($icon && $iconPosition === 'left')
            <x-svg.icons :name="$icon" :size="$size === 'sm' ? 14 : ($size === 'lg' ? 20 : 16)" />
        @endif
        <span class="bb-btn__text">{{ $slot }}</span>
        @if($icon && $iconPosition === 'right')
            <x-svg.icons :name="$icon" :size="$size === 'sm' ? 14 : ($size === 'lg' ? 20 : 16)" />
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }} @if($disabled) disabled @endif>
        @if($loading)
            <span class="bb-btn__spinner"></span>
        @endif
        @if($icon && $iconPosition === 'left')
            <x-svg.icons :name="$icon" :size="$size === 'sm' ? 14 : ($size === 'lg' ? 20 : 16)" />
        @endif
        <span class="bb-btn__text">{{ $slot }}</span>
        @if($icon && $iconPosition === 'right')
            <x-svg.icons :name="$icon" :size="$size === 'sm' ? 14 : ($size === 'lg' ? 20 : 16)" />
        @endif
    </button>
@endif
