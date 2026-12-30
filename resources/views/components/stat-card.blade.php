@props([
    'label',
    'value',
    'subtitle' => null,
])

<div class="bg-white p-5 rounded-xl border border-slate-200">
    <p class="text-xs font-semibold uppercase text-slate-500">{{ $label }}</p>
    <p class="mt-2 text-2xl font-bold text-slate-900">{{ $value }}</p>
    @if ($subtitle)
        <p class="mt-1 text-xs text-slate-500">{{ $subtitle }}</p>
    @endif
</div>