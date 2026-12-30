<x-layouts.app title="Beranda — C-Metric">
    {{-- Hero Section --}}
    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-12 lg:py-16 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-md bg-secondary-container text-on-secondary-container text-xs font-semibold tracking-[0.05em] uppercase">
                Scope 1, 2 &amp; 3
            </span>
            <h1 class="mt-4 text-[30px] sm:text-[40px] font-bold leading-[36px] sm:leading-[48px] tracking-[-0.02em] text-on-surface">
                Ukur Emisi Perusahaan Anda
            </h1>
            <p class="mt-4 text-base leading-6 text-on-surface-variant">
                Hitung emisi karbon Scope 1, 2, dan 3, pantau perkembangannya tiap periode, dan siapkan datanya untuk pelaporan tahunan secara transparan.
            </p>
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="{{ auth()->check() ? route('calculator.index') : route('register') }}"
                   class="px-5 py-3 rounded-lg bg-gradient-to-r from-primary via-secondary to-tertiary hover:opacity-95 text-on-primary text-sm font-semibold cm-transition-state">
                    Hitung Jejak Karbon
                </a>
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-3 rounded-lg border border-outline-variant bg-surface-container-lowest hover:bg-surface-container-low text-on-surface text-sm font-semibold cm-transition-state">
                        Lihat Dasbor
                    </a>
                @endauth
            </div>
        </div>
        <div class="h-72 lg:h-80 rounded-xl bg-surface-container-low border border-outline-variant flex items-center justify-center text-on-surface-variant text-sm px-6 text-center">
            Ilustrasi Hero C-Metric (ganti dengan gambar aset tim)
        </div>
    </section>

    {{-- Cara Kerja --}}
    <section class="bg-surface-container-low border-y border-outline-variant py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="text-center max-w-xl mx-auto">
                <h2 class="text-[22px] sm:text-[28px] font-bold leading-7 sm:leading-9 tracking-[-0.015em] text-on-surface">Cara Kerja</h2>
                <p class="mt-2 text-sm text-on-surface-variant">Tiga langkah terstruktur untuk pelaporan emisi karbon industri.</p>
            </div>
            <div class="mt-8 grid md:grid-cols-3 gap-6">
                <x-card>
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-primary-container text-on-primary-container text-sm font-bold tabular-nums">1</span>
                    <h3 class="mt-4 text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Isi Data</h3>
                    <p class="mt-2 text-sm leading-5 text-on-surface-variant">Masukkan data listrik, bahan bakar, transportasi, proses industri, dan limbah operasional.</p>
                </x-card>
                <x-card>
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-secondary-container text-on-secondary-container text-sm font-bold tabular-nums">2</span>
                    <h3 class="mt-4 text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Lihat Hasil</h3>
                    <p class="mt-2 text-sm leading-5 text-on-surface-variant">Emisi karbon Scope 1, 2, dan 3 dihitung otomatis dalam satuan ton CO₂e berbasis faktor resmi.</p>
                </x-card>
                <x-card>
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-tertiary-container text-on-tertiary-container text-sm font-bold tabular-nums">3</span>
                    <h3 class="mt-4 text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Kurangi</h3>
                    <p class="mt-2 text-sm leading-5 text-on-surface-variant">Pantau tren bulanan di dasbor dan pelajari rekomendasi aksi penurunan emisi prioritas.</p>
                </x-card>
            </div>
        </div>
    </section>

    {{-- Dampak Baik bagi Bumi --}}
    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-12">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-[22px] sm:text-[28px] font-bold leading-7 sm:leading-9 tracking-[-0.015em] text-on-surface">Dampak Baik bagi Bumi</h2>
            <span class="px-3 py-1 rounded-md bg-tertiary-container text-on-tertiary-container text-xs font-semibold">Komitmen SDG 13</span>
        </div>
        <div class="mt-6 grid sm:grid-cols-2 gap-5">
            <x-card class="p-5">
                <h3 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Suhu Bumi Terkendali</h3>
                <p class="mt-1.5 text-sm leading-5 text-on-surface-variant">Mengurangi penumpukan panas di atmosfer agar laju pemanasan global melambat.</p>
            </x-card>
            <x-card class="p-5">
                <h3 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Ketahanan Air Bersih</h3>
                <p class="mt-1.5 text-sm leading-5 text-on-surface-variant">Menjaga siklus hujan tetap stabil sehingga risiko kekeringan panjang dapat ditekan.</p>
            </x-card>
            <x-card class="p-5">
                <h3 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Risiko Bencana Menurun</h3>
                <p class="mt-1.5 text-sm leading-5 text-on-surface-variant">Membantu meredam cuaca ekstrem seperti banjir, badai, dan kenaikan muka air laut.</p>
            </x-card>
            <x-card class="p-5">
                <h3 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">Udara Lebih Sehat</h3>
                <p class="mt-1.5 text-sm leading-5 text-on-surface-variant">Menurunkan polutan di udara sehingga risiko gangguan pernapasan dan jantung berkurang.</p>
            </x-card>
        </div>
    </section>
</x-layouts.app>
