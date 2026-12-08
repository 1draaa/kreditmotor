<header x-data="{ mobileOpen: false }" class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl top-0 z-50 shadow-[0_20px_40px_rgba(0,30,64,0.06)] fixed w-full">
    <div class="flex justify-between items-center w-full px-4 lg:px-6 py-4 max-w-screen-2xl mx-auto gap-4">
        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="text-2xl font-black tracking-tighter text-blue-950 dark:text-white font-headline hover:text-blue-700 transition-colors">MotoLease</a>
            <nav class="hidden lg:flex items-center gap-6">
                <a class="font-headline font-bold text-lg leading-tight {{ request()->routeIs('katalog*') ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : 'text-slate-500 font-medium' }} hover:text-blue-700 transition-colors duration-200" href="{{ route('katalog') }}">Katalog</a>
                <a class="font-headline font-bold text-lg leading-tight {{ request()->routeIs('galeri') ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : 'text-slate-500 font-medium' }} hover:text-blue-700 transition-colors duration-200" href="{{ route('galeri') }}">Galeri</a>
                <a class="font-headline font-bold text-lg leading-tight {{ request()->routeIs('pembiayaan') ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : 'text-slate-500 font-medium' }} hover:text-blue-700 transition-colors duration-200" href="{{ route('pembiayaan') }}">Pembiayaan</a>
                <a class="font-headline font-bold text-lg leading-tight {{ request()->routeIs('asuransi') ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : 'text-slate-500 font-medium' }} hover:text-blue-700 transition-colors duration-200" href="{{ route('asuransi') }}">Asuransi</a>
                <a class="font-headline font-bold text-lg leading-tight {{ request()->routeIs('bantuan') ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : 'text-slate-500 font-medium' }} hover:text-blue-700 transition-colors duration-200" href="{{ route('bantuan') }}">Bantuan</a>
            </nav>
        </div>

        <div class="flex items-center gap-2 sm:gap-4">
            <form action="{{ route('katalog') }}" method="GET" class="hidden xl:flex items-center bg-surface-container-high rounded-full px-4 py-2 gap-2">
                <span class="material-symbols-outlined text-outline text-xl">search</span>
                <input name="q" value="{{ request('q') }}" class="bg-transparent border-none focus:ring-0 text-sm w-40" placeholder="Cari model..." type="search" aria-label="Cari motor">
                <button type="submit" class="text-xs font-bold text-primary hover:text-blue-700">Cari</button>
            </form>

            <a href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('admin.dashboard') : route('customer.pengajuan')) : route('login') }}"
               class="p-2.5 rounded-full text-slate-500 hover:text-primary hover:bg-slate-100 transition-colors"
               title="{{ auth()->check() ? 'Lihat pengajuan saya' : 'Masuk untuk melihat pengajuan' }}">
                <span class="material-symbols-outlined align-middle">notifications</span>
            </a>

            @guest
                <a class="text-sm font-bold text-primary hover:text-primary-container px-3 sm:px-4 py-2 rounded-lg border border-primary/20 transition-all" href="{{ route('login') }}">Login/Daftar</a>
            @endguest

            @auth
                <div class="hidden sm:flex items-center gap-3">
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('customer.dashboard') }}" class="text-sm font-bold text-slate-700 hover:text-blue-600 transition-colors">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-bold text-rose-600 hover:text-rose-700 px-4 py-2 rounded-lg border border-rose-200 transition-all">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth

            <button type="button" @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Buka menu navigasi">
                <span class="material-symbols-outlined text-2xl" x-text="mobileOpen ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <div x-show="mobileOpen" x-cloak x-transition class="lg:hidden border-t border-slate-100 bg-white px-4 py-5 shadow-xl">
        <form action="{{ route('katalog') }}" method="GET" class="flex items-center gap-2 bg-slate-100 rounded-xl px-4 py-3 mb-4">
            <span class="material-symbols-outlined text-slate-500">search</span>
            <input name="q" value="{{ request('q') }}" class="bg-transparent border-none focus:ring-0 text-sm flex-1" placeholder="Cari motor..." type="search">
            <button type="submit" class="text-sm font-bold text-primary">Cari</button>
        </form>
        <nav class="grid gap-1">
            <a class="px-4 py-3 rounded-xl font-bold {{ request()->routeIs('katalog*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}" href="{{ route('katalog') }}">Katalog</a>
            <a class="px-4 py-3 rounded-xl font-bold {{ request()->routeIs('galeri') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}" href="{{ route('galeri') }}">Galeri</a>
            <a class="px-4 py-3 rounded-xl font-bold {{ request()->routeIs('pembiayaan') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}" href="{{ route('pembiayaan') }}">Pembiayaan</a>
            <a class="px-4 py-3 rounded-xl font-bold {{ request()->routeIs('asuransi') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}" href="{{ route('asuransi') }}">Asuransi</a>
            <a class="px-4 py-3 rounded-xl font-bold {{ request()->routeIs('bantuan') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}" href="{{ route('bantuan') }}">Bantuan</a>
        </nav>
        @auth
            <div class="mt-4 pt-4 border-t border-slate-100 grid gap-2">
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('customer.dashboard') }}" class="px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50">Dashboard Saya</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 rounded-xl font-bold text-rose-600 hover:bg-rose-50">Logout</button>
                </form>
            </div>
        @endauth
    </div>
</header>
