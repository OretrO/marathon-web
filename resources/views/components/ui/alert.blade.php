{{-- ========================================
    Blues & Boy's - Alert Component
    Composant d'alerte réutilisable avec animations
======================================== --}}

@props([
    'type' => 'info',
    'dismissible' => false,
    'icon' => null
])

@php
    $icons = [
        'success' => 'check',
        'error' => 'info',
        'warning' => 'info',
        'info' => 'info'
    ];
    
    $iconName = $icon ?? ($icons[$type] ?? 'info');
@endphp

<div {{ $attributes->merge(['class' => "bb-alert bb-alert--{$type}"]) }} role="alert">
    <div class="bb-alert__icon">
        <x-svg.icons :name="$iconName" size="20" />
    </div>
    <div class="bb-alert__content">
        {{ $slot }}
    </div>
    @if($dismissible)
        <button type="button" class="bb-alert__close" aria-label="Fermer">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    @endif
</div>
