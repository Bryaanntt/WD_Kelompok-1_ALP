@props([
    'variant' => 'field',
])

@php
    $variantClasses = $variant === 'compact'
        ? 'cm-select cm-select-compact'
        : 'cm-select cm-select-field';
    $wrapperClasses = $variant === 'compact'
        ? 'relative inline-flex items-center'
        : 'relative flex items-center';
@endphp

<div class="{{ $wrapperClasses }}">
    <select {{ $attributes->merge(['class' => $variantClasses]) }}>
        {{ $slot }}
    </select>
    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true">
        <path d="m6 9 6 6 6-6" />
    </svg>
</div>
