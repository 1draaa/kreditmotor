<x-layouts::app :title="__('Dashboard')">
    <div class="flex w-full flex-1 flex-col gap-8 p-4 lg:p-8">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <h1 class="text-2xl lg:text-3xl font-black text-slate-900">Ringkasan Akun</h1>
                <p class="text-slate-500 mt-1">Selamat datang, {{ auth()->user()->name }}.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('simulasi') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                    <span class="material-symbols-outlined text-lg">calculate</span>
                    Simulasi Baru
                </a>
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('customer.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold hover:bg-slate-200 transition">
                    Dashboard Utama
                </a>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-4">
            <div class="p-5 bg-white rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Pengajuan</p>
                <p class="text-3xl font-black text-slate-900 mt-2">{{ $stats['total'] }}</p>
            </div>
            <div class="p-5 bg-amber-50 rounded-2xl border border-amber-100 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Diproses</p>
                <p class="text-3xl font-black text-amber-900 mt-2">{{ $stats['pending'] }}</p>
            </div>
            <div class="p-5 bg-emerald-50 rounded-2xl border border-emerald-100 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Disetujui/Selesai</p>
                <p class="text-3xl font-black text-emerald-900 mt-2">{{ $stats['approved'] }}</p>
            </div>
            <div class="p-5 bg-rose-50 rounded-2xl border border-rose-100 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-rose-700">Ditolak</p>
                <p class="text-3xl font-black text-rose-900 mt-2">{{ $stats['rejected'] }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-md overflow-hidden">
                <div class="px-5 lg:px-7 py-5 border-b border-slate-50 flex justify-between items-center gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Pengajuan Saya</h3>
                        <p class="text-xs text-slate-500 mt-1">Status terbaru pengajuan kredit Anda.</p>
                    </div>
                    <a href="{{ route('customer.pengajuan') }}" class="text-sm font-bold text-blue-600 hover:text-blue-700">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px]">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="text-left px-5 lg:px-7 py-3 text-xs font-black uppercase tracking-wider text-slate-600">Motor</th>
                                <th class="text-left px-5 lg:px-7 py-3 text-xs font-black uppercase tracking-wider text-slate-600">Angsuran</th>
                                <th class="text-left px-5 lg:px-7 py-3 text-xs font-black uppercase tracking-wider text-slate-600">Status</th>
                                <th class="text-right px-5 lg:px-7 py-3 text-xs font-black uppercase tracking-wider text-slate-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($applications->take(5) as $application)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-5 lg:px-7 py-4">
                                        <p class="font-bold text-slate-900">{{ optional($application->motor)->name ?? '-' }}</p>
                                        <p class="text-xs text-slate-500">{{ $application->created_at->format('d M Y') }}</p>
                                    </td>
                                    <td class="px-5 lg:px-7 py-4 text-sm font-bold text-slate-700">Rp {{ number_format($application->monthly_installment, 0, ',', '.') }}</td>
                                    <td class="px-5 lg:px-7 py-4">
                                        <span class="inline-flex px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span>
                                    </td>
                                    <td class="px-5 lg:px-7 py-4 text-right">
                                        <a href="{{ route('customer.pengajuan.show', $application->id) }}" class="text-sm font-bold text-blue-600 hover:text-blue-700">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-7 py-12 text-center text-slate-500">
                                        Belum ada pengajuan. <a href="{{ route('katalog') }}" class="font-bold text-blue-600">Lihat katalog motor</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-md overflow-hidden flex flex-col">
                <div class="px-5 lg:px-7 py-5 border-b border-slate-50 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Simulasi Tersimpan</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $simulations->count() }} simulasi</p>
                    </div>
                    <a href="{{ route('simulasi') }}" class="p-2 bg-slate-50 rounded-lg text-slate-600 hover:bg-slate-100 transition" aria-label="Buat simulasi baru">
                        <span class="material-symbols-outlined text-lg">add</span>
                    </a>
                </div>
                <div class="flex-1 overflow-auto max-h-[500px]">
                    @forelse($simulations as $simulation)
                        <div class="p-5 border-b border-slate-50 last:border-b-0">
                            <div class="flex justify-between items-start gap-3">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $simulation->motor_name }}</p>
                                    <p class="text-xs text-slate-500">{{ $simulation->created_at->format('d M Y') }} • {{ $simulation->tenor }} bulan</p>
                                </div>
                                <form action="{{ route('simulations.destroy', $simulation) }}" method="POST" onsubmit="return confirm('Hapus simulasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 transition" aria-label="Hapus simulasi">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </form>
                            </div>
                            <div class="mt-3 p-3 bg-slate-50 rounded-xl">
                                <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Angsuran/Bulan</p>
                                <p class="text-lg font-black text-slate-900">Rp {{ number_format($simulation->monthly_installment, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ route('customer.riwayat-simulasi') }}" class="inline-flex items-center gap-1 mt-3 text-xs font-bold text-blue-600 hover:text-blue-700">Lihat Riwayat <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <span class="material-symbols-outlined text-4xl text-slate-300">calculate</span>
                            <p class="text-sm text-slate-500 mt-2">Belum ada simulasi tersimpan.</p>
                            <a href="{{ route('simulasi') }}" class="inline-flex mt-4 px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold">Buat Simulasi</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <x-creator-profile />
    </div>
</x-layouts::app>
