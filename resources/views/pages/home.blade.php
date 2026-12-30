<x-layouts.app title="Beranda — C-Metric">
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-14 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <h1 class="text-4xl font-bold tracking-tight text-slate-900 leading-tight">Ukur Emisi Perusahaan Anda</h1>
            <p class="mt-4 text-slate-600 leading-relaxed">
                Hitung emisi karbon Scope 1, 2, dan 3, pantau perkembangannya tiap periode, dan siapkan datanya untuk pelaporan tahunan secara transparan.
            </p>
            <div class="mt-6 flex items-center gap-3">
                <a href="{{ auth()->check() ? route('calculator.index') : route('register') }}" class="px-5 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium">
                    Hitung Jejak Karbon
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-medium">
                        Lihat Dasbor
                    </a>
                @endauth
            </div>
        </div>
        <div class="h-72 rounded-2xl bg-slate-200/70 border border-slate-300 flex items-center justify-center text-slate-500 text-sm">
            Ilustrasi Hero C-Metric (ganti dengan gambar aset tim)
        </div>
    </section>

    <section class="bg-slate-100 border-y border-slate-200 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <h2 class="text-center text-2xl font-bold text-slate-900">Cara Kerja</h2>
            <div class="mt-8 grid md:grid-cols-3 gap-6">
                <x-card>
                    <h3 class="font-semibold text-slate-900">1. Isi Data</h3>
                    <p class="mt-2 text-sm text-slate-600">Masukkan data listrik, bahan bakar, transportasi, proses industri, dan limbah operasional.</p>
                </x-card>
                <x-card>
                    <h3 class="font-semibold text-slate-900">2. Lihat Hasil</h3>
                    <p class="mt-2 text-sm text-slate-600">Emisi karbon Scope 1, 2, dan 3 dihitung otomatis dalam satuan ton CO₂e berbasis faktor resmi.</p>
                </x-card>
                <x-card>
                    <h3 class="font-semibold text-slate-900">3. Kurangi</h3>
                    <p class="mt-2 text-sm text-slate-600">Pantau tren bulanan di dasbor dan pelajari rekomendasi aksi penurunan emisi prioritas.</p>
                </x-card>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
        <h2 class="text-2xl font-bold text-slate-900">Dampak Baik bagi Bumi</h2>
        <div class="mt-6 grid sm:grid-cols-2 gap-5">
            <x-card class="p-5">
                <h3 class="font-semibold text-slate-900">Suhu Bumi Terkendali</h3>
                <p class="mt-1 text-sm text-slate-600">Mengurangi penumpukan panas di atmosfer agar laju pemanasan global melambat.</p>
            </x-card>
            <x-card class="p-5">
                <h3 class="font-semibold text-slate-900">Ketahanan Air Bersih</h3>
                <p class="mt-1 text-sm text-slate-600">Menjaga siklus hujan tetap stabil sehingga risiko kekeringan panjang dapat ditekan.</p>
            </x-card>
            <x-card class="p-5">
                <h3 class="font-semibold text-slate-900">Risiko Bencana Menurun</h3>
                <p class="mt-1 text-sm text-slate-600">Membantu meredam cuaca ekstrem seperti banjir, badai, dan kenaikan muka air laut.</p>
            </x-card>
            <x-card class="p-5">
                <h3 class="font-semibold text-slate-900">Udara Lebih Sehat</h3>
                <p class="mt-1 text-sm text-slate-600">Menurunkan polutan di udara sehingga risiko gangguan pernapasan dan jantung berkurang.</p>
            </x-card>
        </div>
    </section>
</x-layouts.app>