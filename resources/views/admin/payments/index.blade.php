<x-admin.layout :title="'Riwayat Pembayaran'" :headerTitle="'Riwayat Pembayaran'">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 p-8">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-emerald-100 to-teal-100 rounded-2xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-emerald-600 text-3xl">payments</span>
                </div>
                <div>
                    <p class="text-xs font-black text-slate-500 uppercase tracking-wide">Total Diterima</p>
                    <p class="text-2xl font-black text-slate-900">Rp {{ number_format($totalPaid, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 p-8">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-2xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-indigo-600 text-3xl">receipt_long</span>
                </div>
                <div>
                    <p class="text-xs font-black text-slate-500 uppercase tracking-wide">Jumlah Transaksi</p>
                    <p class="text-2xl font-black text-slate-900">{{ $payments->total() }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 p-8 flex items-end">
            <a href="{{ route('admin.applications.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-slate-900 to-slate-800 text-white font-bold hover:from-slate-800 hover:to-slate-700 transition shadow-lg">
                <span class="material-symbols-outlined text-lg">description</span>
                Catat dari Detail Pengajuan
            </a>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" action="{{ route('admin.payments.index') }}" class="bg-white rounded-3xl shadow-2xl border border-slate-200 p-6 mb-8 flex flex-col sm:flex-row gap-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari no. pengajuan / nasabah / referensi..." class="flex-1 bg-white border border-slate-300 rounded-2xl py-4 px-5 text-sm font-bold focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
        <select name="type" class="bg-white border border-slate-300 rounded-2xl py-4 px-5 text-sm font-bold focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
            <option value="">Semua Jenis</option>
            <option value="dp" {{ request('type') === 'dp' ? 'selected' : '' }}>Uang Muka (DP)</option>
            <option value="angsuran" {{ request('type') === 'angsuran' ? 'selected' : '' }}>Angsuran</option>
            <option value="denda" {{ request('type') === 'denda' ? 'selected' : '' }}>Denda</option>
            <option value="lainnya" {{ request('type') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>
        <button type="submit" class="px-6 py-4 rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
            Filter
        </button>
        @if(request()->hasAny(['q', 'type']))
            <a href="{{ route('admin.payments.index') }}" class="px-6 py-4 rounded-2xl bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 transition text-center">
                Reset
            </a>
        @endif
    </form>

    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px]">
                <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                    <tr>
                        <th class="text-left px-8 py-5 text-sm font-black text-slate-700 uppercase tracking-wider">Tanggal</th>
                        <th class="text-left px-8 py-5 text-sm font-black text-slate-700 uppercase tracking-wider">No. Pengajuan</th>
                        <th class="text-left px-8 py-5 text-sm font-black text-slate-700 uppercase tracking-wider">Nasabah</th>
                        <th class="text-left px-8 py-5 text-sm font-black text-slate-700 uppercase tracking-wider">Jenis</th>
                        <th class="text-left px-8 py-5 text-sm font-black text-slate-700 uppercase tracking-wider">Metode</th>
                        <th class="text-right px-8 py-5 text-sm font-black text-slate-700 uppercase tracking-wider">Nominal</th>
                        <th class="text-right px-8 py-5 text-sm font-black text-slate-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-slate-50 transition-all duration-300">
                            <td class="px-8 py-5">
                                <span class="font-bold text-slate-900">{{ $payment->paid_at->format('d M Y') }}</span>
                                @if($payment->reference_number)
                                    <p class="text-xs text-slate-500 font-medium mt-1">Ref: {{ $payment->reference_number }}</p>
                                @endif
                            </td>
                            <td class="px-8 py-5">
                                @if($payment->application)
                                    <a href="{{ route('admin.applications.show', $payment->application_id) }}" class="font-bold text-indigo-600 hover:text-indigo-800 hover:underline">
                                        {{ $payment->application->application_number }}
                                    </a>
                                @else
                                    <span class="text-slate-400 font-semibold">-</span>
                                @endif
                            </td>
                            <td class="px-8 py-5">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $payment->application?->customer_name ?? $payment->user?->name ?? '-' }}</p>
                                    @if($payment->recorder)
                                        <p class="text-xs text-slate-500 font-medium mt-1">Dicatat: {{ $payment->recorder->name }}</p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                @php
                                    $typeColors = [
                                        'dp' => 'bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-800',
                                        'angsuran' => 'bg-gradient-to-r from-emerald-100 to-teal-100 text-emerald-800',
                                        'denda' => 'bg-gradient-to-r from-rose-100 to-pink-100 text-rose-800',
                                        'lainnya' => 'bg-gradient-to-r from-slate-100 to-slate-200 text-slate-800',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-4 py-2 rounded-2xl text-sm font-black {{ $typeColors[$payment->payment_type] ?? $typeColors['lainnya'] }}">
                                    {{ $payment->type_label }}
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <span class="text-slate-700 font-semibold">{{ $payment->method_label ?? '-' }}</span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <span class="font-black text-slate-900 text-lg">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST" onsubmit="return confirm('Hapus data pembayaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-rose-50 text-rose-600 text-sm font-bold hover:bg-rose-100 transition">
                                        <span class="material-symbols-outlined text-base">delete</span>
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-8 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                                        <span class="material-symbols-outlined text-5xl text-slate-400">payments</span>
                                    </div>
                                    <h3 class="text-xl font-extrabold text-slate-900 mb-2">Belum Ada Pembayaran</h3>
                                    <p class="text-slate-500 font-medium">Pembayaran dapat dicatat dari halaman detail pengajuan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="px-8 py-6 border-t border-slate-100">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</x-admin.layout>
