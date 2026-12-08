<x-frontend-layout title="Galeri Unit | MotoLease">
    <main class="pt-24 relative min-h-screen bg-surface" x-data="{
        lightboxOpen: false,
        lightboxImages: [],
        lightboxIndex: 0,
        openLightbox(images, index = 0) {
            this.lightboxImages = images;
            this.lightboxIndex = index;
            this.lightboxOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closeLightbox() {
            this.lightboxOpen = false;
            document.body.classList.remove('overflow-hidden');
        },
        next() {
            this.lightboxIndex = (this.lightboxIndex + 1) % this.lightboxImages.length;
        },
        prev() {
            this.lightboxIndex = (this.lightboxIndex - 1 + this.lightboxImages.length) % this.lightboxImages.length;
        }
    }">
        <section class="relative pt-16 pb-12 px-6 bg-primary overflow-hidden">
            <div class="max-w-7xl mx-auto relative z-10">
                <span class="inline-block px-4 py-2 rounded-full bg-white/10 text-white text-xs font-bold uppercase tracking-widest mb-5">Galeri Showroom</span>
                <h1 class="text-4xl md:text-6xl font-headline font-black text-white mb-4">Lihat Unit dari Berbagai Sisi</h1>
                <p class="text-blue-100/80 text-lg max-w-2xl">Koleksi foto unit motor yang tersedia di MotoLease. Klik foto untuk melihat galeri lengkap.</p>
            </div>
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
        </section>

        <section class="max-w-7xl mx-auto px-6 py-12">
            <form action="{{ route('galeri') }}" method="GET" class="bg-white rounded-3xl border border-slate-100 shadow-xl p-6 mb-10 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Cari Unit</label>
                    <div class="flex items-center gap-2 bg-slate-50 rounded-xl px-4 py-3 border border-slate-200">
                        <span class="material-symbols-outlined text-slate-400">search</span>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama motor, merek, atau tipe..." class="w-full bg-transparent border-none focus:ring-0 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Merek</label>
                    <select name="merek[]" class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm" onchange="this.form.submit()">
                        <option value="">Semua merek</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand }}" {{ in_array($brand, (array) request('merek', [])) ? 'selected' : '' }}>{{ $brand }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tipe</label>
                    <select name="tipe[]" class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm" onchange="this.form.submit()">
                        <option value="">Semua tipe</option>
                        @foreach($types as $type)
                            <option value="{{ $type }}" {{ in_array($type, (array) request('tipe', [])) ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-4 flex flex-wrap gap-3 justify-end">
                    @if(request()->filled('q') || request()->filled('merek') || request()->filled('tipe'))
                        <a href="{{ route('galeri') }}" class="px-5 py-3 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold hover:bg-slate-200 transition">Atur Ulang</a>
                    @endif
                    <button type="submit" class="px-6 py-3 rounded-xl bg-primary text-white text-sm font-bold hover:bg-primary-container transition">Terapkan Filter</button>
                </div>
            </form>

            @if($motors->isEmpty())
                <div class="bg-white rounded-3xl border border-slate-100 shadow-xl p-16 text-center">
                    <div class="w-24 h-24 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-5xl text-slate-400">photo_library</span>
                    </div>
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-3">Galeri belum tersedia</h2>
                    <p class="text-slate-500 mb-8">Tidak ada unit yang cocok dengan filter Anda. Coba atur ulang filter atau lihat seluruh katalog.</p>
                    <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-bold hover:bg-primary-container transition">
                        Lihat Katalog
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @foreach($motors as $motor)
                        @php
                            $images = $motor->galleries->pluck('foto_path')->filter()->values()->all();
                            if (empty($images) && $motor->image) {
                                $images = [$motor->image];
                            }
                            if (empty($images)) {
                                $images = ['https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=2070&auto=format&fit=crop'];
                            }
                            $images = array_map(fn ($image) => \Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : asset('storage/' . $image), $images);
                        @endphp

                        <article class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-lg hover:shadow-2xl transition-all duration-300 group">
                            <button type="button" @click="openLightbox(@js($images), 0)" class="relative block w-full aspect-[4/3] overflow-hidden text-left">
                                <img src="{{ $images[0] }}" alt="{{ $motor->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute top-4 left-4 bg-primary/90 text-white text-xs font-bold px-3 py-1.5 rounded-full">{{ count($images) }} Foto</span>
                                <span class="absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/30 transition-colors flex items-center justify-center">
                                    <span class="opacity-0 group-hover:opacity-100 transition-opacity bg-white/90 text-primary font-bold px-5 py-3 rounded-xl shadow-xl">Buka Galeri</span>
                                </span>
                            </button>
                            <div class="p-6">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-bold text-blue-600 uppercase tracking-widest">{{ $motor->brand }} • {{ $motor->type }}</p>
                                        <h2 class="text-xl font-extrabold text-slate-900 mt-1">{{ $motor->name }}</h2>
                                    </div>
                                    <span class="text-xs font-bold bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full">{{ $motor->year }}</span>
                                </div>
                                <p class="text-slate-500 text-sm mt-2">{{ number_format($motor->odometer, 0, ',', '.') }} km • {{ $motor->tax_status }}</p>
                                <div class="flex items-center justify-between mt-5 pt-5 border-t border-slate-100">
                                    <div>
                                        <p class="text-[10px] uppercase font-bold text-slate-400">Harga</p>
                                        <p class="text-lg font-black text-slate-900">Rp {{ number_format($motor->price, 0, ',', '.') }}</p>
                                    </div>
                                    <a href="{{ route('katalog.show', $motor->id) }}" class="inline-flex items-center gap-1 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                                        Detail
                                        <span class="material-symbols-outlined text-base">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $motors->links() }}
                </div>
            @endif
        </section>

        <!-- Lightbox -->
        <div x-show="lightboxOpen" x-cloak x-transition class="fixed inset-0 z-[100] bg-slate-950/95 flex items-center justify-center p-4" @keydown.escape.window="closeLightbox()">
            <button type="button" @click="closeLightbox()" class="absolute top-5 right-5 w-12 h-12 rounded-full bg-white/10 text-white hover:bg-white/20 flex items-center justify-center" aria-label="Tutup galeri">
                <span class="material-symbols-outlined text-3xl">close</span>
            </button>
            <button type="button" x-show="lightboxImages.length > 1" @click="prev()" class="absolute left-4 md:left-8 w-12 h-12 rounded-full bg-white/10 text-white hover:bg-white/20 flex items-center justify-center" aria-label="Foto sebelumnya">
                <span class="material-symbols-outlined text-3xl">chevron_left</span>
            </button>
            <img :src="lightboxImages[lightboxIndex]" alt="Galeri motor" class="max-h-[85vh] max-w-[90vw] object-contain rounded-2xl shadow-2xl">
            <button type="button" x-show="lightboxImages.length > 1" @click="next()" class="absolute right-4 md:right-8 w-12 h-12 rounded-full bg-white/10 text-white hover:bg-white/20 flex items-center justify-center" aria-label="Foto berikutnya">
                <span class="material-symbols-outlined text-3xl">chevron_right</span>
            </button>
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 text-white/80 text-sm font-bold bg-white/10 px-4 py-2 rounded-full">
                <span x-text="lightboxIndex + 1"></span> / <span x-text="lightboxImages.length"></span>
            </div>
        </div>
    </main>
</x-frontend-layout>
