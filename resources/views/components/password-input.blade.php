@props([
    'id' => 'password',
    'name' => 'password',
    'label' => 'Kata sandi',
    'placeholder' => 'Masukkan kata sandi',
    'autocomplete' => 'current-password',
    'required' => true,
    'toggleLabel' => 'Lihat kata sandi',
])

<div>
    <label for="{{ $id }}" class="block text-xs font-semibold text-on-surface">{{ $label }}</label>
    <div class="relative mt-1.5 flex items-center">
        <input id="{{ $id }}"
               name="{{ $name }}"
               type="password"
               autocomplete="{{ $autocomplete }}"
               @if ($required) required @endif
               placeholder="{{ $placeholder }}"
               {{ $attributes->merge([
                   'class' => 'w-full h-11 rounded-lg border border-outline-variant bg-surface-container-lowest pl-3.5 pr-11 text-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 cm-transition-state',
               ]) }}>
        <button type="button"
                data-toggle-password="{{ $id }}"
                aria-pressed="false"
                aria-label="{{ $toggleLabel }}"
                class="absolute right-3 inline-flex items-center justify-center text-on-surface-variant hover:text-on-surface cursor-pointer cm-transition-state">
            <svg data-eye-open xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                <circle cx="12" cy="12" r="3" />
            </svg>
            <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="hidden" aria-hidden="true">
                <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                <path d="m2 2 20 20" />
            </svg>
        </button>
    </div>
    @error($name)
        <p class="mt-1 text-xs font-medium text-error">{{ $message }}</p>
    @enderror
    {{ $slot }}
</div>
