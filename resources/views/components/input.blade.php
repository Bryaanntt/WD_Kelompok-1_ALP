@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
])

<div>
    <label for="{{ $name }}" class="block text-xs font-semibold uppercase tracking-[0.05em] text-on-surface-variant">
        {{ $label }}
    </label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $type === 'password' ? '' : old($name, $value) }}"
        {{ $attributes->merge([
            'class' => 'mt-1.5 w-full h-11 rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 cm-transition-state' . ($type === 'number' ? ' tabular-nums' : ''),
        ]) }}
    >
    @error($name)
        <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
    @enderror
</div>
