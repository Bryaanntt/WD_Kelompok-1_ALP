<x-layouts.app title="Dasbor Emisi Karbon — C-Metric">
    @php
        $maxMonth = max(1, collect($monthly_trend)->max('total') ?? 1);
        $changeSubtitle = $summary['change_percent'] !== null
            ? ($summary['change_percent'] > 0 ? '+' : '') . $summary['change_percent'] . '% dibanding ' . $summary['previous_period_code']
            : 'Belum ada periode pembanding';
        $scopeMeta = [
            1 => ['name' => 'Langsung', 'accent' => 'bg-scope-1'],
            2 => ['name' => 'Energi', 'accent' => 'bg-scope-2'],
            3 => ['name' => 'Rantai Nilai', 'accent' => 'bg-scope-3'],
        ];
    @endphp

    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-8 space-y-6">
        {{-- Header dan filter periode --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-[22px] sm:text-[28px] font-bold leading-7 sm:leading-9 tracking-[-0.015em] text-on-surface">Dasbor Emisi Karbon</h1>
                <p class="mt-1 text-sm text-on-surface-variant">
                    Ringkasan jejak karbon operasional {{ $company->company_name ?? 'Perusahaan Anda' }} &mdash; Periode <span class="tabular-nums font-semibold text-on-surface">{{ $period_code ?? '-' }}</span>.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('dashboard') }}">
                    <select name="period" onchange="this.form.submit()"
                            class="h-11 rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 text-sm font-medium text-on-surface tabular-nums focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 cm-transition-state">
                        @foreach ($available_periods as $p)
                            <option value="{{ $p }}" @selected($p == $period_code)>Periode: {{ $p }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('calculator.index') }}" class="h-11 inline-flex items-center px-4 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cm-transition-state">
                    + Hitung Emisi Baru
                </a>
            </div>
        </div>

        {{-- Kartu ringkasan --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card
                label="Total Emisi"
                :value="number_format($summary['total_co2e'], 2, ',', '.') . ' tCO₂e'"
                :subtitle="$changeSubtitle"
                accent="bg-tertiary"
            />
            @foreach ($scopeMeta as $number => $meta)
                <x-stat-card
                    :label="'Scope ' . $number . ' — ' . $meta['name']"
                    :value="number_format($summary['scope' . $number]['total'], 2, ',', '.') . ' tCO₂e'"
                    :subtitle="$summary['scope' . $number]['percent'] . '% dari total emisi'"
                    :accent="$meta['accent']"
                />
            @endforeach
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            {{-- Grafik tren bulanan --}}
            <x-card>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Tren Emisi Bulanan (tCO₂e)</h2>
                        <p class="text-xs text-on-surface-variant">Akumulasi Scope 1, 2, dan 3 sepanjang periode <span class="tabular-nums">{{ $period_code ?? '-' }}</span>.</p>
                    </div>
                    <div class="flex items-center gap-3 text-[11px] font-semibold text-on-surface-variant">
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-scope-1"></span>Scope 1</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-scope-2"></span>Scope 2</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-scope-3"></span>Scope 3</span>
                    </div>
                </div>
                <div class="h-48 flex items-end justify-between gap-2 pt-4 border-b border-gridline pb-2">
                    @foreach ($monthly_trend as $m)
                        <div class="flex-1 flex flex-col items-center h-full justify-end">
                            <div class="w-full max-w-[24px] flex flex-col-reverse rounded-t-md overflow-hidden bg-surface-container-low" style="height: 85%;">
                                <div class="bg-scope-1 w-full" style="height: {{ ($m['scope1'] / $maxMonth) * 100 }}%" title="Scope 1: {{ $m['scope1'] }}"></div>
                                <div class="bg-scope-2 w-full" style="height: {{ ($m['scope2'] / $maxMonth) * 100 }}%" title="Scope 2: {{ $m['scope2'] }}"></div>
                                <div class="bg-scope-3 w-full" style="height: {{ ($m['scope3'] / $maxMonth) * 100 }}%" title="Scope 3: {{ $m['scope3'] }}"></div>
                            </div>
                            <span class="mt-2 text-[11px] font-medium text-on-surface-variant tabular-nums">{{ $m['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </x-card>

            {{-- Sumber emisi terbesar --}}
            <x-card class="flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Sumber Emisi Terbesar</h2>
                    <p class="text-xs text-on-surface-variant mb-4">Kontribusi per kategori operasional.</p>
                    <div class="space-y-3.5">
                        @forelse (collect($top_sources)->take(5) as $source)
                            @php
                                $barColor = match ((int) $source['scope']) {
                                    1 => 'bg-scope-1',
                                    2 => 'bg-scope-2',
                                    default => 'bg-scope-3',
                                };
                            @endphp
                            <div>
                                <div class="flex justify-between text-xs font-semibold text-on-surface mb-1.5">
                                    <span>{{ $source['category_name'] }} <span class="text-on-surface-variant font-medium">(Scope {{ $source['scope'] }})</span></span>
                                    <span class="tabular-nums">{{ $source['percent'] }}%</span>
                                </div>
                                <div class="w-full h-2 bg-surface-variant rounded-full overflow-hidden">
                                    <div class="h-full {{ $barColor }} rounded-full" style="width: {{ min(100, $source['percent']) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-on-surface-variant">Belum ada data emisi pada periode ini.</p>
                        @endforelse
                    </div>
                </div>
                <div class="mt-6 pt-3.5 border-t border-surface-variant flex items-center justify-between text-xs">
                    <span class="text-on-surface-variant">Fokus penurunan utama: <strong class="text-on-surface">{{ $summary['dominant_scope'] ? 'Scope ' . $summary['dominant_scope'] : '-' }}</strong></span>
                    <a href="{{ route('recommendations.index') }}" class="font-semibold text-primary hover:text-primary-hover hover:underline">Lihat Rekomendasi &rarr;</a>
                </div>
            </x-card>
        </div>

        {{-- Riwayat input --}}
        <x-card>
            <h2 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Riwayat Input &amp; Laporan Emisi</h2>
            <p class="text-xs text-on-surface-variant mb-4">Catatan aktivitas perhitungan terbaru untuk pelaporan tahunan.</p>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs font-semibold uppercase tracking-[0.05em] text-on-surface-variant border-b border-outline-variant">
                        <tr>
                            <th class="py-2.5 pr-3">Periode</th>
                            <th class="py-2.5 pr-3">Kategori &amp; Aktivitas</th>
                            <th class="py-2.5 pr-3">Scope</th>
                            <th class="py-2.5 pr-3">Emisi (tCO₂e)</th>
                            <th class="py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-variant">
                        @forelse ($recent_entries as $row)
                            <tr>
                                <td class="py-3 pr-3 text-on-surface-variant tabular-nums">{{ $row['period'] }}</td>
                                <td class="py-3 pr-3">
                                    <p class="font-semibold text-on-surface">{{ $row['title'] }}</p>
                                    <p class="text-xs text-on-surface-variant">{{ $row['category_name'] }}</p>
                                </td>
                                <td class="py-3 pr-3 text-on-surface-variant">{{ $row['scope_label'] }}</td>
                                <td class="py-3 pr-3 font-bold text-on-surface tabular-nums">{{ number_format($row['co2e_ton'], 2, ',', '.') }}</td>
                                <td class="py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $row['status'] === 'final' ? 'bg-tertiary-container text-on-tertiary-container' : 'bg-warning-container text-on-warning-container' }}">
                                        {{ $row['status_label'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-on-surface-variant">Belum ada riwayat input emisi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </section>
</x-layouts.app>
