<x-frontend-layout title="Kebijakan Privasi | MotoLease">
    <main class="pt-24 min-h-screen bg-surface">
        <section class="max-w-4xl mx-auto px-6 py-16">
            <div class="text-center mb-12">
                <span class="inline-block px-4 py-2 rounded-full bg-primary/5 text-primary text-xs font-bold uppercase tracking-widest mb-5">Informasi Legal</span>
                <h1 class="text-4xl md:text-5xl font-headline font-black text-primary mb-4">Kebijakan Privasi</h1>
                <p class="text-slate-500">Terakhir diperbarui: {{ date('d F Y') }}</p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-100 shadow-xl p-8 md:p-12 space-y-8 text-slate-600 leading-relaxed">
                <section>
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-3">1. Informasi yang Kami Kumpulkan</h2>
                    <p>Kami mengumpulkan informasi yang Anda berikan saat mendaftar, mengajukan pembiayaan, atau menghubungi tim kami. Informasi tersebut meliputi nama, email, nomor WhatsApp, NIK, dokumen pendukung, serta data kendaraan yang Anda pilih.</p>
                </section>
                <section>
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-3">2. Penggunaan Informasi</h2>
                    <p>Informasi digunakan untuk memproses pengajuan kredit, memverifikasi identitas, berkomunikasi terkait status pengajuan, dan meningkatkan kualitas layanan MotoLease.</p>
                </section>
                <section>
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-3">3. Penyimpanan dan Keamanan Data</h2>
                    <p>Data disimpan pada sistem yang dilindungi dengan kontrol akses. Dokumen hanya dapat diakses oleh pengguna yang berhak dan tim admin yang memproses pengajuan.</p>
                </section>
                <section>
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-3">4. Berbagi Data dengan Pihak Ketiga</h2>
                    <p>Data dapat dibagikan kepada mitra leasing yang Anda pilih untuk keperluan analisis kredit. Kami tidak menjual data pribadi pengguna kepada pihak lain.</p>
                </section>
                <section>
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-3">5. Hak Pengguna</h2>
                    <p>Anda dapat memperbarui profil, mengunggah ulang dokumen, atau menghapus akun melalui halaman pengaturan. Untuk pertanyaan lain, silakan hubungi tim kami melalui halaman bantuan.</p>
                </section>
                <div class="pt-6 border-t border-slate-100">
                    <a href="{{ route('bantuan') }}#kontak" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-bold hover:bg-primary-container transition">
                        Hubungi Kami
                        <span class="material-symbols-outlined text-lg">mail</span>
                    </a>
                </div>
            </div>
        </section>
    </main>
</x-frontend-layout>
