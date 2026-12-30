<x-layouts.app title="Rekomendasi Pengurangan Emisi — C-Metric">
    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-8 space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-[22px] sm:text-[28px] font-bold leading-7 sm:leading-9 tracking-[-0.015em] text-on-surface">Rekomendasi Pengurangan Emisi</h1>
                <p class="mt-1 text-sm text-on-surface-variant">
                    Rekomendasi aksi penurunan emisi karbon berbasis data operasional {{ $company->company_name ?? 'Perusahaan Anda' }} (SDG 13).
                </p>
            </div>
            <span class="px-3 py-1 rounded-md bg-tertiary-container text-on-tertiary-container text-xs font-semibold">Direkomendasikan</span>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Rekomendasi Aksi Penurunan Emisi</h2>
                <p class="text-xs text-on-surface-variant">Disusun otomatis dari potensi penurunan terbesar pada Scope 1, 2, dan 3 perusahaan Anda.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                @php
                    $tabs = [
                        'all' => 'Semua (' . $counts['all'] . ')',
                        '1' => 'Scope 1 (' . $counts['scope1'] . ')',
                        '2' => 'Scope 2 (' . $counts['scope2'] . ')',
                        '3' => 'Scope 3 (' . $counts['scope3'] . ')',
                    ];
                @endphp
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('recommendations.index', $key === 'all' ? [] : ['scope' => $key]) }}"
                       class="px-3.5 py-2 rounded-lg border tabular-nums cm-transition-state {{ (string) $active_filter === (string) $key ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="space-y-4">
            @forelse ($recommendations as $rec)
                @php
                    $priorityBadge = match (strtolower((string) ($rec['priority_label'] ?? ''))) {
                        'tinggi', 'high', 'prioritas tinggi' => 'bg-error-container text-on-error-container',
                        'sedang', 'medium', 'prioritas sedang' => 'bg-warning-container text-on-warning-container',
                        default => 'bg-secondary-container text-on-secondary-container',
                    };
                @endphp
                <x-card class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-2 max-w-2xl">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2.5 py-0.5 rounded-md bg-secondary-container text-on-secondary-container font-semibold uppercase tracking-[0.05em]">
                                {{ $rec['scope_label'] }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-md {{ $priorityBadge }} font-semibold uppercase tracking-[0.05em]">
                                {{ $rec['priority_label'] }}
                            </span>
                            @if ($rec['category_name'])
                                <span class="px-2.5 py-0.5 rounded-md bg-surface-container-low border border-outline-variant text-on-surface-variant font-medium">
                                    {{ $rec['category_name'] }}
                                </span>
                            @endif
                        </div>
                        <h3 class="text-base font-bold text-on-surface">{{ $rec['title'] }}</h3>
                        <p class="text-sm leading-5 text-on-surface-variant">{{ $rec['description'] }}</p>
                    </div>
                    <div class="md:text-right shrink-0 md:border-l md:border-outline-variant md:pl-6">
                        <p class="text-xs uppercase tracking-[0.05em] font-semibold text-on-surface-variant">Potensi Penurunan</p>
                        <p class="mt-1 text-xl font-bold text-tertiary tabular-nums">-{{ number_format($rec['estimated_reduction_tco2e'], 2, ',', '.') }} tCO₂e/thn</p>
                        <p class="text-xs text-on-surface-variant mt-0.5 tabular-nums">Estimasi reduksi ~{{ number_format($rec['default_reduction_percent'], 0) }}%</p>
                    </div>
                </x-card>
            @empty
                <x-card class="p-8 text-center text-sm text-on-surface-variant">Tidak ada rekomendasi pada filter ini.</x-card>
            @endforelse
        </div>
    </section>
</x-layouts.app>
