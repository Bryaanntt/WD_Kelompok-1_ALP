@props([
    'message' => '',
])

<div {{ $attributes->merge(['class' => 'cm-no-print rounded-xl border border-primary/20 bg-primary-container/40 px-5 py-3.5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4']) }}>
    <div class="flex items-center gap-3 text-sm text-on-surface">
        <span class="w-5 h-5 rounded-full border border-on-surface-variant/60 text-on-surface-variant inline-flex items-center justify-center text-xs font-semibold shrink-0" aria-hidden="true">i</span>
        <p>{{ $slot->isNotEmpty() ? $slot : $message }}</p>
    </div>
    <div class="flex items-center gap-2.5 shrink-0">
        <a href="{{ route('login') }}" class="inline-flex items-center justify-center h-9 px-4 rounded-lg border border-outline-variant bg-surface-container-lowest text-sm font-semibold text-on-surface hover:bg-surface-container-low cm-transition-state">
            Masuk
        </a>
        <a href="{{ route('register') }}" class="inline-flex items-center justify-center h-9 px-4 rounded-lg bg-primary hover:bg-primary-hover text-sm font-semibold text-on-primary cm-transition-state">
            Daftar Akun
        </a>
    </div>
</div>
