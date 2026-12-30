<x-layouts.app title="Profil Perusahaan — C-Metric">
    @php
        $selectClass = 'cm-select cm-select-field';
    @endphp

    <section class="max-w-3xl mx-auto px-6 py-10">
        <x-card class="p-6 sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="text-[22px] font-bold leading-7 tracking-[-0.01em] text-on-surface">Profil Perusahaan</h1>
                    <p class="text-sm leading-5 text-on-surface-variant mt-1">Provinsi menentukan faktor emisi Grid PLN (Scope 2) dan jumlah karyawan dipakai untuk intensitas emisi per FTE.</p>
                </div>
                <span class="px-3 py-1 rounded-md bg-tertiary-container text-on-tertiary-container text-xs font-semibold">
                    Grid Aktif: {{ $company->grid_region }}
                </span>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-input name="company_name" label="Nama Perusahaan" required :value="$company->company_name" />
                    <div>
                        <label for="industry_sector" class="block text-xs font-semibold uppercase tracking-[0.05em] text-on-surface-variant">Sektor Industri</label>
                        <div class="relative mt-1.5 flex items-center">
                            <select id="industry_sector" name="industry_sector" required class="{{ $selectClass }}">
                                <option value="">-- Pilih Sektor Industri --</option>
                                @foreach ($industry_sectors as $sector)
                                    <option value="{{ $sector }}" @selected(old('industry_sector', $company->industry_sector) === $sector)>{{ $sector }}</option>
                                @endforeach
                            </select>
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                        @error('industry_sector') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-input name="nib" label="NIB (13 Digit Angka)" maxlength="13" required :value="$company->nib" placeholder="1234567890123" class="tabular-nums" />
                    <div>
                        <label for="environmental_doc" class="block text-xs font-semibold uppercase tracking-[0.05em] text-on-surface-variant">Dokumen Lingkungan</label>
                        <div class="relative mt-1.5 flex items-center">
                            <select id="environmental_doc" name="environmental_doc" required class="{{ $selectClass }}">
                                <option value="">-- Pilih Dokumen --</option>
                                @foreach (['AMDAL', 'UKL-UPL'] as $doc)
                                    <option value="{{ $doc }}" @selected(old('environmental_doc', $company->environmental_doc?->value) === $doc)>{{ $doc }}</option>
                                @endforeach
                            </select>
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                        @error('environmental_doc') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="province" class="block text-xs font-semibold uppercase tracking-[0.05em] text-on-surface-variant">Provinsi (Penentu Grid PLN)</label>
                        <div class="relative mt-1.5 flex items-center">
                            <select id="province" name="province" required class="{{ $selectClass }}">
                                <option value="">-- Pilih Provinsi --</option>
                                @foreach ($provinces as $prov)
                                    <option value="{{ $prov }}" @selected(old('province', $company->province) === $prov)>{{ $prov }}</option>
                                @endforeach
                            </select>
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-3 text-on-surface-variant" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                        @error('province') <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p> @enderror
                    </div>
                    <x-input name="industrial_area" label="Kawasan Industri" :value="$company->industrial_area" placeholder="Contoh: Kawasan Industri Makassar" />
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <x-input name="active_facilities" type="number" min="1" label="Fasilitas Aktif" :value="$company->active_facilities" />
                    <x-input name="annual_capacity_ton" type="number" step="0.01" min="0" label="Kapasitas (Ton/Thn)" :value="$company->annual_capacity_ton" />
                    <x-input name="employee_count" type="number" min="1" label="Jumlah Karyawan (FTE)" :value="$company->employee_count" />
                </div>

                <div class="pt-4 border-t border-surface-variant flex justify-end">
                    <button type="submit" class="h-11 px-6 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold cursor-pointer cm-transition-state">
                        Simpan &amp; Lanjut ke Kalkulator
                    </button>
                </div>
            </form>
        </x-card>
    </section>
</x-layouts.app>
