<x-frontend-layout title="Blog & Artikel | MotoLease">
    <main class="pt-24 min-h-screen bg-surface">
        <section class="max-w-5xl mx-auto px-6 py-16">
            <div class="text-center mb-14">
                <span class="inline-block px-4 py-2 rounded-full bg-primary/5 text-primary text-xs font-bold uppercase tracking-widest mb-5">Wawasan Otomotif</span>
                <h1 class="text-4xl md:text-5xl font-headline font-black text-primary mb-4">Blog & Artikel MotoLease</h1>
                <p class="text-slate-500 text-lg max-w-2xl mx-auto">Panduan memilih motor bekas, tips kredit, dan informasi perawatan kendaraan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <article class="bg-white rounded-3xl border border-slate-100 shadow-lg overflow-hidden">
                    <div class="h-52 bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-7xl">two_wheeler</span>
                    </div>
                    <div class="p-7">
                        <p class="text-xs font-bold text-blue-600 uppercase tracking-widest mb-2">Tips Pembelian</p>
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-3">7 Hal yang Wajib Dicek Sebelum Membeli Motor Bekas</h2>
                        <p class="text-slate-500 leading-relaxed mb-5">Dari kondisi mesin, kelengkapan surat, hingga riwayat servis. Pastikan Anda tidak melewatkan poin penting berikut.</p>
                        <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 font-bold text-primary hover:text-blue-700">Lihat Unit Tersedia <span class="material-symbols-outlined text-lg">arrow_forward</span></a>
                    </div>
                </article>

                <article class="bg-white rounded-3xl border border-slate-100 shadow-lg overflow-hidden">
                    <div class="h-52 bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-7xl">payments</span>
                    </div>
                    <div class="p-7">
                        <p class="text-xs font-bold text-emerald-600 uppercase tracking-widest mb-2">Simulasi Kredit</p>
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-3">Cara Menghitung Cicilan Motor dengan Bunga Flat</h2>
                        <p class="text-slate-500 leading-relaxed mb-5">Pahami komponen harga motor, uang muka, tenor, dan bunga agar cicilan bulanan sesuai kemampuan Anda.</p>
                        <a href="{{ route('simulasi') }}" class="inline-flex items-center gap-2 font-bold text-primary hover:text-blue-700">Buka Simulator <span class="material-symbols-outlined text-lg">arrow_forward</span></a>
                    </div>
                </article>

                <article class="bg-white rounded-3xl border border-slate-100 shadow-lg overflow-hidden md:col-span-2">
                    <div class="p-7 md:p-9 grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                        <div class="md:col-span-2">
                            <p class="text-xs font-bold text-amber-600 uppercase tracking-widest mb-2">Perawatan</p>
                            <h2 class="text-2xl font-extrabold text-slate-900 mb-3">Jadwal Servis Rutin agar Motor Tetap Prima</h2>
                            <p class="text-slate-500 leading-relaxed">Ganti oli, cek rem, dan periksa tekanan angin secara berkala. Simak panduan sederhana untuk menjaga performa motor harian Anda.</p>
                        </div>
                        <a href="{{ route('bantuan') }}" class="inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-primary text-white font-bold hover:bg-primary-container transition">
                            Tanya Tim Kami
                            <span class="material-symbols-outlined text-lg">support_agent</span>
                        </a>
                    </div>
                </article>
            </div>
        </section>
    </main>
</x-frontend-layout>
