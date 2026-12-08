<x-admin.layout :title="'Dashboard Admin'" :headerTitle="'Dashboard'">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 lg:gap-6 mb-8">
        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-3xl p-6 lg:p-8 shadow-xl text-white transform hover:scale-[1.02] transition-all duration-300">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs lg:text-sm font-semibold text-blue-100 uppercase tracking-widest">Total Pengajuan</p>
                    <p class="text-4xl lg:text-5xl font-black mt-3">{{ $totalApplications }}</p>
                    <div class="flex items-center gap-2 mt-4 bg-white/20 px-3 py-1 rounded-full w-fit">
                        <span class="material-symbols-outlined text-sm">{{ $appGrowth >= 0 ? 'trending_up' : 'trending_down' }}</span>
                        <span class="text-xs font-bold">{{ $appGrowth >= 0 ? '+' : '' }}{{ $appGrowth }}% bulan ini</span>
                    </div>
                </div>
                <div class="w-12 h-12 lg:w-16 lg:h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-3xl lg:text-4xl">description</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-3xl p-6 lg:p-8 shadow-xl text-white transform hover:scale-[1.02] transition-all duration-300">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs lg:text-sm font-semibold text-amber-100 uppercase tracking-widest">Menunggu Verifikasi</p>
                    <p class="text-4xl lg:text-5xl font-black mt-3">{{ $pendingApplications }}</p>
                    <div class="flex items-center gap-2 mt-4 bg-white/20 px-3 py-1 rounded-full w-fit">
                        <span class="material-symbols-outlined text-sm">schedule</span>
                        <span class="text-xs font-bold">Perlu review</span>
                    </div>
                </div>
                <div class="w-12 h-12 lg:w-16 lg:h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-3xl lg:text-4xl">pending_actions</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl p-6 lg:p-8 shadow-xl text-white transform hover:scale-[1.02] transition-all duration-300">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs lg:text-sm font-semibold text-emerald-100 uppercase tracking-widest">Unit Terjual</p>
                    <p class="text-4xl lg:text-5xl font-black mt-3">{{ $soldUnits }}</p>
                    <div class="flex items-center gap-2 mt-4 bg-white/20 px-3 py-1 rounded-full w-fit">
                        <span class="material-symbols-outlined text-sm">{{ $soldGrowth >= 0 ? 'trending_up' : 'trending_down' }}</span>
                        <span class="text-xs font-bold">{{ $soldGrowth >= 0 ? '+' : '' }}{{ $soldGrowth }}% bulan ini</span>
                    </div>
                </div>
                <div class="w-12 h-12 lg:w-16 lg:h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-3xl lg:text-4xl">check_circle</span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-slate-700 to-slate-900 rounded-3xl p-6 lg:p-8 shadow-xl text-white transform hover:scale-[1.02] transition-all duration-300">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs lg:text-sm font-semibold text-slate-300 uppercase tracking-widest">Stok Tersedia</p>
                    <p class="text-4xl lg:text-5xl font-black mt-3">{{ $availableStock }}</p>
                    <div class="flex items-center gap-2 mt-4 bg-white/10 px-3 py-1 rounded-full w-fit">
                        <span class="material-symbols-outlined text-sm">inventory</span>
                        <span class="text-xs font-bold">Unit ready</span>
                    </div>
                </div>
                <div class="w-12 h-12 lg:w-16 lg:h-16 bg-white/10 backdrop-blur rounded-2xl flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-3xl lg:text-4xl">warehouse</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
        <div class="xl:col-span-2 bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="px-5 lg:px-8 py-5 lg:py-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4 bg-gradient-to-r from-slate-50 to-white">
                <div>
                    <h3 class="text-xl lg:text-2xl font-extrabold text-slate-900">Pengajuan Terbaru</h3>
                    <p class="text-sm text-slate-500 font-medium mt-1">Pantau pengajuan yang masuk ke showroom.</p>
                </div>
                <a href="{{ route('admin.applications.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-slate-900 to-slate-800 text-white font-bold rounded-2xl hover:from-slate-800 hover:to-slate-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                    Lihat Semua
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px]">
                    <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                        <tr>
                            <th class="text-left px-5 lg:px-8 py-4 text-xs font-black text-slate-700 uppercase tracking-wider">Nasabah</th>
                            <th class="text-left px-5 lg:px-8 py-4 text-xs font-black text-slate-700 uppercase tracking-wider">Unit Motor</th>
                            <th class="text-left px-5 lg:px-8 py-4 text-xs font-black text-slate-700 uppercase tracking-wider">Status</th>
                            <th class="text-right px-5 lg:px-8 py-4 text-xs font-black text-slate-700 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentApplications as $app)
                            @php
                                $statusColors = [
                                    'pending' => 'bg-amber-100 text-amber-800',
                                    'verifikasi_admin' => 'bg-blue-100 text-blue-800',
                                    'perlu_unggah_ulang' => 'bg-rose-100 text-rose-800',
                                    'survey' => 'bg-indigo-100 text-indigo-800',
                                    'approved' => 'bg-emerald-100 text-emerald-800',
                                    'rejected' => 'bg-rose-100 text-rose-800',
                                    'completed' => 'bg-slate-100 text-slate-800',
                                ];
                                $statusLabels = [
                                    'pending' => 'Menunggu',
                                    'verifikasi_admin' => 'Verifikasi',
                                    'perlu_unggah_ulang' => 'Unggah Ulang',
                                    'survey' => 'Survei',
                                    'approved' => 'Disetujui',
                                    'rejected' => 'Ditolak',
                                    'completed' => 'Selesai',
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50 transition-all duration-300">
                                <td class="px-5 lg:px-8 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center shrink-0">
                                            <span class="text-xs font-black text-slate-700">{{ substr($app->customer_name, 0, 2) }}</span>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 truncate">{{ $app->customer_name }}</p>
                                            <p class="text-xs text-slate-500 font-medium">{{ $app->created_at->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 lg:px-8 py-4">
                                    <p class="font-bold text-slate-900">{{ optional($app->motor)->name ?? '-' }}</p>
                                    <p class="text-xs text-slate-500 font-medium">{{ optional($app->motor)->year ?? '-' }} • {{ optional($app->motor)->type ?? '-' }}</p>
                                </td>
                                <td class="px-5 lg:px-8 py-4">
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-black {{ $statusColors[$app->status] ?? 'bg-slate-100 text-slate-800' }}">
                                        {{ $statusLabels[$app->status] ?? $app->status }}
                                    </span>
                                </td>
                                <td class="px-5 lg:px-8 py-4 text-right">
                                    <a href="{{ route('admin.applications.show', $app->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-xl hover:bg-slate-800 transition-all duration-300">
                                        Review
                                        <span class="material-symbols-outlined text-base">arrow_forward</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-8 py-14 text-center">
                                    <div class="w-20 h-20 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-4">
                                        <span class="material-symbols-outlined text-4xl text-slate-400">inbox</span>
                                    </div>
                                    <p class="text-lg font-bold text-slate-700">Belum ada pengajuan</p>
                                    <p class="text-slate-500 text-sm mt-1">Pengajuan dari pelanggan akan tampil di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-6">
                <h3 class="text-lg font-extrabold text-slate-900 mb-4">Ringkasan Cepat</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-slate-600">group</span>
                            <span class="text-sm font-bold text-slate-700">Total User</span>
                        </div>
                        <span class="text-xl font-black text-slate-900">{{ $totalUsers }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-rose-600">mail</span>
                            <span class="text-sm font-bold text-slate-700">Pesan Belum Dibaca</span>
                        </div>
                        <span class="text-xl font-black text-slate-900">{{ $unreadMessages }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-emerald-600">inventory_2</span>
                            <span class="text-sm font-bold text-slate-700">Unit Tersedia</span>
                        </div>
                        <span class="text-xl font-black text-slate-900">{{ $availableStock }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-6">
                <h3 class="text-lg font-extrabold text-slate-900 mb-4">Aksi Cepat</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.motors.create') }}" class="p-4 rounded-2xl bg-blue-50 text-blue-700 hover:bg-blue-100 transition text-center">
                        <span class="material-symbols-outlined text-3xl block mb-1">add_box</span>
                        <span class="text-xs font-bold">Tambah Motor</span>
                    </a>
                    <a href="{{ route('admin.applications.index') }}" class="p-4 rounded-2xl bg-amber-50 text-amber-700 hover:bg-amber-100 transition text-center">
                        <span class="material-symbols-outlined text-3xl block mb-1">description</span>
                        <span class="text-xs font-bold">Pengajuan</span>
                    </a>
                    <a href="{{ route('admin.messages.index') }}" class="p-4 rounded-2xl bg-rose-50 text-rose-700 hover:bg-rose-100 transition text-center">
                        <span class="material-symbols-outlined text-3xl block mb-1">mail</span>
                        <span class="text-xs font-bold">Pesan</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="p-4 rounded-2xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition text-center">
                        <span class="material-symbols-outlined text-3xl block mb-1">group</span>
                        <span class="text-xs font-bold">User</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <x-creator-profile />
</x-admin.layout>
