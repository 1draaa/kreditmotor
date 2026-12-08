<x-layouts::customer :title="__('Riwayat Simulasi')">
    <header class="bg-white/80 backdrop-blur-xl border-b border-slate-200 px-4 lg:px-10 py-6 lg:py-8 sticky top-16 lg:top-0 z-40">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <h2 class="text-2xl lg:text-4xl font-extrabold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Riwayat Simulasi</h2>
                <p class="text-sm lg:text-base text-slate-500 mt-1 lg:mt-2 font-medium">Simulasi kredit yang pernah Anda simpan.</p>
            </div>
            <a href="{{ route('simulasi') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
                <span class="material-symbols-outlined text-lg">calculate</span>
                Buat Simulasi Baru
            </a>
        </div>
    </header>

    <div class="p-4 lg:p-10">
        @if(session('status'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl font-semibold">{{ session('status') }}</div>
        @endif
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl font-semibold">{{ session('success') }}</div>
        @endif

        @if($simulations->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-10 lg:p-16 text-center">
                <div class="w-24 h-24 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-5xl text-slate-400">calculate</span>
                </div>
                <h3 class="text-2xl font-extrabold text-slate-900 mb-2">Belum ada riwayat simulasi</h3>
                <p class="text-slate-500 mb-7">Hitung cicilan motor impian Anda lalu simpan hasilnya agar mudah dibandingkan.</p>
                <a href="{{ route('simulasi') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-slate-900 text-white font-bold hover:bg-slate-800 transition">
                    <span class="material-symbols-outlined">calculate</span>
                    Mulai Simulasi
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                @foreach($simulations as $simulation)
                    <article class="bg-white rounded-3xl border border-slate-200 shadow-lg p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest">Simulasi Kredit</p>
                                <h3 class="text-xl font-extrabold text-slate-900 mt-1">{{ $simulation->motor_name }}</h3>
                                <p class="text-xs text-slate-500 mt-1">{{ $simulation->created_at->translatedFormat('d F Y H:i') }}</p>
                            </div>
                            <span class="text-xs font-bold bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full">{{ $simulation->tenor }} bulan</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mt-5">
                            <div class="p-3 rounded-xl bg-slate-50">
                                <p class="text-[10px] font-bold uppercase text-slate-400">Harga</p>
                                <p class="font-black text-slate-900">Rp {{ number_format($simulation->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50">
                                <p class="text-[10px] font-bold uppercase text-slate-400">DP</p>
                                <p class="font-black text-slate-900">Rp {{ number_format($simulation->dp, 0, ',', '.') }}</p>
                            </div>
                            <div class="p-3 rounded-xl bg-indigo-50 col-span-2">
                                <p class="text-[10px] font-bold uppercase text-indigo-400">Angsuran per Bulan</p>
                                <p class="text-xl font-black text-indigo-700">Rp {{ number_format($simulation->monthly_installment, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mt-5 pt-5 border-t border-slate-100">
                            <a href="{{ route('simulasi', ['motor' => \Illuminate\Support\Str::slug($simulation->motor_name)]) }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-indigo-50 text-indigo-700 text-sm font-bold hover:bg-indigo-100 transition">
                                <span class="material-symbols-outlined text-base">open_in_new</span>
                                Buka Simulasi
                            </a>
                            @if($simulation->motor_id)
                                <a href="{{ route('pengajuan.create', ['motor_id' => $simulation->motor_id, 'dp' => $simulation->dp, 'tenor' => $simulation->tenor]) }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-50 text-emerald-700 text-sm font-bold hover:bg-emerald-100 transition">
                                    <span class="material-symbols-outlined text-base">send</span>
                                    Ajukan
                                </a>
                            @else
                                <a href="{{ route('katalog', ['q' => $simulation->motor_name]) }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-50 text-emerald-700 text-sm font-bold hover:bg-emerald-100 transition">
                                    <span class="material-symbols-outlined text-base">search</span>
                                    Cari Motor
                                </a>
                            @endif
                            <form action="{{ route('simulations.destroy', $simulation) }}" method="POST" onsubmit="return confirm('Hapus simulasi ini?')" class="ml-auto">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-rose-50 text-rose-700 text-sm font-bold hover:bg-rose-100 transition">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts::customer>
