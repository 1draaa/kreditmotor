<x-admin.layout :title="'Manajemen Stok'" :headerTitle="'Manajemen Stok'">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 lg:mb-8">
        <div>
            <h3 class="text-xl lg:text-2xl font-extrabold text-slate-900">Daftar Unit Motor</h3>
            <p class="text-slate-500 mt-1 font-medium text-sm lg:text-base">Kelola stok, harga, dan ketersediaan unit di showroom.</p>
        </div>
        <a href="{{ route('admin.motors.create') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 lg:px-7 py-3.5 rounded-2xl font-black hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl">
            <span class="material-symbols-outlined text-xl">add</span>
            Tambah Unit Baru
        </a>
    </div>

    <form action="{{ route('admin.motors.index') }}" method="GET" class="bg-white rounded-3xl border border-slate-200 shadow-sm p-4 lg:p-5 mb-6 grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Cari Unit</label>
            <div class="flex items-center gap-2 bg-slate-50 rounded-xl px-4 py-3 border border-slate-200">
                <span class="material-symbols-outlined text-slate-400">search</span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama, merek, atau tipe motor..." class="w-full bg-transparent border-none focus:ring-0 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Status</label>
            <select name="status" class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm">
                <option value="">Semua status</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
                <option value="sold" {{ request('status') === 'sold' ? 'selected' : '' }}>Terjual</option>
            </select>
        </div>
        <div class="flex gap-2">
            @if(request()->filled('q') || request()->filled('status'))
                <a href="{{ route('admin.motors.index') }}" class="flex-1 text-center px-4 py-3 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold hover:bg-slate-200 transition">Reset</a>
            @endif
            <button type="submit" class="flex-1 px-4 py-3 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">Filter</button>
        </div>
    </form>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px]">
                <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                    <tr>
                        <th class="text-left px-5 lg:px-7 py-4 text-xs font-black text-slate-700 uppercase">Foto</th>
                        <th class="text-left px-5 lg:px-7 py-4 text-xs font-black text-slate-700 uppercase">Nama Motor</th>
                        <th class="text-left px-5 lg:px-7 py-4 text-xs font-black text-slate-700 uppercase">Tipe</th>
                        <th class="text-left px-5 lg:px-7 py-4 text-xs font-black text-slate-700 uppercase">Harga</th>
                        <th class="text-left px-5 lg:px-7 py-4 text-xs font-black text-slate-700 uppercase">Status</th>
                        <th class="text-right px-5 lg:px-7 py-4 text-xs font-black text-slate-700 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($motors as $motor)
                        @php
                            $image = $motor->image
                                ? (\Illuminate\Support\Str::startsWith($motor->image, ['http://', 'https://']) ? $motor->image : asset('storage/' . $motor->image))
                                : 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=300&auto=format&fit=crop';
                        @endphp
                        <tr class="hover:bg-slate-50 transition-all duration-300">
                            <td class="px-5 lg:px-7 py-4">
                                <img src="{{ $image }}" alt="{{ $motor->name }}" class="w-16 h-16 lg:w-20 lg:h-20 object-cover rounded-2xl border border-slate-200 shadow-sm">
                            </td>
                            <td class="px-5 lg:px-7 py-4">
                                <p class="font-bold text-slate-900 text-base lg:text-lg">{{ $motor->brand }} {{ $motor->name }}</p>
                                <p class="text-slate-500 font-medium text-xs lg:text-sm mt-1">Tahun {{ $motor->year }} • {{ number_format($motor->odometer, 0, ',', '.') }} km • {{ $motor->galleries->count() }} foto</p>
                            </td>
                            <td class="px-5 lg:px-7 py-4">
                                <span class="text-slate-700 font-semibold">{{ $motor->type }}</span>
                            </td>
                            <td class="px-5 lg:px-7 py-4">
                                <p class="font-black text-slate-900">Rp {{ number_format($motor->price, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-5 lg:px-7 py-4">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-black {{ $motor->is_available ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-800' }}">
                                    {{ $motor->is_available ? 'Tersedia' : 'Terjual' }}
                                </span>
                            </td>
                            <td class="px-5 lg:px-7 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('katalog.show', $motor->id) }}" target="_blank" class="p-2.5 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl transition" title="Lihat di katalog">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                    </a>
                                    <a href="{{ route('admin.motors.edit', $motor) }}" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl transition" title="Edit unit">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>
                                    <form action="{{ route('admin.motors.destroy', $motor) }}" method="POST" onsubmit="return confirm('Yakin hapus unit ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl transition" title="Hapus unit">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-16 text-center">
                                <div class="w-24 h-24 mx-auto bg-slate-100 rounded-full flex items-center justify-center mb-4">
                                    <span class="material-symbols-outlined text-5xl text-slate-400">directions_car</span>
                                </div>
                                <p class="text-xl font-bold text-slate-700 mb-2">Belum ada unit motor</p>
                                <p class="text-slate-500 mb-6">Tambahkan unit motor pertama Anda atau ubah filter pencarian.</p>
                                <a href="{{ route('admin.motors.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800 transition">
                                    <span class="material-symbols-outlined">add</span>
                                    Tambah Motor
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($motors->hasPages())
            <div class="px-5 lg:px-8 py-5 border-t border-slate-100 bg-slate-50">
                {{ $motors->links() }}
            </div>
        @endif
    </div>
</x-admin.layout>
