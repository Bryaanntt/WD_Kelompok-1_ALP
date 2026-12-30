<x-layouts.app title="Masuk — C-Metric">
    <section class="max-w-5xl mx-auto px-4 sm:px-6 py-12 grid md:grid-cols-2 gap-8 items-center">
        <div class="hidden md:flex h-full min-h-[360px] rounded-2xl bg-slate-200/70 border border-slate-300 items-center justify-center text-slate-500 text-sm">
            Ilustrasi Login C-Metric
        </div>

        <x-card class="p-8 shadow-xs">
            <h1 class="text-2xl font-bold text-slate-900">Masuk ke C-Metric</h1>
            <p class="mt-1 text-sm text-slate-600">Hitung emisi karbon dan pantau perkembangan pelaporan perusahaan Anda.</p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                @csrf
                <x-input name="email" type="email" label="Email Perusahaan" autocomplete="email" required />
                <x-input name="password" type="password" label="Kata Sandi" autocomplete="current-password" required />

                <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300">
                    <span>Ingat Saya</span>
                </label>

                <button type="submit" class="w-full py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">Masuk</button>

                <p class="text-center text-sm text-slate-600 pt-2">
                    Belum punya akun perusahaan? <a href="{{ route('register') }}" class="font-semibold text-slate-900 underline">Daftar Sekarang</a>
                </p>
            </form>
        </x-card>
    </section>
</x-layouts.app>