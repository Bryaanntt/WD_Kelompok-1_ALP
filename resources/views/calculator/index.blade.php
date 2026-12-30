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
        $hasBannerImage = file_exists(public_path('images/calculator-banner.jpg'));
        $monthNames = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
        ];
        if (preg_match('/^(\d{4})-(\d{2})$/', (string) $period_code, $m) === 1) {
            $selectedYear = (int) $m[1];
            $selectedMonth = $m[2];
        } elseif (preg_match('/^(\d{4})$/', (string) $period_code, $m) === 1) {
            $selectedYear = (int) $m[1];
            $selectedMonth = now()->format('m');
        } else {
            $selectedYear = now()->year;
            $selectedMonth = now()->format('m');
        }
        $selectedMonthLabel = $monthNames[$selectedMonth] ?? $selectedMonth;
        $periodMonthStart = \Carbon\CarbonImmutable::create($selectedYear, (int) $selectedMonth, 1);
        $defaultPeriodStart = $periodMonthStart->toDateString();
        $defaultPeriodEnd = $periodMonthStart->endOfMonth()->toDateString();
    @endphp

    {{-- Page Title Banner --}}
    <section class="relative overflow-hidden w-full bg-surface-container-low border-b border-outline-variant py-10 px-6 lg:px-12 text-center">
        @if ($hasBannerImage)
            <img src="{{ asset('images/calculator-banner.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover object-bottom pointer-events-none">
        @endif
        <div class="relative z-10 max-w-7xl mx-auto">
            <h1 class="text-[28px] sm:text-[32px] font-bold leading-9 tracking-[-0.015em] text-tertiary">
                Kalkulator Emisi
            </h1>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-8 space-y-6">
        {{-- Banner Mode Pratinjau (khusus tamu jika dibuka sebelum masuk) --}}
        @guest
            <div class="rounded-xl border border-primary/20 bg-primary-container/40 px-5 py-3.5 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3 text-sm text-on-surface">
                    <span class="w-5 h-5 rounded-full border border-on-surface-variant/60 text-on-surface-variant inline-flex items-center justify-center text-xs font-semibold shrink-0">i</span>
                    <p>
                        <strong class="font-semibold">Mode Pratinjau (Belum Masuk):</strong>
                        Anda dapat melihat kategori Scope 1–3. Untuk menyimpan data &amp; mengirim ke dasbor, silakan masuk terlebih dahulu.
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
        @endguest

        {{-- Periode Perhitungan --}}
        <div class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-on-surface">Periode Perhitungan</h2>
                <p class="mt-0.5 text-sm text-on-surface-variant">Pilih bulan dan tahun sebelum mengisi atau meninjau data emisi.</p>
            </div>
            <form id="calculator-period-form" method="GET" action="{{ route('calculator.category', ['scope' => $active_scope, 'category' => $active_category->slug]) }}" class="flex flex-wrap items-center gap-2.5">
                <input type="hidden" id="period-hidden-input" name="period" value="{{ sprintf('%04d-%s', $selectedYear, $selectedMonth) }}">

                <div class="relative inline-flex items-center">
                    <label for="period-month-select" class="sr-only">Bulan Periode</label>
                    <select id="period-month-select" class="cm-select cm-select-compact">
                        @foreach ($monthNames as $num => $name)
                            <option value="{{ $num }}" @selected($selectedMonth === $num)>{{ $name }}</option>
                        @endforeach
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <div class="relative inline-flex items-center">
                    <label for="period-year-select" class="sr-only">Tahun Periode</label>
                    <select id="period-year-select" class="cm-select cm-select-compact tabular-nums">
                        @for ($y = now()->year + 1; $y >= now()->year - 4; $y--)
                            <option value="{{ $y }}" @selected($selectedYear === $y)>{{ $y }}</option>
                        @endfor
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <span class="inline-flex items-center h-10 px-4 rounded-lg bg-primary-container/60 text-on-primary-container text-sm font-semibold tabular-nums">
                    Periode: {{ $selectedMonthLabel }} {{ $selectedYear }}
                </span>
            </form>
        </div>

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
                Progres pengisian ({{ $active_category->step_order }} / 5 kategori)
            </p>
            <div class="w-full h-2 bg-surface-variant rounded-full overflow-hidden">
                <div class="h-full bg-primary rounded-full cm-transition-state" style="width: {{ $progressPercent }}%"></div>
            </div>
        </div>

        {{-- Kartu 5 Kategori dengan Slot Ikon --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach ($scope_categories as $cat)
                @php
                    $isCurrent = $cat->id === $active_category->id;
                    $iconPath = null;
                    foreach (['png', 'jpg', 'jpeg', 'webp', 'svg'] as $ext) {
                        $candidate = 'images/categories/' . $cat->slug . '.' . $ext;
                        if (file_exists(public_path($candidate))) {
                            $iconPath = $candidate;
                            break;
                        }
                    }
                    $hasIcon = $iconPath !== null;
                @endphp
                <a href="{{ route('calculator.category', ['scope' => $active_scope, 'category' => $cat->slug, 'period' => $period_code]) }}"
                   class="p-5 rounded-xl border flex flex-col items-center justify-between gap-3 text-center cm-transition-state {{ $isCurrent ? 'bg-surface-container-low border-primary ring-1 ring-primary text-on-surface' : 'bg-surface-container-lowest border-outline-variant text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="text-sm font-semibold leading-snug {{ $isCurrent ? 'text-on-surface' : 'text-on-surface' }}">
                        {{ $cat->name }}
                    </span>

                    {{-- Slot gambar ikon kategori (letakkan di public/images/categories/{slug}.jpg|.png) --}}
                    <div class="w-14 h-14 rounded-full {{ $hasIcon ? 'bg-white' : 'bg-surface-container' }} flex items-center justify-center overflow-hidden shrink-0">
                        @if ($hasIcon)
                            <img src="{{ asset($iconPath) }}" alt="{{ $cat->name }}" class="w-full h-full object-contain scale-125">
                        @else
                            <svg class="w-6 h-6 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 8v4l2.5 2.5" />
                            </svg>
                        @endif
                    </div>

                    <span class="text-xs font-medium tabular-nums {{ $isCurrent ? 'text-primary font-semibold' : 'text-on-surface-variant' }}">
                        @if ($isCurrent)
                            {{ number_format($category_total_co2e, 2, ',', '.') }} tCO2e
                        @else
                            Langkah {{ $cat->step_order }}/5
                        @endif
                    </span>
                </a>
            @endforeach
        </div>

        {{-- Info Faktor Grid atau Catatan Double Counting --}}
        @if ($active_category->double_counting_note)
            <div class="p-3.5 rounded-xl bg-surface-container-low border border-outline-variant text-xs text-on-surface-variant">
                &#9432; {{ $active_category->double_counting_note }}
            </div>
        @endif

        @if ($isElectricity && $active_grid_factor)
            <div class="p-3.5 rounded-xl bg-tertiary-container border border-tertiary/20 text-xs text-on-tertiary-container flex flex-wrap justify-between gap-2">
                <span>
                    Faktor Emisi Grid Aktif: <strong class="tabular-nums">{{ number_format((float) $active_grid_factor->factor_tco2e * 1000, 2, ',', '.') }} kgCO₂e/kWh</strong>
                    &bull; {{ $active_grid_factor->name }} &bull; Sumber: {{ $active_grid_factor->source }}
                </span>
                <a href="{{ route('profile.edit') }}" class="underline font-semibold">Ubah di Profil Perusahaan</a>
            </div>
        @endif

        {{-- Daftar Data Tercatat --}}
        <x-card class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-on-surface">
                        Daftar {{ $active_category->name }} Tercatat @if (auth()->guest()) (Pratinjau) @endif
                    </h2>
                    @if ($active_category->description)
                        <p class="mt-0.5 text-xs text-on-surface-variant">{{ $active_category->description }}</p>
                    @endif
                </div>

                @auth
                    <button type="button" onclick="document.getElementById('add-entry-modal').showModal()" class="inline-flex items-center gap-2 h-10 px-4 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cursor-pointer cm-transition-state">
                        <span>+ Tambah Data</span>
                    </button>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 h-10 px-4 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cm-transition-state">
                        <span>+ Tambah Data (Perlu Masuk)</span>
                    </a>
                @endauth
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs font-semibold text-on-surface-variant border-y border-outline-variant bg-surface-container-low/50">
                        <tr>
                            <th class="py-3 px-3">Aktivitas / Aset</th>
                            <th class="py-3 px-3">Faktor &amp; Sumber</th>
                            <th class="py-3 px-3">Volume</th>
                            <th class="py-3 px-3">Periode</th>
                            <th class="py-3 px-3 text-right">tCO2e</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-variant">
                        @forelse ($entries as $item)
                            <tr class="hover:bg-surface-container-low/30 cm-transition-state">
                                <td class="py-3.5 px-3 font-semibold text-on-surface">{{ $item->title }}</td>
                                <td class="py-3.5 px-3 text-on-surface-variant">{{ $item->factor->name ?? '-' }}</td>
                                <td class="py-3.5 px-3 text-on-surface-variant tabular-nums">{{ number_format((float) $item->quantity, 2, ',', '.') }} {{ $item->unit }}</td>
                                <td class="py-3.5 px-3 text-on-surface-variant tabular-nums">
                                    {{ $item->period_start ? \Illuminate\Support\Carbon::parse($item->period_start)->format('d M Y') : $period_code }}
                                </td>
                                <td class="py-3.5 px-3 text-right font-bold text-on-surface tabular-nums">{{ number_format((float) $item->co2e_ton, 2, ',', '.') }}</td>
                                <td class="py-3.5 px-3 text-right">
                                    @auth
                                        <form method="POST" action="{{ route('calculator.entries.destroy', $item) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-error hover:underline cursor-pointer">Hapus</button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="text-xs font-semibold text-primary hover:underline">Masuk</a>
                                    @endauth
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-on-surface-variant">
                                    Belum ada data tercatat pada kategori ini. Klik <strong>+ Tambah Data</strong> untuk mulai mencatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-4 border-t border-outline-variant flex flex-wrap items-center justify-between gap-3">
                <div class="text-sm font-bold text-on-surface tabular-nums">
                    Total {{ $active_category->name }}: <span class="text-primary">{{ number_format($category_total_co2e, 2, ',', '.') }} tCO2e</span>
                </div>

                @auth
                    <div class="flex flex-wrap items-center gap-2.5">
                        @if ($report && ! $report->isFinal())
                            <form id="finalize-report-form" method="POST" action="{{ route('calculator.reports.finalize', $report) }}">
                                @csrf
                                <button type="submit" class="h-10 px-4 rounded-lg border border-outline-variant bg-surface-container-lowest hover:bg-surface-container-low text-on-surface text-sm font-semibold cursor-pointer cm-transition-state">
                                    Selesai Scope {{ $active_scope }} &amp; Finalisasi
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('dashboard', ['period' => $period_code]) }}" class="h-10 inline-flex items-center px-4 rounded-lg bg-tertiary hover:bg-tertiary-hover text-on-tertiary text-sm font-semibold cm-transition-state">
                            Lihat Dasbor
                        </a>
                    </div>
                @endauth
            </div>
        </x-card>
    </section>

    {{-- Modal Tambah Data --}}
    @auth
        <dialog id="add-entry-modal"
                data-locked-prefix="{{ sprintf('%04d-%s-', $selectedYear, $selectedMonth) }}"
                data-max-day="{{ $periodMonthStart->daysInMonth }}"
                data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
                class="m-auto w-full max-w-2xl rounded-xl p-0 border border-outline-variant bg-surface-container-lowest backdrop:bg-inverse-surface/50">
            <div class="p-6 space-y-5">
                <div class="flex items-start justify-between gap-4 border-b border-outline-variant pb-4">
                    <div>
                        <h3 class="text-lg font-bold text-on-surface">Tambah Data {{ $active_category->name }}</h3>
                        <p class="mt-0.5 text-xs text-on-surface-variant">Scope {{ $active_scope }} &bull; Langkah {{ $active_category->step_order }} / 5 &bull; Periode {{ $period_code }}</p>
                    </div>
                    <button type="button" onclick="document.getElementById('add-entry-modal').close()" class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface cursor-pointer cm-transition-state">&times;</button>
                </div>

                <form method="POST" action="{{ route('calculator.entries.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="period_code" value="{{ $period_code }}">
                    <input type="hidden" name="category_id" value="{{ $active_category->id }}">

                    <div class="grid sm:grid-cols-2 gap-4">
                        <x-input name="title" label="Nama Aktivitas / Fasilitas / Aset" required placeholder="Contoh: Avanza Operasional / Lini Produksi A" />
                        <div>
                            <label for="factor_id" class="block text-xs font-semibold uppercase tracking-[0.05em] text-on-surface-variant">Faktor Emisi / Jenis Bahan Bakar / Moda</label>
                            <div class="relative mt-1.5 flex items-center">
                                <select id="factor_id" name="factor_id" class="cm-select cm-select-field">
                                    @foreach ($factors as $factor)
                                        <option value="{{ $factor->id }}" @selected(old('factor_id') == $factor->id)>
                                            {{ $factor->name }} ({{ $factor->unit }} &bull; {{ $factor->source }})
                                        </option>
                                    @endforeach
                                </select>
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                        </div>
                    </div>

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

                    <div class="space-y-1.5">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <x-input name="period_start" type="date" label="Periode Mulai" :value="$defaultPeriodStart" :min="$defaultPeriodStart" :max="$defaultPeriodEnd" />
                            <x-input name="period_end" type="date" label="Periode Selesai" :value="$defaultPeriodEnd" :min="$defaultPeriodStart" :max="$defaultPeriodEnd" />
                        </div>
                        <p class="text-xs text-on-surface-variant">
                            Bulan dan tahun terkunci pada <strong class="text-on-surface">{{ $selectedMonthLabel }} {{ $selectedYear }}</strong> (hanya tanggal yang dapat diubah).
                        </p>
                    </div>

                    <div class="pt-4 flex justify-end gap-2.5 border-t border-outline-variant">
                        <button type="button" onclick="document.getElementById('add-entry-modal').close()" class="h-10 px-4 rounded-lg border border-outline-variant text-sm font-semibold text-on-surface-variant hover:bg-surface-container-low cursor-pointer cm-transition-state">
                            Batal
                        </button>
                        <button type="submit" class="h-10 px-5 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cursor-pointer cm-transition-state">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </dialog>
    @endauth
</x-layouts.app>
