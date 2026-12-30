<x-layouts.app title="Profil Perusahaan — C-Metric">
    <section class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
        <x-card class="p-8">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Profil Perusahaan</h1>
                    <p class="text-sm text-slate-600 mt-1">Provinsi menentukan faktor emisi Grid PLN (Scope 2) dan jumlah karyawan dipakai untuk intensitas emisi per FTE.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">Grid Aktif: {{ $company->grid_region }}</span>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-input name="company_name" label="Nama Perusahaan" required :value="$company->company_name" />
                    <div>
                        <label for="industry_sector" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Sektor Industri</label>
                        <select id="industry_sector" name="industry_sector" required class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white">
                            <option value="">-- Pilih Sektor Industri --</option>
                            @foreach ($industry_sectors as $sector)
                                <option value="{{ $sector }}" @selected(old('industry_sector', $company->industry_sector) === $sector)>{{ $sector }}</option>
                            @endforeach
                        </select>
                        @error('industry_sector') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <x-input name="nib" label="NIB (13 Digit Angka)" maxlength="13" required :value="$company->nib" placeholder="1234567890123" />
                    <div>
                        <label for="environmental_doc" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Dokumen Lingkungan</label>
                        <select id="environmental_doc" name="environmental_doc" required class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white">
                            <option value="">-- Pilih Dokumen --</option>
                            @foreach (['AMDAL', 'UKL-UPL'] as $doc)
                                <option value="{{ $doc }}" @selected(old('environmental_doc', $company->environmental_doc?->value) === $doc)>{{ $doc }}</option>
                            @endforeach
                        </select>
                        @error('environmental_doc') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="province" class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Provinsi (Penentu Grid PLN)</label>
                        <select id="province" name="province" required class="mt-1 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white">
                            <option value="">-- Pilih Provinsi --</option>
                            @foreach ($provinces as $prov)
                                <option value="{{ $prov }}" @selected(old('province', $company->province) === $prov)>{{ $prov }}</option>
                            @endforeach
                        </select>
                        @error('province') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <x-input name="industrial_area" label="Kawasan Industri" :value="$company->industrial_area" placeholder="Contoh: Kawasan Industri Makassar" />
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <x-input name="active_facilities" type="number" min="1" label="Fasilitas Aktif" :value="$company->active_facilities" />
                    <x-input name="annual_capacity_ton" type="number" step="0.01" min="0" label="Kapasitas (Ton/Thn)" :value="$company->annual_capacity_ton" />
                    <x-input name="employee_count" type="number" min="1" label="Jumlah Karyawan (FTE)" :value="$company->employee_count" />
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">Simpan &amp; Lanjut ke Kalkulator</button>
                </div>
            </form>
        </x-card>
    </section>
</x-layouts.app>