<x-layouts.app title="Daftar Akun Perusahaan — C-Metric">
    <section class="max-w-5xl mx-auto px-4 sm:px-6 py-12 grid md:grid-cols-2 gap-8 items-center">
        <div class="hidden md:flex h-full min-h-[420px] rounded-2xl bg-slate-200/70 border border-slate-300 items-center justify-center text-slate-500 text-sm">
            Ilustrasi Registrasi C-Metric
        </div>

        <x-card class="p-8 shadow-xs">
            <h1 class="text-2xl font-bold text-slate-900">Daftar Akun Perusahaan</h1>
            <p class="mt-1 text-sm text-slate-600">Mulai hitung dan pantau emisi jejak karbon Scope 1, 2, dan 3 perusahaan Anda.</p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf
                <x-input name="company_name" label="Nama Perusahaan" required placeholder="Contoh: PT. Nusantara" />

                <div>
                    <label for="industry_sector" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Sektor Industri</label>
                    <select id="industry_sector" name="industry_sector" required class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-slate-900">
                        <option value="">-- Pilih Sektor Industri --</option>
                        @foreach ($industry_sectors as $sector)
                            <option value="{{ $sector }}" @selected(old('industry_sector') === $sector)>{{ $sector }}</option>
                        @endforeach
                    </select>
                    @error('industry_sector')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <x-input name="email" type="email" label="Email Perusahaan" autocomplete="email" required placeholder="hse@perusahaan.co.id" />

                <div class="grid sm:grid-cols-2 gap-3">
                    <x-input name="password" type="password" label="Kata Sandi" autocomplete="new-password" required placeholder="Min. 8 karakter, huruf besar & angka" />
                    <x-input name="password_confirmation" type="password" label="Konfirmasi Sandi" autocomplete="new-password" required />
                </div>

                <button type="submit" class="w-full py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">Daftar Akun</button>

                <p class="text-center text-sm text-slate-600 pt-2">
                    Sudah memiliki akun? <a href="{{ route('login') }}" class="font-semibold text-slate-900 underline">Masuk di sini</a>
                </p>
            </form>
        </x-card>
    </section>
</x-layouts.app>