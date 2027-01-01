<x-layouts.app title="Beranda — C-Metric">
    {{-- Hero Section --}}
    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-12 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div class="flex flex-col items-start gap-5 max-w-xl">
                <span class="text-sm font-semibold text-primary">
                    Platform pelaporan emisi industri
                </span>
                <h1 class="text-[30px] sm:text-[40px] font-bold leading-[36px] sm:leading-[48px] tracking-[-0.02em] text-tertiary text-balance">
                    Ukur Emisi Perusahaan Anda
                </h1>
                <p class="text-base leading-6 text-on-surface-variant text-pretty">
                    Hitung emisi karbon Scope 1, 2, dan 3, pantau perkembangannya tiap periode, dan siapkan datanya untuk pelaporan. Jelajahi kalkulator, pratinjau dasbor, serta rekomendasi sebelum mendaftar.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('calculator.index') }}"
                       class="inline-flex items-center justify-center gap-2 h-11 px-5 rounded-lg bg-primary text-on-primary hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cm-transition-state text-sm font-semibold">
                        Coba Kalkulator Emisi
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center justify-center gap-2 h-11 px-5 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cm-transition-state text-sm font-semibold">
                            Lihat Dasbor
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center gap-2 h-11 px-5 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cm-transition-state text-sm font-semibold">
                            Daftar Akun Perusahaan
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Real UI Snippet: C-Metric Dashboard Preview --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 flex flex-col gap-5">
                <div class="flex items-start justify-between gap-4 border-b border-outline-variant pb-4">
                    <div class="flex flex-col gap-1">
                        <span class="text-xs text-on-surface-variant">Total emisi bulan ini &middot; Desember 2026</span>
                        <p class="text-[28px] sm:text-[30px] font-bold leading-9 tracking-[-0.02em] text-on-surface tabular-nums">92,68 tCO2e</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 shrink-0 pt-1">
                        <span class="inline-flex items-center gap-1.5 text-xs text-on-surface-variant"><span class="w-2.5 h-2.5 rounded-full bg-scope-1"></span>Scope 1</span>
                        <span class="inline-flex items-center gap-1.5 text-xs text-on-surface-variant"><span class="w-2.5 h-2.5 rounded-full bg-scope-2"></span>Scope 2</span>
                        <span class="inline-flex items-center gap-1.5 text-xs text-on-surface-variant"><span class="w-2.5 h-2.5 rounded-full bg-scope-3"></span>Scope 3</span>
                    </div>
                </div>

                @php
                    $previewBars = [
                        ['label' => 'Jul', 'total' => '121,00', 'h' => 'h-20', 's1' => 'h-5', 's2' => 'h-10', 's3' => 'h-5', 'active' => false],
                        ['label' => 'Agu', 'total' => '119,00', 'h' => 'h-20', 's1' => 'h-5', 's2' => 'h-10', 's3' => 'h-5', 'active' => false],
                        ['label' => 'Sep', 'total' => '118,00', 'h' => 'h-20', 's1' => 'h-5', 's2' => 'h-9', 's3' => 'h-6', 'active' => false],
                        ['label' => 'Okt', 'total' => '112,00', 'h' => 'h-[72px]', 's1' => 'h-5', 's2' => 'h-8', 's3' => 'h-5', 'active' => false],
                        ['label' => 'Nov', 'total' => '108,00', 'h' => 'h-16', 's1' => 'h-4', 's2' => 'h-8', 's3' => 'h-4', 'active' => false],
                        ['label' => 'Des', 'total' => '92,68', 'h' => 'h-14', 's1' => 'h-3', 's2' => 'h-11', 's3' => null, 'active' => true],
                    ];
                @endphp

                <div class="grid grid-cols-6 gap-3 items-end h-36 pt-2 border-b border-gridline pb-2">
                    @foreach ($previewBars as $bar)
                        <div class="flex flex-col items-center gap-1.5 h-full justify-end">
                            <span class="text-xs tabular-nums {{ $bar['active'] ? 'font-semibold text-primary' : 'text-on-surface-variant' }}">{{ $bar['total'] }}</span>
                            <div class="{{ $bar['active'] ? 'w-7 border-2 border-primary' : 'w-6' }} rounded-t overflow-hidden flex flex-col-reverse {{ $bar['h'] }}">
                                <div class="bg-scope-1 {{ $bar['s1'] }}"></div>
                                <div class="bg-scope-2 {{ $bar['s2'] }}"></div>
                                @if ($bar['s3'])
                                    <div class="bg-scope-3 {{ $bar['s3'] }}"></div>
                                @endif
                            </div>
                            <span class="text-xs {{ $bar['active'] ? 'font-semibold text-primary' : 'text-on-surface-variant' }}">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-3 gap-4 pt-1">
                    <div class="flex flex-col gap-0.5">
                        <span class="text-xs text-on-surface-variant">Scope 1</span>
                        <span class="text-sm font-semibold text-on-surface tabular-nums">8,29 tCO2e</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <span class="text-xs text-on-surface-variant">Scope 2</span>
                        <span class="text-sm font-semibold text-on-surface tabular-nums">84,39 tCO2e</span>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <span class="text-xs text-on-surface-variant">Scope 3</span>
                        <span class="text-sm font-semibold text-on-surface-variant">Belum dikirim</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section: Cara Kerja --}}
    <section class="w-full bg-surface-container-low border-y border-outline-variant py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col gap-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <h2 class="text-[22px] font-bold leading-7 tracking-[-0.01em] text-secondary">Cara Kerja</h2>
                <p class="text-sm leading-5 text-on-surface-variant max-w-md">
                    Tiga langkah ringkas untuk mencatat dan memantau emisi operasional perusahaan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-outline-variant border-t border-outline-variant pt-8">
                <div class="pb-6 md:pb-0 md:pr-8 flex flex-col gap-2">
                    <span class="text-xl font-bold leading-[26px] tracking-[-0.01em] text-primary tabular-nums">01</span>
                    <h3 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Isi Data</h3>
                    <p class="text-sm leading-5 text-on-surface-variant text-pretty">
                        Masukkan data penggunaan listrik, bahan bakar, transportasi, dan limbah operasional.
                    </p>
                </div>

                <div class="py-6 md:py-0 md:px-8 flex flex-col gap-2">
                    <span class="text-xl font-bold leading-[26px] tracking-[-0.01em] text-primary tabular-nums">02</span>
                    <h3 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Lihat Hasil</h3>
                    <p class="text-sm leading-5 text-on-surface-variant text-pretty">
                        Emisi karbon Scope 1, 2, dan 3 dihitung otomatis dalam satuan ton CO2e.
                    </p>
                </div>

                <div class="pt-6 md:pt-0 md:pl-8 flex flex-col gap-2">
                    <span class="text-xl font-bold leading-[26px] tracking-[-0.01em] text-primary tabular-nums">03</span>
                    <h3 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Kurangi</h3>
                    <p class="text-sm leading-5 text-on-surface-variant text-pretty">
                        Pantau tren emisi antar periode dan dapatkan rekomendasi aksi penurunan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section: Kenapa Emisi Perlu Diukur? --}}
    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-12 lg:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden h-72 sm:h-96 lg:h-[380px] flex items-center justify-center">
                @if (file_exists(public_path('images/home-engineer.jpg')))
                    <img src="{{ asset('images/home-engineer.jpg') }}" alt="Insinyur keberlanjutan memantau data emisi fasilitas industri dengan tablet" class="w-full h-full object-cover">
                @else
                    <div class="p-8 text-center space-y-2 max-w-sm">
                        <p class="text-sm font-semibold text-on-surface">Ilustrasi Pemantauan Emisi Fasilitas</p>
                        <p class="text-xs text-on-surface-variant">Letakkan gambar di <code class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface">public/images/home-engineer.jpg</code></p>
                    </div>
                @endif
            </div>

            <div class="flex flex-col gap-4 max-w-xl">
                <h2 class="text-[22px] font-bold leading-7 tracking-[-0.01em] text-secondary">Kenapa Emisi Perlu Diukur?</h2>
                <p class="text-base leading-6 text-on-surface-variant text-pretty">
                    Perusahaan kini diwajibkan menghitung emisi gas rumah kaca secara mandiri dan melaporkannya setiap tahun. Pencatatan rutin membantu perusahaan menyiapkan datanya.
                </p>
                <ul class="flex flex-col gap-3 pt-1">
                    <li class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-on-surface-variant shrink-0" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path></svg>
                        <span class="text-sm leading-5 text-on-surface">Menyiapkan data untuk inventarisasi dan pelaporan tahunan</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-on-surface-variant shrink-0" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path></svg>
                        <span class="text-sm leading-5 text-on-surface">Mengetahui sumber emisi terbesar di tiap lini operasional</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-on-surface-variant shrink-0" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path></svg>
                        <span class="text-sm leading-5 text-on-surface">Mendukung target penurunan emisi nasional</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Section: Dampak Baik bagi Bumi --}}
    <section class="w-full bg-surface-container-low border-y border-outline-variant py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col gap-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <h2 class="text-[22px] font-bold leading-7 tracking-[-0.01em] text-secondary">Dampak Baik bagi Bumi</h2>
                <p class="text-sm leading-5 text-on-surface-variant max-w-md text-pretty">
                    Menekan emisi industri memberi empat manfaat nyata bagi kelestarian lingkungan dan kualitas hidup.
                </p>
            </div>

            @php
                $impacts = [
                    [
                        'title' => 'Suhu Bumi Terkendali',
                        'desc' => 'Mengurangi penumpukan panas di atmosfer agar laju pemanasan global melambat.',
                        'image' => 'images/impact-climate.jpg',
                        'alt' => 'Hutan hijau di bawah langit cerah melambangkan suhu bumi terkendali',
                    ],
                    [
                        'title' => 'Ketahanan Air Bersih',
                        'desc' => 'Menjaga siklus hujan tetap stabil sehingga risiko kekeringan panjang dapat ditekan.',
                        'image' => 'images/impact-water.jpg',
                        'alt' => 'Aliran sungai jernih di alam melambangkan ketahanan air bersih',
                    ],
                    [
                        'title' => 'Risiko Bencana Menurun',
                        'desc' => 'Membantu meredam cuaca ekstrem seperti banjir, badai, dan kenaikan muka air laut.',
                        'image' => 'images/impact-disaster.jpg',
                        'alt' => 'Ekosistem mangrove pesisir melambangkan risiko bencana menurun',
                    ],
                    [
                        'title' => 'Udara Lebih Sehat',
                        'desc' => 'Menurunkan polutan di udara sehingga risiko gangguan pernapasan dan jantung berkurang.',
                        'image' => 'images/impact-air.jpg',
                        'alt' => 'Taman kota hijau asri melambangkan udara lebih sehat',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                @foreach ($impacts as $impact)
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col items-center text-center gap-4 h-full">
                        <div class="w-full h-44 rounded-xl overflow-hidden border border-outline-variant bg-surface-container-low shrink-0 flex items-center justify-center">
                            @if (file_exists(public_path($impact['image'])))
                                <img src="{{ asset($impact['image']) }}" alt="{{ $impact['alt'] }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-xs text-on-surface-variant px-4">
                                    Letakkan gambar di <code class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface">public/{{ $impact['image'] }}</code>
                                </span>
                            @endif
                        </div>
                        <div class="flex flex-col items-center gap-1.5 max-w-md">
                            <h3 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">{{ $impact['title'] }}</h3>
                            <p class="text-sm leading-5 text-on-surface-variant text-pretty">{{ $impact['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section: Jelajahi Fitur C-Metric --}}
    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-12 flex flex-col gap-8">
        <div>
            <h2 class="text-[22px] font-bold leading-7 tracking-[-0.01em] text-secondary">Jelajahi Fitur C-Metric</h2>
            <p class="mt-1.5 text-sm leading-5 text-on-surface-variant">
                Anda dapat membuka seluruh halaman berikut sebelum masuk, lalu masuk atau daftar saat ingin menyimpan data perusahaan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-card class="flex flex-col justify-between gap-5">
                <div class="space-y-3">
                    <span class="w-9 h-9 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface-variant inline-flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="20" x="4" y="2" rx="2"/><line x1="8" x2="16" y1="6" y2="6"/><line x1="16" x2="16" y1="14" y2="18"/><path d="M16 10h.01"/><path d="M12 10h.01"/><path d="M8 10h.01"/><path d="M12 14h.01"/><path d="M8 14h.01"/><path d="M12 18h.01"/><path d="M8 18h.01"/></svg>
                    </span>
                    <h3 class="text-base font-bold text-on-surface">Kalkulator Emisi (Scope 1&ndash;3)</h3>
                    <p class="text-sm leading-5 text-on-surface-variant">
                        Lihat struktur perhitungan listrik, bahan bakar, transportasi, dan limbah. Masuk diperlukan untuk menyimpan data ke daftar perusahaan.
                    </p>
                </div>
                <a href="{{ route('calculator.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover cm-transition-state">
                    <span>Buka Kalkulator</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </x-card>

            <x-card class="flex flex-col justify-between gap-5">
                <div class="space-y-3">
                    <span class="w-9 h-9 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface-variant inline-flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M7 16h8"/><path d="M7 11h12"/><path d="M7 6h3"/></svg>
                    </span>
                    <h3 class="text-base font-bold text-on-surface">Pratinjau Dasbor Emisi</h3>
                    <p class="text-sm leading-5 text-on-surface-variant">
                        Pantau contoh grafik tren kuat/bulan, porsi sumber emisi terbesar, dan ringkasan tCO2e. Masuk untuk melihat data perusahaan Anda.
                    </p>
                </div>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover cm-transition-state">
                    <span>Buka Dasbor</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </x-card>

            <x-card class="flex flex-col justify-between gap-5">
                <div class="space-y-3">
                    <span class="w-9 h-9 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface-variant inline-flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                    </span>
                    <h3 class="text-base font-bold text-on-surface">Target &amp; Rekomendasi</h3>
                    <p class="text-sm leading-5 text-on-surface-variant">
                        Telusuri rencana aksi penurunan emisi per Scope. Masuk diperlukan saat ingin menerapkan rencana ke target perusahaan.
                    </p>
                </div>
                <a href="{{ route('recommendations.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover cm-transition-state">
                    <span>Buka Rekomendasi</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </x-card>
        </div>

        {{-- Bottom CTA Banner --}}
        <div class="bg-surface-container-low border border-outline-variant rounded-xl p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-on-surface">Siap Mencatat Emisi Perusahaan Anda?</h3>
                <p class="mt-1 text-xs sm:text-sm text-on-surface-variant">
                    Daftarkan akun perusahaan untuk menyimpan perhitungan Scope 1, 2, dan 3 secara otomatis ke dasbor dan laporan.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="h-10 inline-flex items-center px-4 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cm-transition-state">
                        Buka Dasbor
                    </a>
                @else
                    <a href="{{ route('login') }}" class="h-10 inline-flex items-center px-4 rounded-lg border border-outline-variant bg-surface-container-lowest hover:bg-surface-container text-on-surface text-sm font-semibold cm-transition-state">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="h-10 inline-flex items-center px-4 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cm-transition-state">
                        Daftar Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </section>
</x-layouts.app>
