<x-layouts.app title="Masuk ke C-Metric — C-Metric">
    @php
        $inputClass = 'mt-1.5 w-full h-11 rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 cm-transition-state';
    @endphp

    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-10 lg:py-14 flex items-center">
        <div class="w-full grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
            {{-- Left Column: Visual Illustration --}}
            <aside class="rounded-2xl overflow-hidden border border-outline-variant bg-surface-container-low min-h-[360px] lg:min-h-[520px] flex items-center justify-center">
                @if (file_exists(public_path('images/auth-login.jpg')))
                    <img src="{{ asset('images/auth-login.jpg') }}" alt="Gedung perusahaan modern dengan konsep keberlanjutan" class="w-full h-full object-cover">
                @else
                    <div class="p-8 text-center space-y-3 max-w-sm">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-primary-container text-on-primary-container">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"></path>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                        </span>
                        <p class="text-sm font-semibold text-on-surface">Ilustrasi Gedung Korporat Hijau</p>
                        <p class="text-xs text-on-surface-variant">Letakkan gambar di <code class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface">public/images/auth-login.jpg</code> untuk menampilkan foto mockup.</p>
                    </div>
                @endif
            </aside>

            {{-- Right Column: Login Card --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 flex flex-col justify-center">
                <h1 class="text-[22px] font-bold leading-7 tracking-[-0.01em] text-tertiary">Masuk ke C-Metric</h1>
                <p class="mt-1.5 text-sm leading-5 text-on-surface-variant">
                    Hitung emisi karbon dan pantau perkembangan pelaporan perusahaan Anda
                </p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-on-surface">Email perusahaan</label>
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                               placeholder="keberlanjutan@perusahaan.co.id" class="{{ $inputClass }}">
                        @error('email')
                            <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-on-surface">Kata sandi</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               placeholder="Masukkan kata sandi" class="{{ $inputClass }}">
                        @error('password')
                            <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between gap-4 pt-1">
                        <label class="inline-flex items-center gap-2 text-xs text-on-surface-variant cursor-pointer">
                            <input type="checkbox" name="remember" value="1"
                                   class="w-4 h-4 rounded-full border-outline-variant text-primary focus:ring-primary/30">
                            <span>Ingat saya</span>
                        </label>
                        <a href="#" class="text-xs font-semibold text-on-surface hover:text-primary cm-transition-state">Lupa kata sandi?</a>
                    </div>

                    <button type="submit"
                            class="w-full h-11 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cursor-pointer cm-transition-state">
                        Masuk
                    </button>

                    <div class="w-full h-11 rounded-lg border border-outline-variant bg-surface-container-lowest flex items-center justify-center text-xs sm:text-sm text-on-surface-variant">
                        <span>Belum punya akun perusahaan?&nbsp;</span>
                        <a href="{{ route('register') }}" class="font-semibold text-primary hover:text-primary-hover hover:underline">Daftar Sekarang</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
