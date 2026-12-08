<x-layouts::customer :title="__('Riwayat Pembayaran')">
    <header class="bg-white/80 backdrop-blur-xl border-b border-slate-200 px-4 lg:px-10 py-6 lg:py-8 sticky top-16 lg:top-0 z-40">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <h2 class="text-2xl lg:text-4xl font-extrabold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Riwayat Pembayaran</h2>
                <p class="text-sm lg:text-base text-slate-500 mt-1 lg:mt-2 font-medium">Pantau pembayaran DP dan angsuran kredit Anda.</p>
            </div>
            <a href="{{ route('customer.pengajuan') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
                <span class="material-symbols-outlined text-lg">description</span>
                Pengajuan Saya
            </a>
        </div>
    </header>

    <div class="p-4 lg:p-10">
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl font-semibold">{{ session('success') }}</div>
        @endif

        @php
            $totalDibayar = $applications->sum('total_dibayar');
            $totalTagihan = $applications->sum('total_tagihan');
        @endphp

        @if($applications->isEmpty())
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-10 lg:p-16 text-center">
                <div class="w-24 h-24 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-5xl text-slate-400">payments</span>
                </div>
                <h3 class="text-2xl font-extrabold text-slate-900 mb-3">Belum Ada Pengajuan</h3>
                <p class="text-slate-500 text-lg max-w-md mx-auto mb-8">Anda belum memiliki pengajuan kredit, sehingga belum ada tagihan pembayaran.</p>
                <a href="{{ route('katalog') }}" class="inline-flex items-center gap-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-10 py-5 rounded-2xl font-extrabold text-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <span class="material-symbols-outlined text-2xl">storefront</span>
                    Lihat Katalog
                </a>
            </div>
        @else
            <!-- Ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-11 h-11 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-2xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-indigo-600 text-2xl">receipt_long</span>
                        </div>
                        <p class="text-xs font-black text-slate-500 uppercase tracking-wide">Total Tagihan</p>
                    </div>
                    <p class="text-xl font-black text-slate-900">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-11 h-11 bg-gradient-to-br from-emerald-100 to-teal-100 rounded-2xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-emerald-600 text-2xl">payments</span>
                        </div>
                        <p class="text-xs font-black text-slate-500 uppercase tracking-wide">Sudah Dibayar</p>
                    </div>
                    <p class="text-xl font-black text-emerald-600">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-11 h-11 bg-gradient-to-br from-amber-100 to-orange-100 rounded-2xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-amber-600 text-2xl">schedule</span>
                        </div>
                        <p class="text-xs font-black text-slate-500 uppercase tracking-wide">Sisa Tagihan</p>
                    </div>
                    <p class="text-xl font-black text-amber-600">Rp {{ number_format(max(0, $totalTagihan - $totalDibayar), 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Progres per Pengajuan -->
            <div class="space-y-4 mb-8">
                @foreach($applications as $app)
                    @php
                        $percent = $app->total_tagihan > 0 ? min(100, round(($app->total_dibayar / $app->total_tagihan) * 100)) : 0;
                    @endphp
                    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                            <div>
                                <p class="font-extrabold text-slate-900">{{ $app->motor?->name ?? 'Motor' }} <span class="text-slate-400 font-bold text-sm">• {{ $app->application_number }}</span></p>
                                <p class="text-sm text-slate-500 font-medium mt-1">Angsuran Rp {{ number_format($app->monthly_installment, 0, ',', '.') }}/bulan × {{ $app->tenor }} bulan</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-slate-500">Dibayar <span class="text-emerald-600">Rp {{ number_format($app->total_dibayar, 0, ',', '.') }}</span> dari <span class="text-slate-900">Rp {{ number_format($app->total_tagihan, 0, ',', '.') }}</span></p>
                                <p class="text-xs font-black text-slate-400 mt-1">{{ $percent }}% Lunas</p>
                            </div>
                        </div>
                        <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full transition-all duration-500" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Daftar Transaksi -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
                <div class="px-6 lg:px-8 py-6 border-b border-slate-100 flex items-center gap-3">
                    <div class="w-11 h-11 bg-gradient-to-br from-slate-100 to-slate-200 rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-slate-700 text-2xl">history</span>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900">Daftar Transaksi</h3>
                </div>

                @if($payments->isEmpty())
                    <div class="p-10 lg:p-16 text-center">
                        <div class="w-20 h-20 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined text-4xl text-slate-400">receipt</span>
                        </div>
                        <h4 class="text-lg font-extrabold text-slate-900 mb-2">Belum Ada Pembayaran</h4>
                        <p class="text-slate-500 font-medium">Belum ada transaksi pembayaran yang tercatat untuk pengajuan Anda.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[720px]">
                            <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                                <tr>
                                    <th class="text-left px-6 lg:px-8 py-4 text-xs font-black text-slate-700 uppercase tracking-wider">Tanggal</th>
                                    <th class="text-left px-6 lg:px-8 py-4 text-xs font-black text-slate-700 uppercase tracking-wider">Pengajuan</th>
                                    <th class="text-left px-6 lg:px-8 py-4 text-xs font-black text-slate-700 uppercase tracking-wider">Jenis</th>
                                    <th class="text-left px-6 lg:px-8 py-4 text-xs font-black text-slate-700 uppercase tracking-wider">Metode</th>
                                    <th class="text-right px-6 lg:px-8 py-4 text-xs font-black text-slate-700 uppercase tracking-wider">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($payments as $payment)
                                    <tr class="hover:bg-slate-50 transition-all duration-300">
                                        <td class="px-6 lg:px-8 py-5">
                                            <span class="font-bold text-slate-900">{{ $payment->paid_at->format('d M Y') }}</span>
                                            @if($payment->reference_number)
                                                <p class="text-xs text-slate-500 font-medium mt-1">Ref: {{ $payment->reference_number }}</p>
                                            @endif
                                        </td>
                                        <td class="px-6 lg:px-8 py-5">
                                            <span class="font-bold text-slate-700 text-sm">{{ $payment->application?->application_number ?? '-' }}</span>
                                            @if($payment->notes)
                                                <p class="text-xs text-slate-500 font-medium mt-1 max-w-[220px] truncate" title="{{ $payment->notes }}">{{ $payment->notes }}</p>
                                            @endif
                                        </td>
                                        <td class="px-6 lg:px-8 py-5">
                                            @php
                                                $typeColors = [
                                                    'dp' => 'bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-800',
                                                    'angsuran' => 'bg-gradient-to-r from-emerald-100 to-teal-100 text-emerald-800',
                                                    'denda' => 'bg-gradient-to-r from-rose-100 to-pink-100 text-rose-800',
                                                    'lainnya' => 'bg-gradient-to-r from-slate-100 to-slate-200 text-slate-800',
                                                ];
                                            @endphp
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-black {{ $typeColors[$payment->payment_type] ?? $typeColors['lainnya'] }}">
                                                {{ $payment->type_label }}
                                            </span>
                                        </td>
                                        <td class="px-6 lg:px-8 py-5">
                                            <span class="text-slate-700 font-semibold text-sm">{{ $payment->method_label ?? '-' }}</span>
                                        </td>
                                        <td class="px-6 lg:px-8 py-5 text-right">
                                            <span class="font-black text-emerald-600">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($payments->hasPages())
                        <div class="px-6 lg:px-8 py-6 border-t border-slate-100">
                            {{ $payments->links() }}
                        </div>
                    @endif
                @endif
            </div>
        @endif
    </div>
</x-layouts::customer>
