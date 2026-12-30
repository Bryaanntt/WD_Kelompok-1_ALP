<header class="sticky top-0 z-30 bg-white border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg text-slate-900">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-900 text-white text-sm">C</span>
            <span>C-Metric</span>
        </a>

        <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
            <a href="{{ route('home') }}" class="hover:text-slate-900 {{ request()->routeIs('home') ? 'text-slate-900 font-semibold' : '' }}">Beranda</a>
            <a href="{{ route('calculator.index') }}" class="hover:text-slate-900 {{ request()->routeIs('calculator.*') ? 'text-slate-900 font-semibold' : '' }}">Kalkulator Emisi</a>
            <a href="{{ route('dashboard') }}" class="hover:text-slate-900 {{ request()->routeIs('dashboard') ? 'text-slate-900 font-semibold' : '' }}">Dasbor</a>
            <a href="{{ route('recommendations.index') }}" class="hover:text-slate-900 {{ request()->routeIs('recommendations.*') ? 'text-slate-900 font-semibold' : '' }}">Rekomendasi</a>
        </nav>

        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('profile.edit') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-sm font-medium text-slate-800">
                    {{ auth()->user()->company?->company_name ?? auth()->user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-100 cursor-pointer">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-sm font-medium text-slate-800">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-sm font-medium text-white">Daftar</a>
            @endauth
        </div>
    </div>
</header>