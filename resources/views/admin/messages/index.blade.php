<x-admin.layout :title="'Pesan Masuk'" :headerTitle="'Pesan Masuk'">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div>
            <h3 class="text-xl lg:text-2xl font-extrabold text-slate-900">Pesan dari Pengunjung</h3>
            <p class="text-slate-500 mt-1 font-medium text-sm lg:text-base">
                {{ $unreadCount > 0 ? $unreadCount . ' pesan belum dibaca' : 'Semua pesan sudah dibaca' }}
            </p>
        </div>
        @if($unreadCount > 0)
            <form action="{{ route('admin.messages.read-all') }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800 transition">
                    <span class="material-symbols-outlined text-lg">done_all</span>
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    <div class="space-y-4">
        @forelse($messages as $message)
            <article class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-lg transition overflow-hidden {{ $message->is_read ? '' : 'border-l-4 border-l-rose-500' }}">
                <div class="p-5 lg:p-7">
                    <div class="flex flex-col lg:flex-row justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <h4 class="text-lg font-extrabold text-slate-900">{{ $message->subject }}</h4>
                                @if(! $message->is_read)
                                    <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 text-[10px] font-black uppercase tracking-wider">Baru</span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-500 font-medium">
                                Dari <span class="font-bold text-slate-700">{{ $message->name }}</span>
                                &lt;{{ $message->email }}&gt;
                                • {{ $message->created_at->format('d M Y H:i') }}
                            </p>
                            <p class="mt-4 text-slate-600 leading-relaxed whitespace-pre-line">{{ $message->message }}</p>
                        </div>
                        <div class="flex lg:flex-col flex-wrap gap-2 shrink-0">
                            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-50 text-blue-700 text-sm font-bold hover:bg-blue-100 transition">
                                <span class="material-symbols-outlined text-base">reply</span>
                                Balas
                            </a>
                            @if(! $message->is_read)
                                <form action="{{ route('admin.messages.read', $message) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-50 text-emerald-700 text-sm font-bold hover:bg-emerald-100 transition">
                                        <span class="material-symbols-outlined text-base">mark_email_read</span>
                                        Tandai Dibaca
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-rose-50 text-rose-700 text-sm font-bold hover:bg-rose-100 transition">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-12 lg:p-16 text-center">
                <div class="w-24 h-24 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-5xl text-slate-400">mark_email_read</span>
                </div>
                <h3 class="text-2xl font-extrabold text-slate-900 mb-2">Belum ada pesan</h3>
                <p class="text-slate-500">Pesan yang dikirim melalui halaman Bantuan akan tampil di sini.</p>
            </div>
        @endforelse
    </div>

    @if($messages->hasPages())
        <div class="mt-6">
            {{ $messages->links() }}
        </div>
    @endif
</x-admin.layout>
