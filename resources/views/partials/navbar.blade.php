<header class="sticky top-0 z-30 w-full px-6 lg:px-12 pt-4 pb-2 pointer-events-none">
    <div class="pointer-events-auto max-w-7xl mx-auto w-full bg-surface-container-lowest border border-outline-variant rounded-full px-3 py-2 flex items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 pl-1 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-full">
            <span class="w-9 h-9 rounded-full bg-inverse-surface text-white inline-flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12.8 19.6A2 2 0 1 0 14 16H2"></path>
                    <path d="M17.5 8a2.5 2.5 0 1 1 2 4H2"></path>
                    <path d="M9.8 4.4A2 2 0 1 1 11 8H2"></path>
                </svg>
            </span>
            <span class="text-lg font-semibold leading-6 tracking-[-0.005em] text-on-surface">C-Metric</span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-7">
            @php
                $navItems = [
                    ['route' => 'home', 'match' => 'home', 'label' => 'Beranda'],
                    ['route' => 'calculator.index', 'match' => 'calculator.*', 'label' => 'Kalkulator Emisi'],
                    ['route' => 'dashboard', 'match' => 'dashboard', 'label' => 'Dasbor'],
                    ['route' => 'recommendations.index', 'match' => 'recommendations.*', 'label' => 'Target dan Rekomendasi'],
                ];
            @endphp
            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="text-sm font-semibold leading-5 cm-transition-state {{ $isActive ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3 shrink-0">
            @auth
                <a href="{{ route('profile.edit') }}"
                   class="inline-flex items-center justify-center h-9 px-3.5 rounded-full bg-surface-container-low hover:bg-surface-container border border-outline-variant text-sm font-semibold text-on-surface cm-transition-state">
                    {{ auth()->user()->company?->company_name ?? auth()->user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center justify-center h-9 px-4 rounded-full border border-outline-variant text-sm font-semibold text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low cursor-pointer cm-transition-state">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center h-9 px-3 rounded-full text-sm font-semibold cm-transition-state {{ request()->routeIs('login') ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-full bg-primary text-on-primary hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cm-transition-state text-sm font-semibold">
                    <span>Daftar</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>
            @endauth
        </div>
    </div>
</header>
