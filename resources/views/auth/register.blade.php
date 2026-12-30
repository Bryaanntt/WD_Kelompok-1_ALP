<x-layouts.app title="Daftar Akun Perusahaan — C-Metric">
    @php
        $inputClass = 'mt-1.5 w-full h-11 rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 cm-transition-state';
    @endphp

    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-10 lg:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
            {{-- Left Column: Visual Illustration --}}
            <aside class="relative rounded-2xl overflow-hidden border border-outline-variant bg-surface-container-low min-h-[360px] lg:min-h-0 flex items-center justify-center">
                @if (file_exists(public_path('images/auth-register.jpg')))
                    <img src="{{ asset('images/auth-register.jpg') }}" alt="Gedung industri ramah lingkungan dengan panel surya" class="w-full h-full object-cover">
                @else
                    <div class="p-8 text-center space-y-3 max-w-sm">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-tertiary-container text-on-tertiary-container">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 21h18"></path>
                                <path d="M5 21V7l8-4v18"></path>
                                <path d="M19 21V11l-6-4"></path>
                                <path d="M9 9v.01"></path>
                                <path d="M9 12v.01"></path>
                                <path d="M9 15v.01"></path>
                                <path d="M9 18v.01"></path>
                            </svg>
                        </span>
                        <p class="text-sm font-semibold text-on-surface">Ilustrasi Gedung Industri Hijau</p>
                        <p class="text-xs text-on-surface-variant">Letakkan gambar di <code class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface">public/images/auth-register.jpg</code> untuk menampilkan foto mockup.</p>
                    </div>
                @endif
            </aside>

            {{-- Right Column: Registration Card --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 flex flex-col justify-center">
                <h1 class="text-[22px] font-bold leading-7 tracking-[-0.01em] text-tertiary">Daftar Akun Perusahaan</h1>
                <p class="mt-1.5 text-sm leading-5 text-on-surface-variant">
                    Mulai hitung dan pantau emisi jejak karbon Scope 1, 2, dan 3 perusahaan Anda
                </p>

                <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="company_name" class="block text-xs font-semibold text-on-surface">Nama perusahaan</label>
                        <input id="company_name" name="company_name" type="text" required value="{{ old('company_name') }}"
                               placeholder="PT Nusantara Energi Lestari" class="{{ $inputClass }}">
                        @error('company_name')
                            <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="industry_sector" class="block text-xs font-semibold text-on-surface">Sektor industri</label>
                            <div class="relative mt-1.5 flex items-center">
                                <select id="industry_sector" name="industry_sector" required class="cm-select cm-select-field">
                                    <option value="">Pilih sektor industri</option>
                                    @foreach ($industry_sectors as $sector)
                                        <option value="{{ $sector }}" @selected(old('industry_sector') === $sector)>{{ $sector }}</option>
                                    @endforeach
                                </select>
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                            @error('industry_sector')
                                <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="nib" class="block text-xs font-semibold text-on-surface">NIB</label>
                            <input id="nib" name="nib" type="text" inputmode="numeric" maxlength="13" value="{{ old('nib') }}"
                                   placeholder="13 digit Nomor Induk Berusaha" class="{{ $inputClass }} tabular-nums">
                            <p id="nib-client-error" class="hidden mt-1 text-xs font-medium text-error"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label for="company_address" class="block text-xs font-semibold text-on-surface">Alamat perusahaan</label>
                            <input id="company_address" name="company_address" type="text" value="{{ old('company_address') }}"
                                   placeholder="Jl. Jenderal Sudirman Kav. 52-53, Jakarta Selatan" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label for="postal_code" class="block text-xs font-semibold text-on-surface">Kode pos</label>
                            <input id="postal_code" name="postal_code" type="text" maxlength="10" value="{{ old('postal_code') }}"
                                   placeholder="12190" class="{{ $inputClass }} tabular-nums">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-on-surface">Email perusahaan</label>
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                               placeholder="keberlanjutan@perusahaan.co.id" class="{{ $inputClass }}">
                        @error('email')
                            <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-on-surface">Kata sandi</label>
                            <div class="relative mt-1.5 flex items-center">
                                <input id="password" name="password" type="password" autocomplete="new-password" required
                                       placeholder="Minimal 8 karakter"
                                       class="w-full h-11 rounded-lg border border-outline-variant bg-surface-container-lowest pl-3.5 pr-11 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 cm-transition-state">
                                <button type="button" data-toggle-password="password" aria-pressed="false" aria-label="Lihat kata sandi"
                                        class="absolute right-3 inline-flex items-center justify-center text-on-surface-variant hover:text-on-surface cursor-pointer cm-transition-state">
                                    <svg data-eye-open xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                                    <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="hidden" aria-hidden="true"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/></svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-on-surface">Konfirmasi sandi</label>
                            <div class="relative mt-1.5 flex items-center">
                                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                                       placeholder="Ulangi kata sandi"
                                       class="w-full h-11 rounded-lg border border-outline-variant bg-surface-container-lowest pl-3.5 pr-11 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 cm-transition-state">
                                <button type="button" data-toggle-password="password_confirmation" aria-pressed="false" aria-label="Lihat konfirmasi sandi"
                                        class="absolute right-3 inline-flex items-center justify-center text-on-surface-variant hover:text-on-surface cursor-pointer cm-transition-state">
                                    <svg data-eye-open xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                                    <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="hidden" aria-hidden="true"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/><path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/><path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/><path d="m2 2 20 20"/></svg>
                                </button>
                            </div>
                            <p id="password-match-error" class="hidden mt-1 text-xs font-medium text-error"></p>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2.5 text-xs text-on-surface-variant cursor-pointer pt-1">
                        <input type="checkbox" name="agree_terms" value="1" required
                               class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary/30">
                        <span>
                            Saya menyetujui <strong class="font-semibold text-on-surface">Syarat &amp; Ketentuan</strong> serta <strong class="font-semibold text-on-surface">Kebijakan Privasi</strong> C-Metric.
                        </span>
                    </label>

                    <button type="submit"
                            class="w-full h-11 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cursor-pointer cm-transition-state">
                        Daftar Akun
                    </button>

                    <div class="w-full h-11 rounded-lg border border-outline-variant bg-surface-container-lowest flex items-center justify-center text-xs sm:text-sm text-on-surface-variant">
                        <span>Sudah memiliki akun?&nbsp;</span>
                        <a href="{{ route('login') }}" class="font-semibold text-primary hover:text-primary-hover hover:underline">Masuk di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
