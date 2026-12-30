<header class="sticky top-0 z-30 w-full px-6 lg:px-12 pt-4 pb-2 pointer-events-none">
    <div class="pointer-events-auto max-w-7xl mx-auto w-full bg-surface-container-lowest border border-outline-variant rounded-full px-3 py-2 flex items-center justify-between gap-6">
        <a href="{{ route('home') }}" aria-label="C-Metric — Beranda" class="inline-flex items-center gap-2.5 pl-1 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" class="shrink-0" aria-hidden="true">
                <path d="M18.36 5.64A9 9 0 1 0 18.36 18.36" stroke="#004795" stroke-width="2.2" stroke-linecap="round" />
                <path d="M15.85 7.73A5.75 5.75 0 1 0 15.85 16.27" stroke="#3A6566" stroke-width="2.2" stroke-linecap="round" />
                <path d="M13.54 10.03A2.5 2.5 0 1 0 13.54 13.97" stroke="#00561C" stroke-width="2.2" stroke-linecap="round" />
            </svg>
            <span class="text-lg font-bold leading-6 tracking-[-0.015em] text-on-surface">C-Metric</span>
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

        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            @auth
                @php $isProfileActive = request()->routeIs('profile.*'); @endphp
                <a href="{{ route('profile.edit') }}"
                   @if ($isProfileActive) aria-current="page" @endif
                   class="hidden sm:inline-flex items-center justify-center gap-2 h-9 px-3.5 rounded-full border text-sm font-semibold cm-transition-state {{ $isProfileActive ? 'bg-primary border-primary text-on-primary hover:bg-primary-hover' : 'bg-surface-container-low hover:bg-surface-container border-outline-variant text-on-surface' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg>
                    <span>{{ auth()->user()->company?->company_name ?? auth()->user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center justify-center h-9 px-4 rounded-full border border-outline-variant text-sm font-semibold text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low cursor-pointer cm-transition-state">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="hidden sm:inline-flex items-center justify-center h-9 px-3 rounded-full text-sm font-semibold cm-transition-state {{ request()->routeIs('login') ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="hidden sm:inline-flex items-center justify-center gap-2 h-10 px-5 rounded-full bg-primary text-on-primary hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 cm-transition-state text-sm font-semibold">
                    <span>Daftar</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>
            @endauth

            {{-- Tombol Hamburger Mobile (< md) --}}
            <button type="button"
                    id="mobile-menu-toggle"
                    aria-controls="mobile-nav-menu"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-full border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cm-transition-state">
                <svg id="mobile-menu-icon-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" x2="20" y1="6" y2="6" />
                    <line x1="4" x2="20" y1="12" y2="12" />
                    <line x1="4" x2="20" y1="18" y2="18" />
                </svg>
                <svg id="mobile-menu-icon-close" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hidden" aria-hidden="true">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Panel Menu Mobile (< md) --}}
    <div id="mobile-nav-menu" class="hidden md:hidden pointer-events-auto max-w-7xl mx-auto mt-2 bg-surface-container-lowest border border-outline-variant rounded-2xl p-4 shadow-sm">
        <nav aria-label="Navigasi mobile" class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="px-3.5 py-2.5 rounded-xl text-sm font-semibold cm-transition-state {{ $isActive ? 'bg-primary-container/60 text-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="mt-3 pt-3 border-t border-outline-variant flex flex-col gap-2 sm:hidden">
            @auth
                <a href="{{ route('profile.edit') }}"
                   class="inline-flex items-center justify-center h-10 px-4 rounded-xl bg-surface-container-low border border-outline-variant text-sm font-semibold text-on-surface">
                    {{ auth()->user()->company?->company_name ?? auth()->user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center h-10 px-4 rounded-xl border border-outline-variant text-sm font-semibold text-on-surface-variant hover:bg-surface-container-low cursor-pointer">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center h-10 px-4 rounded-xl border border-outline-variant text-sm font-semibold text-on-surface hover:bg-surface-container-low">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold">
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
