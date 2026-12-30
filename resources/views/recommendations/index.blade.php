<x-layouts.app title="Rekomendasi Pengurangan Emisi — C-Metric">
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">REKOMENDASI PENGURANGAN EMISI</h1>
            <p class="text-sm text-slate-600">Rekomendasi aksi penurunan emisi karbon berbasis data operasional {{ $company->company_name ?? 'Perusahaan Anda' }} (SDG 13).</p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-slate-900">Rekomendasi Aksi Penurunan Emisi</h2>
                <p class="text-xs text-slate-500">Disusun otomatis dari potensi penurunan terbesar pada Scope 1, 2, dan 3 perusahaan Anda.</p>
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
                    <a href="{{ route('recommendations.index', $key === 'all' ? [] : ['scope' => $key]) }}" class="px-3 py-1.5 rounded-lg border {{ (string) $active_filter === (string) $key ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        <div class="space-y-4">
            @forelse ($recommendations as $rec)
                <x-card class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1.5 max-w-2xl">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2.5 py-0.5 rounded bg-slate-900 text-white font-semibold uppercase">{{ $rec['scope_label'] }} &bull; {{ $rec['priority_label'] }}</span>
                            @if ($rec['category_name'])
                                <span class="px-2.5 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">{{ $rec['category_name'] }}</span>
                            @endif
                        </div>
                        <h3 class="text-base font-bold text-slate-900">{{ $rec['title'] }}</h3>
                        <p class="text-sm text-slate-600">{{ $rec['description'] }}</p>
                    </div>
                    <div class="md:text-right shrink-0 md:border-l md:border-slate-200 md:pl-6">
                        <p class="text-[11px] uppercase font-semibold text-slate-500">Potensi Penurunan</p>
                        <p class="text-lg font-bold text-emerald-700">-{{ number_format($rec['estimated_reduction_tco2e'], 2, ',', '.') }} tCO₂e/thn</p>
                        <p class="text-xs text-slate-500 mt-0.5">Estimasi reduksi ~{{ number_format($rec['default_reduction_percent'], 0) }}%</p>
                    </div>
                </x-card>
            @empty
                <x-card class="p-8 text-center text-sm text-slate-500">Tidak ada rekomendasi pada filter ini.</x-card>
            @endforelse
        </div>
    </section>
</x-layouts.app>