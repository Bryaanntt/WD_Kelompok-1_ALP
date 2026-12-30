<x-layouts.app title="Kalkulator Emisi — C-Metric">
    @php
        $slug = $active_category->slug;
        $isElectricity = in_array($slug, ['listrik-kantor', 'listrik-produksi', 'listrik-pendingin'], true);
        $isCustomFactorCategory = in_array($slug, ['proses-industri', 'pembelian-uap-panas', 'pembelian-energi-pendinginan'], true);
        $progressPercent = ($active_category->step_order / 5) * 100;
        $scopeTabs = [
            1 => ['Scope 1: Emisi Langsung', 'kendaraan-operasional'],
            2 => ['Scope 2: Emisi Tidak Langsung (Energi)', 'listrik-kantor'],
            3 => ['Scope 3: Emisi Tidak Langsung (Lainnya)', 'barang-jasa-dibeli'],
        ];
        $selectClass = 'mt-1.5 w-full h-11 rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 text-sm text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 cm-transition-state';
    @endphp

    <section class="bg-surface-container-low py-8 border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 text-center">
            <span class="inline-flex items-center px-3 py-1 rounded-md bg-secondary-container text-on-secondary-container text-xs font-semibold tracking-[0.05em] uppercase">
                Inventarisasi GRK
            </span>
            <h1 class="mt-2 text-[22px] sm:text-[28px] font-bold leading-7 sm:leading-9 tracking-[-0.015em] text-on-surface">
                Kalkulator Emisi Karbon
            </h1>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-8 space-y-6">
        {{-- Tab Scope 1, 2, 3 --}}
        <div class="grid md:grid-cols-3 rounded-xl border border-outline-variant bg-surface-container-lowest overflow-hidden text-sm font-semibold">
            @foreach ($scopeTabs as $number => [$label, $firstSlug])
                <a href="{{ route('calculator.category', ['scope' => $number, 'category' => $firstSlug, 'period' => $period_code]) }}"
                   class="py-3.5 px-4 text-center cm-transition-state {{ (int) $active_scope === $number ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Progress bar --}}
        <div>
            <p class="text-center text-xs font-semibold text-on-surface-variant mb-2 tabular-nums">
                Progress Pengisian ({{ $active_category->step_order }} / 5 Kategori) &bull; Periode: <strong class="text-on-surface">{{ $period_code }}</strong>
            </p>
            <div class="w-full h-2.5 bg-surface-variant rounded-full overflow-hidden">
                <div class="h-full bg-primary rounded-full cm-transition-state" style="width: {{ $progressPercent }}%"></div>
            </div>
        </div>

        {{-- Kartu kategori --}}
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            @foreach ($scope_categories as $cat)
                @php $isCurrent = $cat->id === $active_category->id; @endphp
                <a href="{{ route('calculator.category', ['scope' => $active_scope, 'category' => $cat->slug, 'period' => $period_code]) }}"
                   class="p-4 rounded-xl border text-center text-xs font-semibold cm-transition-state {{ $isCurrent ? 'bg-primary-container border-primary text-on-primary-container' : 'bg-surface-container-lowest border-outline-variant text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <div class="text-[11px] uppercase tracking-[0.05em] opacity-80 mb-1 tabular-nums">Langkah {{ $cat->step_order }}/5</div>
                    <div>{{ $cat->name }}</div>
                </a>
            @endforeach
        </div>

        {{-- Form kategori aktif --}}
        <x-card class="space-y-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Isi Form {{ $active_category->name }}</h2>
                    <p class="mt-1 text-sm text-on-surface-variant">{{ $active_category->description }}</p>
                </div>
                <span class="px-3 py-1 rounded-md bg-secondary-container text-on-secondary-container text-xs font-semibold uppercase tracking-[0.05em] tabular-nums">
                    Scope {{ $active_scope }} &bull; Langkah {{ $active_category->step_order }} / 5
                </span>
            </div>

            @if ($active_category->double_counting_note)
                <div class="p-3.5 rounded-lg bg-surface-container-low border border-outline-variant text-xs text-on-surface-variant">
                    &#9432; {{ $active_category->double_counting_note }}
                </div>
            @endif

            @if ($isElectricity && $active_grid_factor)
                <div class="p-3.5 rounded-lg bg-tertiary-container border border-tertiary/20 text-xs text-on-tertiary-container flex flex-wrap justify-between gap-2">
                    <span>
                        Faktor Emisi Grid Aktif: <strong class="tabular-nums">{{ number_format((float) $active_grid_factor->factor_tco2e * 1000, 2, ',', '.') }} kgCO₂e/kWh</strong>
                        &bull; {{ $active_grid_factor->name }} &bull; Sumber: {{ $active_grid_factor->source }}
                    </span>
                    <a href="{{ route('profile.edit') }}" class="underline font-semibold">Ubah di Profil Perusahaan</a>
                </div>
            @endif

            <form method="POST" action="{{ route('calculator.entries.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="period_code" value="{{ $period_code }}">
                <input type="hidden" name="category_id" value="{{ $active_category->id }}">

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-input name="title" label="Nama Aktivitas / Fasilitas / Aset" required placeholder="Contoh: Mobil dinas direksi / Lini Produksi A" />
                    <div>
                        <label for="factor_id" class="block text-xs font-semibold uppercase tracking-[0.05em] text-on-surface-variant">Faktor Emisi / Jenis Bahan Bakar / Moda</label>
                        <select id="factor_id" name="factor_id" class="{{ $selectClass }}">
                            @foreach ($factors as $factor)
                                <option value="{{ $factor->id }}" @selected(old('factor_id') == $factor->id)>
                                    {{ $factor->name }} ({{ $factor->unit }} &bull; {{ $factor->source }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Input berbeda sesuai kategori --}}
                @if ($slug === 'transportasi-distribusi')
                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-input name="weight_ton" type="number" step="0.01" min="0" required label="Berat Muatan (Ton)" />
                        <x-input name="distance_km" type="number" step="0.01" min="0" required label="Jarak Tempuh (km)" />
                    </div>
                @elseif ($slug === 'perjalanan-bisnis')
                    <div class="grid sm:grid-cols-3 gap-4">
                        <x-input name="trip_count" type="number" min="1" required label="Jumlah Perjalanan" />
                        <x-input name="avg_distance_km" type="number" step="0.01" min="0" required label="Jarak Rata-Rata (km)" />
                        <x-input name="people_count" type="number" min="1" required label="Jumlah Orang" value="1" />
                    </div>
                @elseif ($slug === 'perjalanan-karyawan')
                    <div class="grid sm:grid-cols-4 gap-4">
                        <x-input name="employee_count" type="number" min="1" required label="Jumlah Karyawan" />
                        <x-input name="one_way_distance_km" type="number" step="0.1" min="0" required label="Jarak Sekali Jalan (km)" />
                        <x-input name="work_days_per_year" type="number" min="1" max="366" required label="Hari Kerja / Tahun" value="240" />
                        <x-input name="wfh_percentage" type="number" min="0" max="100" label="WFH (%)" value="0" />
                    </div>
                @else
                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-input name="quantity" type="number" step="0.01" min="0" required label="Jumlah Konsumsi / Volume" />
                        @if ($isCustomFactorCategory)
                            <x-input name="custom_factor" type="number" step="0.000001" min="0" label="Faktor Emisi Kustom (Opsional, tCO₂e/unit)" placeholder="Kosongkan untuk faktor default" />
                        @endif
                    </div>
                @endif

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-input name="period_start" type="date" label="Periode Mulai" :value="$period_code . '-01-01'" />
                    <x-input name="period_end" type="date" label="Periode Selesai" :value="$period_code . '-12-31'" />
                </div>

                <div class="pt-4 flex flex-wrap items-center justify-between gap-3 border-t border-surface-variant">
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit" class="h-11 px-4 rounded-lg border border-primary text-primary hover:bg-primary-container/40 text-sm font-semibold cursor-pointer cm-transition-state">
                            + Tambah ke Daftar
                        </button>
                        <button type="button" onclick="document.getElementById('entries-modal').showModal()" class="h-11 px-4 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cursor-pointer cm-transition-state tabular-nums">
                            Lihat Daftar Tercatat ({{ $entries->count() }})
                        </button>
                        @if ($report && ! $report->isFinal())
                            <button type="submit" form="finalize-report-form" class="h-11 px-4 rounded-lg bg-tertiary hover:bg-tertiary-hover text-on-tertiary text-sm font-semibold cursor-pointer cm-transition-state">
                                Selesai &amp; Finalisasi Periode
                            </button>
                        @endif
                    </div>
                    <div class="text-sm font-semibold text-on-surface tabular-nums">
                        Total kategori ini: <span class="text-primary">{{ number_format($category_total_co2e, 2, ',', '.') }} tCO₂e</span>
                    </div>
                </div>
            </form>

            @if ($report && ! $report->isFinal())
                <form id="finalize-report-form" method="POST" action="{{ route('calculator.reports.finalize', $report) }}" class="hidden">
                    @csrf
                </form>
            @endif
        </x-card>
    </section>

    {{-- Modal daftar tercatat --}}
    <dialog id="entries-modal" class="m-auto w-full max-w-3xl rounded-xl p-0 border border-outline-variant bg-surface-container-lowest backdrop:bg-inverse-surface/50">
        <div class="p-6">
            <div class="flex items-start justify-between gap-4 border-b border-outline-variant pb-4">
                <div>
                    <h3 class="text-lg font-bold text-on-surface">Daftar {{ $active_category->name }} Tercatat</h3>
                    <p class="text-xs text-on-surface-variant tabular-nums">{{ $entries->count() }} item tercatat &bull; Total: {{ number_format($category_total_co2e, 2, ',', '.') }} tCO₂e</p>
                </div>
                <button type="button" onclick="document.getElementById('entries-modal').close()" class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface cursor-pointer cm-transition-state">&times;</button>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs font-semibold uppercase tracking-[0.05em] text-on-surface-variant border-b border-outline-variant">
                        <tr>
                            <th class="py-2.5 pr-3">Aktivitas / Aset</th>
                            <th class="py-2.5 pr-3">Volume</th>
                            <th class="py-2.5 pr-3">tCO₂e</th>
                            <th class="py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-variant">
                        @forelse ($entries as $item)
                            <tr>
                                <td class="py-3 pr-3 font-semibold text-on-surface">{{ $item->title }}</td>
                                <td class="py-3 pr-3 text-on-surface-variant tabular-nums">{{ number_format((float) $item->quantity, 2, ',', '.') }} {{ $item->unit }}</td>
                                <td class="py-3 pr-3 font-bold text-on-surface tabular-nums">{{ number_format((float) $item->co2e_ton, 2, ',', '.') }}</td>
                                <td class="py-3 text-right">
                                    <form method="POST" action="{{ route('calculator.entries.destroy', $item) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-error hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-on-surface-variant">Belum ada data tercatat pada kategori ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-end gap-2.5 border-t border-outline-variant pt-4">
                <button type="button" onclick="document.getElementById('entries-modal').close()" class="h-10 px-4 rounded-lg border border-outline-variant text-sm font-semibold text-on-surface-variant hover:bg-surface-container-low cursor-pointer cm-transition-state">Tutup</button>
                <a href="{{ route('dashboard', ['period' => $period_code]) }}" class="h-10 inline-flex items-center px-4 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cm-transition-state">Lihat Ringkasan di Dasbor</a>
            </div>
        </div>
    </dialog>
</x-layouts.app>
