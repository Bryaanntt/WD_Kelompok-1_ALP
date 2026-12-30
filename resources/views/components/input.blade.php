@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
])

<div>
    <label for="{{ $name }}" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">
        {{ $label }}
    </label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $type === 'password' ? '' : old($name, $value) }}"
        {{ $attributes->merge([
            'class' => 'mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900',
        ]) }}
    >
    @error($name)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>