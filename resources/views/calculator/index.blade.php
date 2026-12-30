<x-layouts.app title="Kalkulator Emisi — C-Metric">
    @php
        $slug = $active_category->slug;
        $isElectricity = in_array($slug, ['listrik-kantor', 'listrik-produksi', 'listrik-pendingin'], true);
        $isCustomFactorCategory = in_array($slug, ['proses-industri', 'pembelian-uap-panas', 'pembelian-energi-pendinginan'], true);
        $progressPercent = ($active_category->step_order / 5) * 100;
        $scopeTabs = [
            1 => ['SCOPE 1: Emisi Langsung', 'kendaraan-operasional'],
            2 => ['SCOPE 2: Emisi Tidak Langsung (Energi)', 'listrik-kantor'],
            3 => ['SCOPE 3: Emisi Tidak Langsung (Lainnya)', 'barang-jasa-dibeli'],
        ];
        $selectClass = 'mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white';
    @endphp

    <section class="bg-slate-200/70 py-8 border-b border-slate-300">
        <h1 class="text-center text-3xl font-bold tracking-tight text-slate-900">KALKULATOR KARBON</h1>
    </section>

    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        {{-- Tab Scope 1, 2, 3 --}}
        <div class="grid grid-cols-3 rounded-xl border border-slate-300 bg-white overflow-hidden text-sm font-semibold">
            @foreach ($scopeTabs as $number => [$label, $firstSlug])
                <a href="{{ route('calculator.category', ['scope' => $number, 'category' => $firstSlug, 'period' => $period_code]) }}"
                   class="py-3 px-2 text-center {{ (int) $active_scope === $number ? 'bg-slate-200 text-slate-900' : 'text-slate-600 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Progress bar --}}
        <div>
            <p class="text-center text-xs font-medium text-slate-600 mb-2">
                Progress Pengisian ({{ $active_category->step_order }} / 5 Kategori) &bull; Periode: <strong>{{ $period_code }}</strong>
            </p>
            <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                <div class="h-full bg-slate-800 rounded-full" style="width: {{ $progressPercent }}%"></div>
            </div>
        </div>

        {{-- Kartu kategori --}}
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            @foreach ($scope_categories as $cat)
                <a href="{{ route('calculator.category', ['scope' => $active_scope, 'category' => $cat->slug, 'period' => $period_code]) }}"
                   class="p-4 rounded-xl border text-center text-xs font-semibold transition {{ $cat->id === $active_category->id ? 'bg-slate-200 border-slate-500 text-slate-900' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                    <div class="text-[11px] text-slate-500 mb-1">Langkah {{ $cat->step_order }}/5</div>
                    <div>{{ $cat->name }}</div>
                </a>
            @endforeach
        </div>

        {{-- Form kategori aktif --}}
        <x-card class="space-y-5">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Isi Form {{ $active_category->name }}</h2>
                    <p class="text-sm text-slate-600">{{ $active_category->description }}</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-700">
                    SCOPE {{ $active_scope }} &bull; LANGKAH {{ $active_category->step_order }} / 5
                </span>
            </div>

            @if ($active_category->double_counting_note)
                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-700">
                    &#9432; {{ $active_category->double_counting_note }}
                </div>
            @endif

            @if ($isElectricity && $active_grid_factor)
                <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex flex-wrap justify-between gap-2">
                    <span>
                        Faktor Emisi Grid Aktif: <strong>{{ number_format((float) $active_grid_factor->factor_tco2e * 1000, 2, ',', '.') }} kgCO₂e/kWh</strong>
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
                        <label for="factor_id" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Faktor Emisi / Jenis Bahan Bakar / Moda</label>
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

                <div class="pt-3 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200">
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit" class="px-4 py-2 rounded-lg border border-slate-900 text-slate-900 hover:bg-slate-100 text-sm font-semibold cursor-pointer">
                            + Tambah ke Daftar
                        </button>
                        <button type="button" onclick="document.getElementById('entries-modal').showModal()" class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">
                            Lihat Daftar Tercatat ({{ $entries->count() }})
                        </button>
                        @if ($report && ! $report->isFinal())
                            <button type="submit" form="finalize-report-form" class="px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold cursor-pointer">
                                Selesai &amp; Finalisasi Periode
                            </button>
                        @endif
                    </div>
                    <div class="text-sm font-semibold text-slate-800">
                        Total kategori ini: {{ number_format($category_total_co2e, 2, ',', '.') }} tCO₂e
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
    <dialog id="entries-modal" class="m-auto w-full max-w-3xl rounded-2xl p-0 border border-slate-200 shadow-xl backdrop:bg-slate-900/50">
        <div class="p-6">
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Daftar {{ $active_category->name }} Tercatat</h3>
                    <p class="text-xs text-slate-500">{{ $entries->count() }} item tercatat &bull; Total: {{ number_format($category_total_co2e, 2, ',', '.') }} tCO₂e</p>
                </div>
                <button type="button" onclick="document.getElementById('entries-modal').close()" class="text-slate-500 hover:text-slate-900 cursor-pointer">&times;</button>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-2 pr-3">Aktivitas / Aset</th>
                            <th class="py-2 pr-3">Volume</th>
                            <th class="py-2 pr-3">tCO₂e</th>
                            <th class="py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($entries as $item)
                            <tr>
                                <td class="py-2.5 pr-3 font-medium text-slate-900">{{ $item->title }}</td>
                                <td class="py-2.5 pr-3 text-slate-600">{{ number_format((float) $item->quantity, 2, ',', '.') }} {{ $item->unit }}</td>
                                <td class="py-2.5 pr-3 font-semibold text-slate-900">{{ number_format((float) $item->co2e_ton, 2, ',', '.') }}</td>
                                <td class="py-2.5 text-right">
                                    <form method="POST" action="{{ route('calculator.entries.destroy', $item) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-500">Belum ada data tercatat pada kategori ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-end gap-2 border-t border-slate-200 pt-4">
                <button type="button" onclick="document.getElementById('entries-modal').close()" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 cursor-pointer">Tutup</button>
                <a href="{{ route('dashboard', ['period' => $period_code]) }}" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Lihat Ringkasan di Dasbor</a>
            </div>
        </div>
    </dialog>
</x-layouts.app>