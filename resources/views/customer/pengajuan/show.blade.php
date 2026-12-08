<x-layouts::customer :title="__('Detail Pengajuan')">
    <header class="bg-white/80 backdrop-blur-xl border-b border-slate-200 px-4 lg:px-10 py-6 lg:py-8 sticky top-16 lg:top-0 z-40">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('customer.pengajuan') }}" class="p-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition" aria-label="Kembali">
                    <span class="material-symbols-outlined">arrow_back</span>
                </a>
                <div>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-slate-900">Detail Pengajuan</h2>
                    <p class="text-sm text-slate-500 mt-1">No. {{ $application->application_number }}</p>
                </div>
            </div>
            <a href="{{ route('customer.dokumen') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-slate-900 text-white font-bold hover:bg-slate-800 transition">
                <span class="material-symbols-outlined text-lg">folder</span>
                Kelola Dokumen
            </a>
        </div>
    </header>

    <div class="p-4 lg:p-10">
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if($application->status === 'perlu_unggah_ulang')
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-2xl">
                <p class="font-extrabold mb-1">Dokumen perlu diperbaiki</p>
                <p class="text-sm">{{ $application->catatan_admin ?: 'Silakan unggah ulang dokumen Anda melalui halaman dokumen.' }}</p>
                <a href="{{ route('customer.dokumen') }}" class="inline-flex items-center gap-1 mt-3 text-sm font-bold underline">Unggah Ulang Dokumen</a>
            </div>
        @endif

        @if($application->status === 'rejected')
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-2xl">
                <p class="font-extrabold mb-1">Pengajuan ditolak</p>
                <p class="text-sm">{{ $application->catatan_admin ?: 'Silakan hubungi tim kami untuk informasi lebih lanjut.' }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 space-y-6">
                <!-- Motor & Kredit -->
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-5 lg:p-8">
                    @php
                        $image = $application->motor?->galleries->first()?->foto_path ?? $application->motor?->image;
                        $image = $image
                            ? (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : asset('storage/' . $image))
                            : 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=1200&auto=format&fit=crop';
                    @endphp
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <img src="{{ $image }}" alt="{{ $application->motor?->name }}" class="w-full h-48 md:h-full min-h-44 object-cover rounded-2xl border border-slate-100">
                        <div class="md:col-span-2">
                            <p class="text-xs font-bold uppercase tracking-widest text-blue-600">{{ $application->motor?->brand ?? 'Motor' }}</p>
                            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $application->motor?->name ?? 'Motor tidak ditemukan' }}</h3>
                            <p class="text-sm text-slate-500 mt-1">{{ $application->motor?->year ?? '-' }} • {{ number_format($application->motor?->odometer ?? 0, 0, ',', '.') }} km • {{ $application->motor?->type ?? '-' }}</p>

                            <div class="grid grid-cols-2 gap-4 mt-5">
                                <div class="p-3 rounded-xl bg-slate-50">
                                    <p class="text-[11px] font-bold uppercase text-slate-400">Harga Unit</p>
                                    <p class="font-black text-slate-900">Rp {{ number_format($application->motor?->price ?? 0, 0, ',', '.') }}</p>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50">
                                    <p class="text-[11px] font-bold uppercase text-slate-400">Uang Muka</p>
                                    <p class="font-black text-slate-900">Rp {{ number_format($application->down_payment, 0, ',', '.') }}</p>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50">
                                    <p class="text-[11px] font-bold uppercase text-slate-400">Tenor</p>
                                    <p class="font-black text-slate-900">{{ $application->tenor }} bulan</p>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50">
                                    <p class="text-[11px] font-bold uppercase text-slate-400">Angsuran/Bulan</p>
                                    <p class="font-black text-slate-900">Rp {{ number_format($application->monthly_installment, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500 mt-4">Leasing: <span class="font-bold text-slate-700">{{ $application->leasing?->name ?? '-' }}</span></p>
                        </div>
                    </div>
                </div>

                <!-- Dokumen -->
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-5 lg:p-8">
                    <h3 class="text-xl font-extrabold text-slate-900 mb-5">Dokumen Pendukung</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach([
                            'KTP' => $application->dokumen_ktp,
                            'Kartu Keluarga' => $application->dokumen_kk,
                            'Slip Gaji' => $application->dokumen_slip_gaji,
                        ] as $label => $path)
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <p class="font-bold text-slate-700 mb-3">{{ $label }}</p>
                                @if($path)
                                    <a href="{{ asset('storage/' . $path) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 text-emerald-700 text-sm font-bold hover:bg-emerald-100 transition">
                                        <span class="material-symbols-outlined text-base">visibility</span>
                                        Lihat Dokumen
                                    </a>
                                @else
                                    <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 text-slate-500 text-sm font-bold">
                                        <span class="material-symbols-outlined text-base">upload</span>
                                        Belum diunggah
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <!-- Status Timeline -->
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-5 lg:p-8">
                    <h3 class="text-xl font-extrabold text-slate-900 mb-5">Progres Pengajuan</h3>
                    @php
                        $steps = [
                            0 => 'Berkas Terkirim',
                            1 => 'Verifikasi Admin',
                            2 => 'Survei Lapangan',
                            3 => 'Persetujuan Leasing',
                            4 => 'Selesai',
                        ];
                        $current = match($application->status) {
                            'pending' => 1,
                            'verifikasi_admin' => 1,
                            'perlu_unggah_ulang' => 0,
                            'survey' => 2,
                            'approved' => 3,
                            'completed' => 4,
                            'rejected' => -1,
                            default => 0,
                        };
                    @endphp

                    @if($application->status === 'rejected')
                        <div class="bg-rose-50 text-rose-700 rounded-2xl p-4 text-sm font-semibold">
                            Pengajuan tidak dilanjutkan. Silakan hubungi tim MotoLease.
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($steps as $index => $label)
                                @php
                                    $done = $index < $current || $current === 4;
                                    $active = $index === $current && $current !== 4;
                                @endphp
                                <div class="flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 font-black text-sm
                                        {{ $done ? 'bg-emerald-500 text-white' : ($active ? 'bg-blue-600 text-white ring-4 ring-blue-100' : 'bg-slate-100 text-slate-400') }}">
                                        @if($done)
                                            <span class="material-symbols-outlined text-base">check</span>
                                        @else
                                            {{ $index + 1 }}
                                        @endif
                                    </div>
                                    <div class="pt-1.5">
                                        <p class="text-sm font-bold {{ $done || $active ? 'text-slate-900' : 'text-slate-400' }}">{{ $label }}</p>
                                        @if($active)
                                            <p class="text-xs text-blue-600 font-semibold mt-0.5">Sedang diproses</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Info Pengajuan -->
                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-5 lg:p-8">
                    <h3 class="text-xl font-extrabold text-slate-900 mb-4">Informasi Pengajuan</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <span class="text-slate-500">Tanggal</span>
                            <span class="font-bold text-slate-800">{{ $application->created_at->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="flex justify-between gap-3">
                            <span class="text-slate-500">Status</span>
                            <span class="font-bold text-slate-800">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span>
                        </div>
                        @if($application->notes)
                            <div>
                                <p class="text-slate-500 mb-1">Catatan Internal</p>
                                <p class="font-medium text-slate-700 bg-slate-50 rounded-xl p-3">{{ $application->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::customer>
