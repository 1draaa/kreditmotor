<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard' }} | MotoLease</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 font-sans text-slate-900">
    @php
        $adminUnreadMessages = \App\Models\ContactMessage::where('is_read', false)->count();
        $adminPendingApplications = \App\Models\Application::whereIn('status', ['pending', 'verifikasi_admin'])->count();
        $adminNavClass = fn (bool $active) => $active
            ? 'bg-gradient-to-r from-slate-800 to-slate-900 text-white font-bold shadow-lg shadow-slate-900/20'
            : 'text-slate-300 hover:bg-slate-800 hover:text-white font-medium';
    @endphp

    <div x-data="{ sidebarOpen: false }" class="min-h-screen lg:flex">
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-40 lg:hidden"></div>

        <aside
            x-cloak
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-slate-900 to-slate-950 text-white shadow-2xl transition-transform duration-300 flex flex-col lg:static lg:translate-x-0 lg:shrink-0"
        >
            <div class="p-6 lg:p-8 border-b border-slate-800">
                <div class="flex items-center justify-between gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                            <span class="material-symbols-outlined text-2xl">directions_car</span>
                        </div>
                        <div>
                            <h1 class="text-2xl font-black tracking-tight">MotoLease</h1>
                            <p class="text-xs text-slate-400 font-medium">Admin Panel</p>
                        </div>
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="lg:hidden p-2 rounded-xl text-slate-300 hover:bg-slate-800" aria-label="Tutup menu">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
            </div>

            <nav class="p-4 lg:p-6 space-y-2 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl transition-all duration-300 {{ $adminNavClass(request()->routeIs('admin.dashboard')) }}">
                    <span class="material-symbols-outlined text-2xl">dashboard</span>
                    <span class="text-base">Dashboard</span>
                </a>
                <a href="{{ route('admin.motors.index') }}" class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl transition-all duration-300 {{ $adminNavClass(request()->routeIs('admin.motors.*')) }}">
                    <span class="material-symbols-outlined text-2xl">inventory_2</span>
                    <span class="text-base">Manajemen Stok</span>
                </a>
                <a href="{{ route('admin.applications.index') }}" class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl transition-all duration-300 {{ $adminNavClass(request()->routeIs('admin.applications.*')) }}">
                    <span class="material-symbols-outlined text-2xl">description</span>
                    <span class="text-base flex-1">Daftar Pengajuan</span>
                    @if($adminPendingApplications > 0)
                        <span class="min-w-6 h-6 px-2 rounded-full bg-amber-500 text-slate-950 text-xs font-black flex items-center justify-center">{{ $adminPendingApplications }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.payments.index') }}" class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl transition-all duration-300 {{ $adminNavClass(request()->routeIs('admin.payments.*')) }}">
                    <span class="material-symbols-outlined text-2xl">payments</span>
                    <span class="text-base">Riwayat Pembayaran</span>
                </a>
                <a href="{{ route('admin.messages.index') }}" class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl transition-all duration-300 {{ $adminNavClass(request()->routeIs('admin.messages.*')) }}">
                    <span class="material-symbols-outlined text-2xl">mail</span>
                    <span class="text-base flex-1">Pesan Masuk</span>
                    @if($adminUnreadMessages > 0)
                        <span class="min-w-6 h-6 px-2 rounded-full bg-rose-500 text-white text-xs font-black flex items-center justify-center">{{ $adminUnreadMessages }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.users.index') }}" class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl transition-all duration-300 {{ $adminNavClass(request()->routeIs('admin.users.*')) }}">
                    <span class="material-symbols-outlined text-2xl">group</span>
                    <span class="text-base">Manajemen User</span>
                </a>
                <a href="{{ route('admin.settings') }}" class="group flex items-center gap-4 px-5 py-3.5 rounded-2xl transition-all duration-300 {{ $adminNavClass(request()->routeIs('admin.settings')) }}">
                    <span class="material-symbols-outlined text-2xl">settings</span>
                    <span class="text-base">Pengaturan</span>
                </a>
            </nav>

            <div class="mt-auto p-4 lg:p-6 border-t border-slate-800">
                <div class="bg-slate-800/50 rounded-2xl p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shrink-0">
                            <span class="text-sm font-black">{{ substr(auth()->user()->name, 0, 2) }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            <header class="bg-white/80 backdrop-blur-xl border-b border-slate-200 px-4 lg:px-10 py-5 lg:py-7 sticky top-0 z-30">
                <div class="flex justify-between items-center gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200" aria-label="Buka menu">
                            <span class="material-symbols-outlined">menu</span>
                        </button>
                        <div class="min-w-0">
                            <h2 class="text-2xl lg:text-4xl font-extrabold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent truncate">{{ $headerTitle ?? 'Dashboard' }}</h2>
                            <p class="text-slate-500 mt-1 lg:mt-2 text-sm lg:text-base font-medium truncate">Selamat datang kembali, {{ auth()->user()->name }}!</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 lg:gap-4">
                        <a href="{{ route('admin.messages.index') }}" class="relative p-3 lg:p-4 bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-800 rounded-2xl transition-all duration-300 shadow-sm hover:shadow" title="Pesan masuk">
                            <span class="material-symbols-outlined text-xl lg:text-2xl">notifications</span>
                            @if($adminUnreadMessages > 0)
                                <span class="absolute -top-1 -right-1 min-w-6 h-6 px-1.5 bg-gradient-to-r from-rose-500 to-pink-500 text-white text-xs font-bold rounded-full flex items-center justify-center shadow-lg">{{ $adminUnreadMessages }}</span>
                            @endif
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 lg:gap-3 px-4 lg:px-6 py-3 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white font-bold rounded-2xl transition-all duration-300 shadow-lg hover:shadow-xl">
                                <span class="material-symbols-outlined text-xl">logout</span>
                                <span class="hidden sm:inline">Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="p-4 lg:p-10">
                @if(session('success'))
                    <div class="mb-6 bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl shadow-sm flex items-start gap-3">
                        <span class="material-symbols-outlined">check_circle</span>
                        <p class="font-bold">{{ session('success') }}</p>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 bg-gradient-to-r from-rose-50 to-pink-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-2xl shadow-sm flex items-start gap-3">
                        <span class="material-symbols-outlined">error</span>
                        <p class="font-bold">{{ session('error') }}</p>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
