<x-layouts.app title="Target dan Rekomendasi — C-Metric">
    @php
        $isGuest = auth()->guest();
        $hasBannerImage = file_exists(public_path('images/calculator-banner.jpg'));
        $tabs = [
            'all' => 'Semua (' . $counts['all'] . ')',
            '1' => 'Scope 1',
            '2' => 'Scope 2',
            '3' => 'Scope 3',
        ];
    @endphp

    {{-- Page Title Banner --}}
    <section class="relative overflow-hidden w-full bg-surface-container-low border-b border-outline-variant py-10 px-6 lg:px-12 text-center">
        @if ($hasBannerImage)
            <img src="{{ asset('images/calculator-banner.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover object-bottom pointer-events-none">
        @endif
        <div class="relative z-10 max-w-7xl mx-auto">
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-9 tracking-[-0.015em] text-tertiary">
                Target dan Rekomendasi
            </h1>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-8 space-y-6">
        {{-- Preview Info Banner (Sebelum Masuk) --}}
        @if ($isGuest)
            <div class="rounded-xl border border-primary/20 bg-primary-container/40 px-5 py-3.5 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3 text-sm text-on-surface">
                    <span class="w-5 h-5 rounded-full border border-on-surface-variant/60 text-on-surface-variant inline-flex items-center justify-center text-xs font-semibold shrink-0">i</span>
                    <p>
                        Anda dapat menelusuri rekomendasi aksi per Scope. Untuk menerapkan rencana aksi ke target perusahaan, silakan masuk terlebih dahulu.
                    </p>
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
        @endif

        {{-- Header & Filter Scope --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold leading-6 tracking-[-0.005em] text-on-surface">Rekomendasi Aksi Penurunan Emisi</h2>
                <p class="mt-0.5 text-sm text-on-surface-variant">
                    @if ($isGuest)
                        Disusun berdasarkan kontribusi emisi terbesar pada Scope 1, 2, dan 3.
                    @else
                        Disusun berdasarkan kontribusi emisi terbesar pada Scope 1, 2, dan 3 untuk {{ $company->company_name ?? 'Perusahaan Anda' }}.
                    @endif
                </p>
            </div>

            <div class="inline-flex flex-wrap items-center gap-1 rounded-xl border border-outline-variant bg-surface-container-lowest p-1 text-xs font-semibold">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('recommendations.index', $key === 'all' ? [] : ['scope' => $key]) }}"
                       class="px-3.5 py-2 rounded-lg tabular-nums cm-transition-state {{ (string) $active_filter === (string) $key ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        {{ $label }}
                    </a>
                @endforeach
                <button type="button" id="saved-filter-btn"
                        data-all-url="{{ route('recommendations.index') }}"
                        data-is-filtered="{{ (string) $active_filter !== 'all' ? 'true' : 'false' }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface tabular-nums cursor-pointer cm-transition-state">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                    <span>Tersimpan (<span id="saved-count">0</span>)</span>
                </button>
            </div>
        </div>

        {{-- Ringkasan Total Potensi Penurunan Rencana Terpilih --}}
        @if (! $isGuest)
            <div id="saved-summary-banner" class="hidden rounded-xl border border-tertiary/25 bg-tertiary-container/45 px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 text-sm">
                <span class="text-on-tertiary-container font-medium">
                    Total potensi penurunan dari <strong id="saved-summary-count">0</strong> rencana terpilih:
                </span>
                <strong id="saved-summary-total" class="text-tertiary font-bold text-base tabular-nums">-0,00 tCO2e/thn</strong>
            </div>
        @endif

        {{-- Daftar Kartu Rekomendasi --}}
        <div id="recommendations-list"
             @if (! $isGuest) data-storage-key="cmetric_saved_plans_{{ $company->id ?? 'company' }}" @endif
             class="space-y-4">
            @forelse ($recommendations as $idx => $rec)
                @php
                    $priorityLower = strtolower((string) ($rec['priority_label'] ?? ''));
                    $priorityBadge = match (true) {
                        str_contains($priorityLower, 'tinggi') || str_contains($priorityLower, 'high') => 'bg-error-container text-on-error-container',
                        str_contains($priorityLower, 'sedang') || str_contains($priorityLower, 'medium') => 'bg-warning-container text-on-warning-container',
                        default => 'bg-secondary-container text-on-secondary-container',
                    };
                    $recKey = (string) ($rec['id'] ?? md5(($rec['title'] ?? '') . $idx));
                    $recReduction = (float) ($rec['estimated_reduction_tco2e'] ?? 0);
                @endphp
                <article data-rec-card data-rec-id="{{ $recKey }}" data-rec-reduction="{{ $recReduction }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="space-y-2 max-w-2xl">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2.5 py-1 rounded-full {{ $priorityBadge }} font-semibold">
                                {{ $rec['scope_label'] }} &middot; {{ $rec['priority_label'] }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-on-surface">{{ $rec['title'] }}</h3>
                        <p class="text-sm leading-5 text-on-surface-variant">{{ $rec['description'] }}</p>
                    </div>

                    <div class="md:text-right shrink-0 md:border-l md:border-outline-variant md:pl-6 flex flex-col md:items-end gap-2.5">
                        <div>
                            <p class="text-xs text-on-surface-variant">Potensi penurunan</p>
                            <p class="mt-0.5 text-xl font-bold text-on-surface tabular-nums">-{{ number_format($rec['estimated_reduction_tco2e'], 2, ',', '.') }} tCO2e/thn</p>
                        </div>

                        @if ($isGuest)
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cm-transition-state">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                                <span>Terapkan Rencana</span>
                            </a>
                        @else
                            <button type="button" data-save-plan data-rec-id="{{ $recKey }}"
                                    class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cursor-pointer cm-transition-state">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                                <span data-save-label>Terapkan Rencana</span>
                            </button>
                        @endif
                    </div>
                </article>
            @empty
                <x-card class="p-8 text-center text-sm text-on-surface-variant">Tidak ada rekomendasi pada filter ini.</x-card>
            @endforelse
        </div>
    </section>
</x-layouts.app>
