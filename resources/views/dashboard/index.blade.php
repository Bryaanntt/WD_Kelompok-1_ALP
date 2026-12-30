<x-layouts.app title="Dasbor Emisi Karbon — C-Metric">
    @php
        $maxMonth = max(1, collect($monthly_trend)->max('total') ?? 1);
        $changeSubtitle = $summary['change_percent'] !== null
            ? ($summary['change_percent'] > 0 ? '+' : '') . $summary['change_percent'] . '% dibanding ' . $summary['previous_period_code']
            : 'Belum ada periode pembanding';
        $scopeLabels = [1 => 'Langsung', 2 => 'Energi', 3 => 'Rantai Nilai'];
    @endphp

    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        {{-- Header dan filter periode --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">DASBOR EMISI KARBON</h1>
                <p class="text-sm text-slate-600">
                    Ringkasan jejak karbon operasional {{ $company->company_name ?? 'Perusahaan Anda' }} &mdash; Periode {{ $period_code ?? '-' }}.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('dashboard') }}">
                    <select name="period" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        @foreach ($available_periods as $p)
                            <option value="{{ $p }}" @selected($p == $period_code)>Periode: {{ $p }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('calculator.index') }}" class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">+ Hitung Emisi Baru</a>
            </div>
        </div>

        {{-- Kartu ringkasan --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card label="Total Emisi" :value="number_format($summary['total_co2e'], 2, ',', '.') . ' tCO₂e'" :subtitle="$changeSubtitle" />
            @foreach ($scopeLabels as $number => $name)
                <x-stat-card
                    :label="'Scope ' . $number . ' — ' . $name"
                    :value="number_format($summary['scope' . $number]['total'], 2, ',', '.') . ' tCO₂e'"
                    :subtitle="$summary['scope' . $number]['percent'] . '% dari total emisi'"
                />
            @endforeach
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            {{-- Grafik tren bulanan --}}
            <x-card>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="font-bold text-slate-900">Tren Emisi Bulanan (tCO₂e)</h2>
                        <p class="text-xs text-slate-500">Akumulasi Scope 1, 2, dan 3 sepanjang periode {{ $period_code ?? '-' }}.</p>
                    </div>
                    <div class="flex items-center gap-3 text-[11px] text-slate-600">
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-slate-900"></span>Scope 1</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-slate-500"></span>Scope 2</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span>Scope 3</span>
                    </div>
                </div>
                <div class="h-48 flex items-end justify-between gap-2 pt-4">
                    @foreach ($monthly_trend as $m)
                        <div class="flex-1 flex flex-col items-center h-full justify-end">
                            <div class="w-full max-w-[22px] flex flex-col-reverse rounded-t overflow-hidden bg-slate-100" style="height: 85%;">
                                <div class="bg-slate-900 w-full" style="height: {{ ($m['scope1'] / $maxMonth) * 100 }}%" title="Scope 1: {{ $m['scope1'] }}"></div>
                                <div class="bg-slate-500 w-full" style="height: {{ ($m['scope2'] / $maxMonth) * 100 }}%" title="Scope 2: {{ $m['scope2'] }}"></div>
                                <div class="bg-slate-300 w-full" style="height: {{ ($m['scope3'] / $maxMonth) * 100 }}%" title="Scope 3: {{ $m['scope3'] }}"></div>
                            </div>
                            <span class="mt-2 text-[11px] text-slate-500">{{ $m['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </x-card>

            {{-- Sumber emisi terbesar --}}
            <x-card class="flex flex-col justify-between">
                <div>
                    <h2 class="font-bold text-slate-900">Sumber Emisi Terbesar</h2>
                    <p class="text-xs text-slate-500 mb-4">Kontribusi per kategori operasional.</p>
                    <div class="space-y-3">
                        @forelse (collect($top_sources)->take(5) as $source)
                            <div>
                                <div class="flex justify-between text-xs font-medium text-slate-700 mb-1">
                                    <span>{{ $source['category_name'] }} (Scope {{ $source['scope'] }})</span>
                                    <span>{{ $source['percent'] }}%</span>
                                </div>
                                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-slate-800 rounded-full" style="width: {{ min(100, $source['percent']) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada data emisi pada periode ini.</p>
                        @endforelse
                    </div>
                </div>
                <div class="mt-6 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-600">Fokus penurunan utama: <strong>{{ $summary['dominant_scope'] ? 'Scope ' . $summary['dominant_scope'] : '-' }}</strong></span>
                    <a href="{{ route('recommendations.index') }}" class="font-semibold text-slate-900 hover:underline">Lihat Rekomendasi &rarr;</a>
                </div>
            </x-card>
        </div>

        {{-- Riwayat input --}}
        <x-card>
            <h2 class="font-bold text-slate-900">Riwayat Input &amp; Laporan Emisi</h2>
            <p class="text-xs text-slate-500 mb-4">Catatan aktivitas perhitungan terbaru untuk pelaporan tahunan.</p>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-2 pr-3">Periode</th>
                            <th class="py-2 pr-3">Kategori &amp; Aktivitas</th>
                            <th class="py-2 pr-3">Scope</th>
                            <th class="py-2 pr-3">Emisi (tCO₂e)</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recent_entries as $row)
                            <tr>
                                <td class="py-2.5 pr-3 text-slate-600">{{ $row['period'] }}</td>
                                <td class="py-2.5 pr-3">
                                    <p class="font-medium text-slate-900">{{ $row['title'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $row['category_name'] }}</p>
                                </td>
                                <td class="py-2.5 pr-3 text-slate-700">{{ $row['scope_label'] }}</td>
                                <td class="py-2.5 pr-3 font-semibold text-slate-900">{{ number_format($row['co2e_ton'], 2, ',', '.') }}</td>
                                <td class="py-2.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $row['status'] === 'final' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $row['status_label'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-500">Belum ada riwayat input emisi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </section>
</x-layouts.app>