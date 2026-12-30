<x-layouts.app title="Profil Perusahaan — C-Metric">
    @php
        $inputClass = 'w-full h-11 rounded-lg border border-outline-variant bg-surface-container-lowest px-3.5 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 cm-transition-state';
        $selectClass = 'cm-select cm-select-field';
        $activeDocLabel = old('environmental_doc', $company->environmental_doc?->value);
    @endphp

    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-8 flex flex-col gap-6">
        {{-- Page Header --}}
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="text-[28px] font-bold leading-9 tracking-[-0.015em] text-tertiary">Profil Perusahaan</h1>
                <p class="text-sm text-on-surface-variant">
                    Kelola data identitas, izin lingkungan, dan lokasi operasional perusahaan untuk pelaporan emisi.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container-low text-sm font-semibold cm-transition-state">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>

        {{-- Company Profile Form Card --}}
        <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
            {{-- Card Header --}}
            <div class="bg-surface-container-low border-b border-outline-variant px-6 py-5 flex items-center gap-4">
                <span class="w-11 h-11 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface inline-flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg>
                </span>
                <div class="flex flex-col gap-0.5">
                    <h2 class="text-lg font-semibold leading-6 tracking-[-0.005em] text-secondary">{{ $company->company_name }}</h2>
                    <p class="text-sm text-on-surface-variant">Informasi Perusahaan &amp; Dokumen Lingkungan</p>
                </div>
            </div>

            {{-- Form Body --}}
            <form id="company-profile-form" method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="p-6 flex flex-col gap-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="flex flex-col gap-1.5">
                            <label for="company_name" class="text-sm font-semibold text-on-surface">Nama perusahaan</label>
                            <input id="company_name" name="company_name" type="text" required
                                   value="{{ old('company_name', $company->company_name) }}"
                                   placeholder="PT. Nusantara" class="{{ $inputClass }}">
                            @error('company_name') <p class="text-xs font-medium text-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="industry_sector" class="text-sm font-semibold text-on-surface">Sektor industri</label>
                            <div class="relative flex items-center">
                                <select id="industry_sector" name="industry_sector" required class="{{ $selectClass }}">
                                    <option value="">Pilih sektor industri</option>
                                    @foreach ($industry_sectors as $sector)
                                        <option value="{{ $sector }}" @selected(old('industry_sector', $company->industry_sector) === $sector)>{{ $sector }}</option>
                                    @endforeach
                                </select>
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                            @error('industry_sector') <p class="text-xs font-medium text-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="nib" class="text-sm font-semibold text-on-surface">NIB (Nomor Induk Berusaha)</label>
                            <input id="nib" name="nib" type="text" inputmode="numeric" maxlength="13" required
                                   value="{{ old('nib', $company->nib) }}"
                                   placeholder="13 digit angka" class="{{ $inputClass }} tabular-nums">
                            <p id="nib-client-error" class="hidden text-xs font-medium text-error"></p>
                            @error('nib') <p class="text-xs font-medium text-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="province" class="text-sm font-semibold text-on-surface">Provinsi (Penentu Grid PLN)</label>
                            <div class="relative flex items-center">
                                <select id="province" name="province" required class="{{ $selectClass }}">
                                    <option value="">Pilih provinsi</option>
                                    @foreach ($provinces as $prov)
                                        <option value="{{ $prov }}" @selected(old('province', $company->province) === $prov)>{{ $prov }}</option>
                                    @endforeach
                                </select>
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                            @error('province') <p class="text-xs font-medium text-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="industrial_area" class="text-sm font-semibold text-on-surface">Kawasan industri</label>
                            <input id="industrial_area" name="industrial_area" type="text"
                                   value="{{ old('industrial_area', $company->industrial_area) }}"
                                   placeholder="Contoh: Kawasan Industri Jababeka, Cikarang" class="{{ $inputClass }}">
                            @error('industrial_area') <p class="text-xs font-medium text-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="employee_count" class="text-sm font-semibold text-on-surface">Jumlah karyawan (FTE)</label>
                            <input id="employee_count" name="employee_count" type="number" min="1"
                                   value="{{ old('employee_count', $company->employee_count) }}"
                                   placeholder="Contoh: 120" class="{{ $inputClass }} tabular-nums">
                            @error('employee_count') <p class="text-xs font-medium text-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="active_facilities" class="text-sm font-semibold text-on-surface">Fasilitas aktif</label>
                            <input id="active_facilities" name="active_facilities" type="number" min="1"
                                   value="{{ old('active_facilities', $company->active_facilities) }}"
                                   placeholder="Contoh: 2" class="{{ $inputClass }} tabular-nums">
                            @error('active_facilities') <p class="text-xs font-medium text-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="annual_capacity_ton" class="text-sm font-semibold text-on-surface">Kapasitas (Ton/Thn)</label>
                            <input id="annual_capacity_ton" name="annual_capacity_ton" type="number" step="0.01" min="0"
                                   value="{{ old('annual_capacity_ton', $company->annual_capacity_ton) }}"
                                   placeholder="Contoh: 5000" class="{{ $inputClass }} tabular-nums">
                            @error('annual_capacity_ton') <p class="text-xs font-medium text-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="environmental_doc" class="text-sm font-semibold text-on-surface">Dokumen lingkungan</label>
                            <div class="relative flex items-center">
                                <select id="environmental_doc" name="environmental_doc" required class="{{ $selectClass }}">
                                    <option value="">Pilih jenis dokumen</option>
                                    @foreach (['AMDAL', 'UKL-UPL'] as $doc)
                                        <option value="{{ $doc }}" @selected($activeDocLabel === $doc)>{{ $doc }}</option>
                                    @endforeach
                                </select>
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                            @error('environmental_doc') <p class="text-xs font-medium text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Status Dokumen Lingkungan --}}
                    <div class="flex flex-col gap-2">
                        <span class="text-sm font-semibold text-on-surface">Status dokumen lingkungan (AMDAL / UKL-UPL)</span>
                        <div class="bg-surface-container-low border border-outline-variant rounded-lg p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5">
                                <span class="w-10 h-10 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface-variant inline-flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                                </span>
                                <div class="flex flex-col gap-0.5">
                                    <span class="text-sm font-semibold text-on-surface">
                                        {{ $activeDocLabel ? 'Dokumen terdaftar: ' . $activeDocLabel : 'Jenis dokumen belum dipilih' }}
                                    </span>
                                    <span class="text-xs text-on-surface-variant">
                                        Pilih jenis izin lingkungan di atas. Unggah berkas PDF (maks. 10 MB) akan tersedia setelah penyimpanan berkas diaktifkan backend.
                                    </span>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-lg bg-surface-container-lowest border border-outline-variant text-xs font-semibold text-on-surface-variant shrink-0">
                                {{ $activeDocLabel ?: 'Belum Lengkap' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Card Footer --}}
                <div class="border-t border-outline-variant bg-surface-container-low px-6 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <p class="text-sm text-on-surface-variant">
                        Provinsi menentukan faktor emisi Grid PLN (Scope 2) dan jumlah karyawan dipakai untuk intensitas emisi per FTE.
                    </p>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('calculator.index') }}"
                           class="inline-flex items-center justify-center h-10 px-4 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container text-sm font-semibold cm-transition-state">
                            Ke Kalkulator
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center h-10 px-5 rounded-lg bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold cursor-pointer cm-transition-state">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </section>
    </section>
</x-layouts.app>
