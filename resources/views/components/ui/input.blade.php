{{-- ========================================
    Blues & Boy's - Input Component
    Composant d'input réutilisable et stylé
======================================== --}}

@props([
    'type' => 'text',
    'name' => '',
    'label' => null,
    'icon' => null,
    'error' => null,
    'hint' => null,
    'required' => false
])

<div class="bb-input-group @if($error) bb-input-group--error @endif">
    @if($label)
        <label for="{{ $name }}" class="bb-input__label">
            @if($icon)
                <x-svg.icons :name="$icon" size="16" />
            @endif
            {{ $label }}
            @if($required)
                <span class="bb-input__required">*</span>
            @endif
        </label>
    @endif
    
    <div class="bb-input__wrapper">
        <input 
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $name }}"
            {{ $attributes->merge(['class' => 'bb-input']) }}
            @if($required) required @endif
        />
        <div class="bb-input__focus-ring"></div>
    </div>
    
    @if($error)
        <span class="bb-input__error">{{ $error }}</span>
    @endif
    
    @if($hint)
        <span class="bb-input__hint">
            <x-svg.icons name="lightbulb" size="14" />
            {{ $hint }}
        </span>
    @endif
</div>
