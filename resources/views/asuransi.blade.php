<x-frontend-layout title="Asuransi | MotoLease">
    <main class="relative min-h-screen bg-surface overflow-hidden">
        <!-- Hero Section -->
        <section class="relative pt-32 pb-16 md:pt-40 md:pb-24 px-6 bg-gradient-to-b from-blue-50/50 to-transparent">
            <div class="max-w-7xl mx-auto text-center relative z-10">
                <span class="inline-block px-4 py-2 rounded-full bg-blue-600/5 text-blue-600 text-xs font-bold uppercase tracking-widest mb-6">
                    Proteksi Kendaraan Terpercaya
                </span>
                <h1 class="text-4xl md:text-6xl font-headline font-black text-primary mb-6 leading-tight">
                    Berkendara Tenang dengan <br/>
                    <span class="text-blue-600">Perlindungan Maksimal</span>
                </h1>
                <p class="text-slate-500 text-lg max-w-2xl mx-auto font-medium">
                    MotoLease bekerja sama dengan asuransi terkemuka untuk memastikan investasi dan keamanan Anda selalu terjaga di setiap perjalanan.
                </p>
            </div>
        </section>

        <!-- Section Perbandingan -->
        <section class="pb-24 px-6">
            <div class="max-w-5xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- TLO Card -->
                    <div class="bg-white rounded-[2.5rem] p-8 md:p-10 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden group">
                        <div class="relative z-10">
                            <h3 class="text-xl font-bold text-slate-400 uppercase tracking-widest mb-2">Basic Protection</h3>
                            <h2 class="text-3xl font-black text-primary mb-6">Total Loss Only (TLO)</h2>
                            <p class="text-slate-500 mb-8 leading-relaxed">
                                Perlindungan finansial terhadap kehilangan total akibat pencurian atau kerusakan berat yang biaya perbaikannya mencapai ≥ 75% dari harga motor.
                            </p>
                            <ul class="space-y-4 mb-10">
                                <li class="flex items-center gap-3 text-slate-600 font-medium">
                                    <span class="material-symbols-outlined text-green-500">check_circle</span>
                                    Ganti Rugi Pencurian (Curat/Curas)
                                </li>
                                <li class="flex items-center gap-3 text-slate-600 font-medium">
                                    <span class="material-symbols-outlined text-green-500">check_circle</span>
                                    Kerusakan Total (≥ 75%)
                                </li>
                                <li class="flex items-center gap-3 text-slate-300 line-through">
                                    <span class="material-symbols-outlined">cancel</span>
                                    Kerusakan Ringan / Lecet
                                </li>
                            </ul>
                            <div class="inline-block px-6 py-3 rounded-xl bg-slate-100 text-slate-500 font-bold text-sm">
                                Standard untuk Semua Kredit
                            </div>
                        </div>
                    </div>

                    <!-- All Risk Card -->
                    <div class="bg-primary rounded-[2.5rem] p-8 md:p-10 shadow-2xl shadow-primary/20 relative overflow-hidden group border border-primary">
                        <div class="absolute top-0 right-0 p-6">
                            <span class="bg-secondary text-primary text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Recommended</span>
                        </div>
                        <div class="relative z-10">
                            <h3 class="text-white/40 text-xl font-bold uppercase tracking-widest mb-2">Comprehensive</h3>
                            <h2 class="text-3xl font-black text-white mb-6">All Risk (Gabungan)</h2>
                            <p class="text-white/60 mb-8 leading-relaxed">
                                Perlindungan menyeluruh untuk segala jenis kerusakan, mulai dari lecet ringan, kecelakaan kecil, hingga kehilangan total akibat pencurian.
                            </p>
                            <ul class="space-y-4 mb-10">
                                <li class="flex items-center gap-3 text-white/80 font-medium">
                                    <span class="material-symbols-outlined text-secondary">verified</span>
                                    Semua Manfaat TLO
                                </li>
                                <li class="flex items-center gap-3 text-white/80 font-medium">
                                    <span class="material-symbols-outlined text-secondary">verified</span>
                                    Kerusakan Kecil (Lecet/Penyok)
                                </li>
                                <li class="flex items-center gap-3 text-white/80 font-medium">
                                    <span class="material-symbols-outlined text-secondary">verified</span>
                                    Tanggung Jawab Hukum Pihak ke-3
                                </li>
                            </ul>
                            <a href="{{ route('bantuan', ['subject' => 'Upgrade ke All Risk']) }}#kontak" class="block w-full text-center py-4 bg-secondary text-primary rounded-xl font-black hover:scale-[1.02] transition-transform shadow-lg shadow-secondary/10">
                                UPGRADE KE ALL RISK
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feature Grid -->
        <section class="py-24 bg-white border-y border-slate-50">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-headline font-black text-primary mb-4">Manfaat Utama Proteksi Kami</h2>
                    <div class="w-20 h-1.5 bg-blue-600 mx-auto rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="text-center group">
                        <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                            <span class="material-symbols-outlined text-4xl">lock_person</span>
                        </div>
                        <h3 class="text-xl font-bold text-primary mb-3">Proteksi Pencurian</h3>
                        <p class="text-slate-500 leading-relaxed">Keamanan finansial penuh jika motor hilang akibat tindak kriminal pencurian atau perampasan.</p>
                    </div>

                    <div class="text-center group">
                        <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                            <span class="material-symbols-outlined text-4xl">car_crash</span>
                        </div>
                        <h3 class="text-xl font-bold text-primary mb-3">Kerusakan Kecelakaan</h3>
                        <p class="text-slate-500 leading-relaxed">Menanggung biaya perbaikan akibat kecelakaan, tabrakan, atau benturan selama berkendara.</p>
                    </div>

                    <div class="text-center group">
                        <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                            <span class="material-symbols-outlined text-4xl">support_agent</span>
                        </div>
                        <h3 class="text-xl font-bold text-primary mb-3">Bantuan Darurat 24 Jam</h3>
                        <p class="text-slate-500 leading-relaxed">Layanan darurat di jalan raya (towing/derek) yang tersedia kapan saja saat Anda membutuhkan.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cara Klaim -->
        <section class="py-24 bg-surface">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-headline font-black text-primary mb-4">Proses Klaim yang Mudah</h2>
                    <p class="text-slate-500 font-medium">4 Langkah sederhana untuk mendapatkan hak proteksi Anda</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 relative">
                        <span class="absolute -top-4 -left-4 w-10 h-10 bg-primary text-white flex items-center justify-center rounded-xl font-black shadow-lg">1</span>
                        <h4 class="font-bold text-primary mb-3 mt-2">Lapor Kejadian</h4>
                        <p class="text-sm text-slate-500">Segera hubungi customer service kami atau pihak asuransi maksimal 3x24 jam.</p>
                    </div>
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 relative">
                        <span class="absolute -top-4 -left-4 w-10 h-10 bg-primary text-white flex items-center justify-center rounded-xl font-black shadow-lg">2</span>
                        <h4 class="font-bold text-primary mb-3 mt-2">Lengkapi Berkas</h4>
                        <p class="text-sm text-slate-500">Siapkan dokumen (KTP, STNK, SIM, dan Surat Keterangan Polisi jika diperlukan).</p>
                    </div>
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 relative">
                        <span class="absolute -top-4 -left-4 w-10 h-10 bg-primary text-white flex items-center justify-center rounded-xl font-black shadow-lg">3</span>
                        <h4 class="font-bold text-primary mb-3 mt-2">Verifikasi & Survey</h4>
                        <p class="text-sm text-slate-500">Tim asuransi akan melakukan pengecekan unit dan verifikasi dokumen pengajuan Anda.</p>
                    </div>
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 relative">
                        <span class="absolute -top-4 -left-4 w-10 h-10 bg-primary text-white flex items-center justify-center rounded-xl font-black shadow-lg">4</span>
                        <h4 class="font-bold text-primary mb-3 mt-2">Persetujuan & Cair</h4>
                        <p class="text-sm text-slate-500">Setelah disetujui, unit akan diperbaiki di bengkel rekanan atau ganti rugi dicairkan.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Sederhana -->
        <section class="py-24 bg-white">
            <div class="max-w-3xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-headline font-black text-primary mb-4">Pertanyaan Umum</h2>
                </div>

                <div class="space-y-6">
                    <div class="p-6 rounded-2xl bg-surface border border-slate-100">
                        <h4 class="font-bold text-primary mb-2 flex items-center gap-3">
                            <span class="material-symbols-outlined text-blue-600">help</span>
                            Apakah asuransi sudah termasuk dalam cicilan?
                        </h4>
                        <p class="text-slate-500 text-sm pl-9">Ya, biaya asuransi (TLO) sudah otomatis dimasukkan ke dalam komponen cicilan bulanan Anda selama masa tenor.</p>
                    </div>
                    <div class="p-6 rounded-2xl bg-surface border border-slate-100">
                        <h4 class="font-bold text-primary mb-2 flex items-center gap-3">
                            <span class="material-symbols-outlined text-blue-600">help</span>
                            Berapa lama proses klaim cair?
                        </h4>
                        <p class="text-slate-500 text-sm pl-9">Proses verifikasi hingga persetujuan biasanya memakan waktu 7-14 hari kerja setelah dokumen dinyatakan lengkap.</p>
                    </div>
                    <div class="p-6 rounded-2xl bg-surface border border-slate-100">
                        <h4 class="font-bold text-primary mb-2 flex items-center gap-3">
                            <span class="material-symbols-outlined text-blue-600">help</span>
                            Bisakah saya upgrade ke All Risk di tengah jalan?
                        </h4>
                        <p class="text-slate-500 text-sm pl-9">Bisa, Anda dapat menghubungi pihak leasing atau asuransi terkait untuk melakukan penyesuaian polis dan premi.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Banner Info -->
        <section class="pb-24 px-6">
            <div class="max-w-4xl mx-auto">
                <div class="bg-blue-600 rounded-3xl p-6 md:p-8 text-center shadow-xl shadow-blue-600/20">
                    <p class="text-white font-bold text-lg italic leading-relaxed">
                        <span class="material-symbols-outlined align-middle mr-2">info</span>
                        "Setiap pembelian kredit di MotoLease otomatis mendapatkan asuransi TLO selama masa tenor."
                    </p>
                </div>
            </div>
        </section>
    </main>
</x-frontend-layout>
