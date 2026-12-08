@props([])

@php
    $creators = config('creator.names', []);
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-3xl border border-slate-200 shadow-xl p-8']) }}>
    <div class="flex items-center gap-4 mb-6">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-700 flex items-center justify-center shadow-lg">
            <span class="material-symbols-outlined text-white text-2xl">groups</span>
        </div>
        <div>
            <h3 class="text-2xl font-extrabold text-slate-900">Profil Pembuat</h3>
            <p class="text-sm text-slate-500 font-medium">Aplikasi MotoLease</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach ($creators as $creator)
            @php
                $initials = collect(explode(' ', $creator))
                    ->filter()
                    ->take(2)
                    ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
                    ->implode('');
            @endphp

            <div class="flex items-center gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center text-sm font-black shadow-lg">
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-slate-900 truncate">{{ $creator }}</p>
                    <p class="text-xs text-slate-500 font-medium">Pengembang Aplikasi</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
