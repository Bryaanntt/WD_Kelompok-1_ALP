@props([
    'label',
    'value',
    'subtitle' => null,
    'accent' => null,
])

<div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant flex flex-col justify-between">
    <div class="flex items-center justify-between gap-2">
        <p class="text-xs font-semibold uppercase tracking-[0.05em] text-on-surface-variant">{{ $label }}</p>
        @if ($accent)
            <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $accent }}"></span>
        @endif
    </div>
    <p class="mt-2.5 text-2xl sm:text-[28px] font-bold leading-tight tracking-[-0.02em] text-on-surface tabular-nums">{{ $value }}</p>
    @if ($subtitle)
        <p class="mt-1.5 text-xs text-on-surface-variant">{{ $subtitle }}</p>
    @endif
</div>
