<x-layouts.app title="Dasbor Emisi Karbon — C-Metric">
    @php
        $isGuest = auth()->guest();
        $maxMonth = max(1, collect($monthly_trend)->max('total') ?? 1);
        $changeSubtitle = $summary['change_percent'] !== null
            ? ($summary['change_percent'] < 0 ? 'Turun ' . abs($summary['change_percent']) . '%' : '+' . $summary['change_percent'] . '%') . ' dari ' . $summary['previous_period_code']
            : 'Belum ada periode pembanding';
        $topSourcesCollection = collect($top_sources)->take(4)->values();
        $sourceColors = ['bg-scope-2', 'bg-scope-1', 'bg-secondary', 'bg-scope-3'];
        $trendCount = count($monthly_trend);
    @endphp

    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-8 flex flex-col gap-6">
        {{-- Page Header --}}
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="text-[28px] font-bold leading-9 tracking-[-0.015em] text-tertiary">Dasbor Emisi Karbon</h1>
                <p class="text-sm text-on-surface-variant">
                    @if ($isGuest)
                        Pratinjau ringkasan jejak karbon operasional (data contoh) &mdash; Tahun <span class="tabular-nums font-semibold text-on-surface">{{ $period_code ?? '-' }}</span>.
                    @else
                        Ringkasan jejak karbon operasional {{ $company->company_name ?? 'Perusahaan Anda' }} &mdash; Tahun <span class="tabular-nums font-semibold text-on-surface">{{ $period_code ?? '-' }}</span>.
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0 cm-no-print">
                <form method="GET" action="{{ route('dashboard') }}">
                    <div class="relative inline-flex items-center">
                        <select id="dashboard-period-select" name="period" aria-label="Pilih tahun"
                                class="cm-select cm-select-compact pl-4 hover:bg-surface-container-low font-semibold tabular-nums">
                            @foreach ($available_periods as $p)
                                <option value="{{ $p }}" @selected($p == $period_code)>Tahun: {{ $p }}</option>
                            @endforeach
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </form>
                <a href="{{ route('calculator.index') }}" class="inline-flex items-center justify-center gap-1.5 h-10 px-4 rounded-lg bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold cm-transition-state">
                    <span>+ Hitung Emisi Baru</span>
                </a>
            </div>
        </div>

        {{-- Preview Info Banner (Sebelum Masuk) --}}
        @if ($isGuest)
            <div class="bg-primary-container border border-outline-variant rounded-xl px-5 py-3.5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 cm-no-print">
                <div class="flex items-center gap-3">
                    <span class="w-5 h-5 rounded-full border border-on-primary-container/60 text-on-primary-container inline-flex items-center justify-center text-xs font-semibold shrink-0">i</span>
                    <p class="text-sm text-on-primary-container">
                        Anda sedang melihat pratinjau Dasbor dengan data contoh. Silakan Masuk atau Daftar Akun untuk memantau data emisi perusahaan Anda sendiri.
                    </p>
                </div>
                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center h-9 px-4 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container-low text-sm font-semibold cm-transition-state">Masuk</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center h-9 px-4 rounded-lg bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold cm-transition-state">Daftar Akun</a>
                </div>
            </div>
        @endif

        {{-- Sumber Emisi Terbesar --}}
        <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-base sm:text-lg font-semibold text-secondary">Sumber Emisi Terbesar (Tahun {{ $period_code }})</h2>
                <a href="{{ route('recommendations.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover">
                    <span>Lihat Rekomendasi &rarr;</span>
                </a>
            </div>

            @if ($topSourcesCollection->isNotEmpty())
                <div class="w-full h-3.5 rounded-full overflow-hidden flex bg-surface-variant">
                    @foreach ($topSourcesCollection as $idx => $source)
                        <div class="{{ $sourceColors[$idx % count($sourceColors)] }} h-full" style="width: {{ min(100, $source['percent']) }}%"></div>
                    @endforeach
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 pt-1">
                    @foreach ($topSourcesCollection as $idx => $source)
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2 text-sm text-on-surface-variant">
                                <span class="w-2.5 h-2.5 rounded-full {{ $sourceColors[$idx % count($sourceColors)] }} shrink-0"></span>{{ $source['category_name'] }}
                            </span>
                            <span class="text-sm font-semibold text-on-surface tabular-nums">{{ number_format((float) $source['percent'], 1, ',', '.') }}%</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-dashed border-outline-variant bg-surface-container-low/50 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-on-surface">Belum ada data emisi pada periode ini.</p>
                        <p class="mt-0.5 text-xs text-on-surface-variant">Mulai catat konsumsi listrik, bahan bakar, transportasi, atau limbah perusahaan Anda di Kalkulator Emisi.</p>
                    </div>
                    <a href="{{ route('calculator.index') }}" class="cm-no-print inline-flex items-center justify-center h-9 px-4 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-xs font-semibold shrink-0 cm-transition-state">
                        Mulai Hitung Emisi &rarr;
                    </a>
                </div>
            @endif
        </section>

        {{-- Middle Grid: Chart + Quiet 2x2 KPI Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            {{-- Left: Monthly Trend Stacked Bar Chart --}}
            <section class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col justify-between gap-6">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <h2 class="text-base sm:text-lg font-semibold text-secondary">Grafik Tren Emisi Bulanan (tCO2e)</h2>
                        <p class="text-xs text-on-surface-variant">
                            Akumulasi emisi karbon per bulan sepanjang tahun {{ $period_code }}@if ($isGuest) (data contoh)@endif.
                        </p>
                    </div>
                    <div class="flex items-center gap-4 shrink-0">
                        <span class="inline-flex items-center gap-1.5 text-xs text-on-surface-variant"><span class="w-2.5 h-2.5 rounded-full bg-scope-1"></span>Scope 1</span>
                        <span class="inline-flex items-center gap-1.5 text-xs text-on-surface-variant"><span class="w-2.5 h-2.5 rounded-full bg-scope-2"></span>Scope 2</span>
                        <span class="inline-flex items-center gap-1.5 text-xs text-on-surface-variant"><span class="w-2.5 h-2.5 rounded-full bg-scope-3"></span>Scope 3</span>
                    </div>
                </div>

                <div id="monthly-trend-chart"
                     data-trend='@json(array_values($monthly_trend))'
                     data-period-code="{{ $period_code }}"
                     class="grid gap-2 items-end h-56 pt-6 border-b border-gridline pb-2"
                     style="grid-template-columns: repeat({{ max(1, $trendCount) }}, minmax(0, 1fr));">
                    @foreach ($monthly_trend as $idx => $m)
                        @php $isLast = $idx === $trendCount - 1; @endphp
                        <button type="button"
                                data-month-index="{{ $idx }}"
                                aria-pressed="{{ $isLast ? 'true' : 'false' }}"
                                class="month-bar-btn flex flex-col items-center gap-1.5 h-full justify-end cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-t-md px-1 pt-2 pb-1 cm-transition-state {{ $isLast ? 'bg-tertiary-container/35 border border-tertiary/40 border-b-4 border-b-tertiary' : 'border border-transparent hover:bg-surface-container-low/60' }}">
                            <span class="month-bar-total text-[11px] {{ $isLast ? 'font-semibold text-tertiary' : 'text-on-surface-variant' }} tabular-nums">
                                {{ number_format((float) $m['total'], 2, ',', '.') }}{{ $isLast ? '*' : '' }}
                            </span>
                            <div class="month-bar-stack w-5 sm:w-6 rounded-t overflow-hidden flex flex-col-reverse {{ $isLast ? 'ring-2 ring-tertiary ring-offset-1' : '' }}" style="height: 70%;">
                                <div class="bg-scope-1 w-full" style="height: {{ ($m['scope1'] / $maxMonth) * 100 }}%" title="Scope 1: {{ $m['scope1'] }}"></div>
                                <div class="bg-scope-2 w-full" style="height: {{ ($m['scope2'] / $maxMonth) * 100 }}%" title="Scope 2: {{ $m['scope2'] }}"></div>
                                <div class="bg-scope-3 w-full" style="height: {{ ($m['scope3'] / $maxMonth) * 100 }}%" title="Scope 3: {{ $m['scope3'] }}"></div>
                            </div>
                            <span class="month-bar-label text-[11px] {{ $isLast ? 'font-semibold text-tertiary' : 'text-on-surface-variant' }}">{{ $m['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs text-on-surface-variant">
                        Klik salah satu bulan pada grafik untuk melihat rincian angka bulan tersebut di panel samping.
                    </p>
                    @if (! $isGuest)
                        <button type="button"
                                id="kpi-reset-yearly-btn"
                                class="hidden cm-no-print text-xs font-semibold text-primary hover:text-primary-hover underline cursor-pointer">
                            Lihat Total Tahun {{ $period_code }}
                        </button>
                    @endif
                </div>
            </section>

            {{-- Right: Quiet 2x2 KPI Grid --}}
            <div id="kpi-summary-panel"
                 data-yearly-summary='@json([
                     "total_label" => $isGuest ? "Total bulan Desember" : "Total Tahun " . $period_code,
                     "total_value" => number_format($summary["total_co2e"], 2, ",", ".") . " tCO2e",
                     "total_sub" => $changeSubtitle,
                     "s1_label" => "Scope 1 · " . ($isGuest ? "Bulan Desember" : "Langsung"),
                     "s1_value" => number_format($summary["scope1"]["total"], 2, ",", ".") . " tCO2e",
                     "s1_sub" => $summary["scope1"]["percent"] . "% dari total " . ($isGuest ? "Desember" : "emisi"),
                     "s2_label" => "Scope 2 · " . ($isGuest ? "Bulan Desember" : "Energi"),
                     "s2_value" => number_format($summary["scope2"]["total"], 2, ",", ".") . " tCO2e",
                     "s2_sub" => $summary["scope2"]["percent"] . "% dari total " . ($isGuest ? "Desember" : "emisi"),
                     "s3_label" => "Scope 3 · " . ($isGuest ? "Bulan Desember" : "Rantai Nilai"),
                     "s3_total" => (float) $summary["scope3"]["total"],
                     "s3_value" => $summary["scope3"]["total"] > 0 ? number_format($summary["scope3"]["total"], 2, ",", ".") . " tCO2e" : "Belum dikirim",
                     "s3_sub" => $summary["scope3"]["total"] > 0 ? $summary["scope3"]["percent"] . "% dari total " . ($isGuest ? "Desember" : "emisi") : "Menunggu data " . ($isGuest ? "Desember " : "") . $period_code,
                 ])'
                 class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4 items-stretch">
                <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between gap-2">
                        <span id="kpi-total-label" class="text-sm text-on-surface-variant">{{ $isGuest ? 'Total bulan Desember' : 'Total Tahun ' . $period_code }}</span>
                        <span class="text-xs font-semibold text-on-surface-variant">CO2e</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <p id="kpi-total-value" class="text-[28px] leading-9 font-bold tracking-[-0.02em] text-on-surface tabular-nums">{{ number_format($summary['total_co2e'], 2, ',', '.') }} tCO2e</p>
                        <p id="kpi-total-sub" class="text-xs text-on-surface-variant tabular-nums">{{ $changeSubtitle }}</p>
                    </div>
                    <span class="text-sm invisible select-none" aria-hidden="true">&nbsp;</span>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex flex-col justify-between gap-4">
                    <span id="kpi-s1-label" class="text-sm text-on-surface-variant">Scope 1 &middot; {{ $isGuest ? 'Bulan Desember' : 'Langsung' }}</span>
                    <div class="flex flex-col gap-1">
                        <p id="kpi-s1-value" class="text-[28px] leading-9 font-bold tracking-[-0.02em] text-on-surface tabular-nums">{{ number_format($summary['scope1']['total'], 2, ',', '.') }} tCO2e</p>
                        <p id="kpi-s1-sub" class="text-xs text-on-surface-variant tabular-nums">{{ $summary['scope1']['percent'] }}% dari total {{ $isGuest ? 'Desember' : 'emisi' }}</p>
                    </div>
                    <a href="{{ route('calculator.category', ['scope' => 1, 'category' => 'kendaraan-operasional', 'period' => $period_code]) }}" class="text-sm font-semibold text-primary underline hover:text-primary-hover">Lihat Rincian Data</a>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex flex-col justify-between gap-4">
                    <span id="kpi-s2-label" class="text-sm text-on-surface-variant">Scope 2 &middot; {{ $isGuest ? 'Bulan Desember' : 'Energi' }}</span>
                    <div class="flex flex-col gap-1">
                        <p id="kpi-s2-value" class="text-[28px] leading-9 font-bold tracking-[-0.02em] text-on-surface tabular-nums">{{ number_format($summary['scope2']['total'], 2, ',', '.') }} tCO2e</p>
                        <p id="kpi-s2-sub" class="text-xs text-on-surface-variant tabular-nums">{{ $summary['scope2']['percent'] }}% dari total {{ $isGuest ? 'Desember' : 'emisi' }}</p>
                    </div>
                    <a href="{{ route('calculator.category', ['scope' => 2, 'category' => 'listrik-kantor', 'period' => $period_code]) }}" class="text-sm font-semibold text-primary underline hover:text-primary-hover">Lihat Rincian Data</a>
                </article>

                <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex flex-col justify-between gap-4">
                    <span id="kpi-s3-label" class="text-sm text-on-surface-variant">Scope 3 &middot; {{ $isGuest ? 'Bulan Desember' : 'Rantai Nilai' }}</span>
                    <div class="flex flex-col gap-1">
                        @if ($summary['scope3']['total'] > 0)
                            <p id="kpi-s3-value" class="text-[28px] leading-9 font-bold tracking-[-0.02em] text-on-surface tabular-nums">{{ number_format($summary['scope3']['total'], 2, ',', '.') }} tCO2e</p>
                            <p id="kpi-s3-sub" class="text-xs text-on-surface-variant tabular-nums">{{ $summary['scope3']['percent'] }}% dari total {{ $isGuest ? 'Desember' : 'emisi' }}</p>
                        @else
                            <p id="kpi-s3-value" class="text-[22px] leading-7 font-semibold text-on-surface-variant">Belum dikirim</p>
                            <p id="kpi-s3-sub" class="text-xs text-on-surface-variant">Menunggu data {{ $isGuest ? 'Desember ' : '' }}{{ $period_code }}</p>
                        @endif
                    </div>
                    <a href="{{ route('calculator.category', ['scope' => 3, 'category' => 'barang-jasa-dibeli', 'period' => $period_code]) }}" class="text-sm font-semibold text-primary underline hover:text-primary-hover">Lihat Rincian Data</a>
                </article>
            </div>
        </div>

        {{-- Riwayat Pelaporan Bulanan --}}
        <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col gap-5">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <h2 class="text-base sm:text-lg font-semibold text-secondary">Riwayat Pelaporan Bulanan ({{ $period_code }})</h2>
                    <p class="text-sm text-on-surface-variant">
                        @if ($isGuest)
                            Rekapitulasi contoh pengiriman data Scope 1, Scope 2, dan Scope 3 per bulan pada tahun {{ $period_code }}.
                        @else
                            Catatan aktivitas perhitungan terbaru untuk pelaporan tahunan.
                        @endif
                    </p>
                </div>

                @if ($isGuest)
                    <a href="{{ route('login') }}" class="cm-no-print inline-flex items-center justify-center gap-2 h-10 px-4 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container-low text-sm font-semibold shrink-0 cm-transition-state">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-on-surface-variant" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        <span>Unduh Ringkasan</span>
                    </a>
                @else
                    <button type="button" id="dashboard-print-btn" class="cm-no-print inline-flex items-center justify-center gap-2 h-10 px-4 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container-low text-sm font-semibold shrink-0 cursor-pointer cm-transition-state">
                        <span>Unduh Ringkasan</span>
                    </button>
                @endif
            </div>

            <div class="overflow-x-auto border border-outline-variant rounded-lg">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-surface-container border-b border-outline-variant">
                            @if ($isGuest)
                                <th class="py-3 px-4 font-semibold text-on-surface-variant">Bulan</th>
                                <th class="py-3 px-4 font-semibold text-on-surface-variant text-right">Scope 1</th>
                                <th class="py-3 px-4 font-semibold text-on-surface-variant text-right">Scope 2</th>
                                <th class="py-3 px-4 font-semibold text-on-surface-variant text-right">Scope 3</th>
                                <th class="py-3 px-4 font-semibold text-on-surface-variant text-right">Total</th>
                                <th class="py-3 px-4 font-semibold text-on-surface-variant">Status</th>
                            @else
                                <th class="py-3 px-4 font-semibold text-on-surface-variant">Periode</th>
                                <th class="py-3 px-4 font-semibold text-on-surface-variant">Kategori &amp; Aktivitas</th>
                                <th class="py-3 px-4 font-semibold text-on-surface-variant">Scope</th>
                                <th class="py-3 px-4 font-semibold text-on-surface-variant text-right">Emisi (tCO2e)</th>
                                <th class="py-3 px-4 font-semibold text-on-surface-variant">Status</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($recent_entries as $row)
                            <tr class="hover:bg-surface-container-low cm-transition-state">
                                @if ($isGuest)
                                    <td class="py-3.5 px-4 font-medium text-on-surface">{{ $row['period'] }}</td>
                                    <td class="py-3.5 px-4 text-on-surface text-right tabular-nums">{{ number_format((float) ($row['scope1'] ?? 0), 2, ',', '.') }} tCO2e</td>
                                    <td class="py-3.5 px-4 text-on-surface text-right tabular-nums">{{ number_format((float) ($row['scope2'] ?? 0), 2, ',', '.') }} tCO2e</td>
                                    <td class="py-3.5 px-4 text-right tabular-nums {{ ($row['scope3'] ?? null) === null ? 'text-on-surface-variant' : 'text-on-surface' }}">
                                        {{ ($row['scope3'] ?? null) === null ? 'Belum dikirim' : number_format((float) $row['scope3'], 2, ',', '.') . ' tCO2e' }}
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-on-surface text-right tabular-nums">{{ number_format((float) $row['co2e_ton'], 2, ',', '.') }} tCO2e</td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold {{ $row['status'] === 'final' ? 'bg-tertiary-container text-on-tertiary-container' : 'bg-warning-container text-on-warning-container' }}">
                                            {{ $row['status_label'] }}
                                        </span>
                                    </td>
                                @else
                                    <td class="py-3.5 px-4 text-on-surface-variant tabular-nums">{{ $row['period'] }}</td>
                                    <td class="py-3.5 px-4">
                                        <p class="font-semibold text-on-surface">{{ $row['title'] }}</p>
                                        <p class="text-xs text-on-surface-variant">{{ $row['category_name'] }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 text-on-surface-variant">{{ $row['scope_label'] }}</td>
                                    <td class="py-3.5 px-4 font-bold text-on-surface text-right tabular-nums">{{ number_format($row['co2e_ton'], 2, ',', '.') }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $row['status'] === 'final' ? 'bg-tertiary-container text-on-tertiary-container' : 'bg-warning-container text-on-warning-container' }}">
                                            {{ $row['status_label'] }}
                                        </span>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-on-surface-variant">Belum ada riwayat input emisi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</x-layouts.app>
