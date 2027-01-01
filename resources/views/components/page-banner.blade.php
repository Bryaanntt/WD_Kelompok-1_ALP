@props([
    'title',
    'image' => 'images/calculator-banner.jpg',
])

@php
    $hasBannerImage = $image && file_exists(public_path($image));
@endphp

<section class="relative overflow-hidden w-full bg-surface-container-low border-b border-outline-variant py-10 px-6 lg:px-12 text-center">
    @if ($hasBannerImage)
        <img src="{{ asset($image) }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover object-bottom pointer-events-none">
    @endif
    <div class="relative z-10 max-w-7xl mx-auto">
        <h1 class="text-[28px] sm:text-[32px] font-bold leading-9 tracking-[-0.015em] text-tertiary">
            {{ $title }}
        </h1>
    </div>
</section>
