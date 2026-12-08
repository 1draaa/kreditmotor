<footer class="bg-slate-100 dark:bg-slate-950 w-full py-12 tonal-transition from background to surface-container-high">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="space-y-4 lg:col-span-2">
            <span class="font-headline font-bold text-blue-900 dark:text-blue-400 text-2xl">MotoLease</span>
            <p class="font-body text-xs text-slate-500 leading-relaxed normal-case max-w-md">
                Merancang cara yang lebih baik untuk memiliki jalanan. Presisi mekanis dalam setiap pinjaman.
            </p>
        </div>
        <div class="space-y-4">
            <h4 class="font-headline font-bold text-primary text-sm uppercase tracking-widest">Sumber Daya</h4>
            <nav class="flex flex-col gap-2">
                <a class="font-typography text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400 hover:text-blue-900 dark:hover:text-white transition-colors" href="{{ route('artikel') }}">Blog & Artikel</a>
                <a class="font-typography text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400 hover:text-blue-900 dark:hover:text-white transition-colors" href="{{ route('kebijakan-privasi') }}">Kebijakan Privasi</a>
            </nav>
        </div>
        <div class="space-y-4">
            <h4 class="font-headline font-bold text-primary text-sm uppercase tracking-widest">Jaringan</h4>
            <nav class="flex flex-col gap-2">
                <a class="font-typography text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400 hover:text-blue-900 dark:hover:text-white transition-colors" href="{{ route('katalog') }}">Dealer Resmi</a>
                <a class="font-typography text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400 hover:text-blue-900 dark:hover:text-white transition-colors" href="{{ route('galeri') }}">Galeri Unit</a>
                <a class="font-typography text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400 hover:text-blue-900 dark:hover:text-white transition-colors" href="{{ route('bantuan', ['subject' => 'Kerja Sama API']) }}#kontak">API Mitra</a>
            </nav>
        </div>
        <div class="space-y-4">
            <h4 class="font-headline font-bold text-primary text-sm uppercase tracking-widest">Dukungan</h4>
            <nav class="flex flex-col gap-2">
                <a class="font-typography text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400 hover:text-blue-900 dark:hover:text-white transition-colors" href="{{ route('bantuan') }}#kontak">Hubungi Kami</a>
                <a class="font-typography text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400 hover:text-blue-900 dark:hover:text-white transition-colors" href="{{ route('bantuan') }}">Pusat Bantuan</a>
            </nav>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-6 lg:px-8 mt-12 pt-8 border-t border-slate-200 dark:border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="font-typography text-xs uppercase tracking-widest text-slate-500 text-center md:text-left">© {{ date('Y') }} MotoLease Fintech. Presisi Mekanis dalam Pembiayaan.</p>
        <div class="flex gap-4">
            <span class="material-symbols-outlined text-slate-400">language</span>
            <span class="material-symbols-outlined text-slate-400">share</span>
        </div>
    </div>
</footer>
