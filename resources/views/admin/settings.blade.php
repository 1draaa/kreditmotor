<x-admin.layout :title="'Pengaturan'" :headerTitle="'Pengaturan'">
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-5 lg:p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <span class="material-symbols-outlined">manage_accounts</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900">Profil Admin</h3>
                        <p class="text-sm text-slate-500">Perbarui data akun yang digunakan untuk masuk.</p>
                    </div>
                </div>

                @if($errors->any())
                    <div class="mb-5 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customer.profile.update') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="settings-name" class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                        <input id="settings-name" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="settings-email" class="block text-sm font-bold text-slate-700 mb-2">Email</label>
                        <input id="settings-email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="settings-nik" class="block text-sm font-bold text-slate-700 mb-2">NIK</label>
                        <input id="settings-nik" type="text" name="nik" value="{{ old('nik', auth()->user()->nik) }}" maxlength="16" class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="settings-whatsapp" class="block text-sm font-bold text-slate-700 mb-2">Nomor WhatsApp</label>
                        <input id="settings-whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp', auth()->user()->whatsapp) }}" class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                    </div>
                    <div class="md:col-span-2 pt-2">
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-black hover:from-blue-700 hover:to-indigo-700 transition shadow-lg">
                            <span class="material-symbols-outlined">save</span>
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-5 lg:p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <span class="material-symbols-outlined">lock_reset</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900">Ganti Password</h3>
                        <p class="text-sm text-slate-500">Gunakan password yang kuat dan mudah Anda ingat.</p>
                    </div>
                </div>

                <form action="{{ route('customer.password.update') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="current_password" class="block text-sm font-bold text-slate-700 mb-2">Password Saat Ini</label>
                        <input id="current_password" type="password" name="current_password" required class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="new_password" class="block text-sm font-bold text-slate-700 mb-2">Password Baru</label>
                        <input id="new_password" type="password" name="password" required class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Password</label>
                        <input id="new_password_confirmation" type="password" name="password_confirmation" required class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                    </div>
                    <div class="md:col-span-3">
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-slate-900 text-white font-black hover:bg-slate-800 transition shadow-lg">
                            <span class="material-symbols-outlined">password</span>
                            Perbarui Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-6">
                <h3 class="text-lg font-extrabold text-slate-900 mb-4">Statistik Sistem</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50">
                        <span class="text-sm font-bold text-slate-600">Total User</span>
                        <span class="text-xl font-black text-slate-900">{{ $stats['users'] }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50">
                        <span class="text-sm font-bold text-slate-600">Total Unit</span>
                        <span class="text-xl font-black text-slate-900">{{ $stats['motors'] }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50">
                        <span class="text-sm font-bold text-slate-600">Total Pengajuan</span>
                        <span class="text-xl font-black text-slate-900">{{ $stats['applications'] }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50">
                        <span class="text-sm font-bold text-slate-600">Pesan Belum Dibaca</span>
                        <span class="text-xl font-black text-slate-900">{{ $stats['unread_messages'] }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-6">
                <h3 class="text-lg font-extrabold text-slate-900 mb-3">Tautan Cepat</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.motors.index') }}" class="flex items-center gap-3 p-3 rounded-xl text-slate-700 hover:bg-slate-50 font-bold text-sm"><span class="material-symbols-outlined text-slate-500">inventory_2</span> Manajemen Stok</a>
                    <a href="{{ route('admin.applications.index') }}" class="flex items-center gap-3 p-3 rounded-xl text-slate-700 hover:bg-slate-50 font-bold text-sm"><span class="material-symbols-outlined text-slate-500">description</span> Daftar Pengajuan</a>
                    <a href="{{ route('admin.messages.index') }}" class="flex items-center gap-3 p-3 rounded-xl text-slate-700 hover:bg-slate-50 font-bold text-sm"><span class="material-symbols-outlined text-slate-500">mail</span> Pesan Masuk</a>
                    <a href="{{ route('home') }}" class="flex items-center gap-3 p-3 rounded-xl text-slate-700 hover:bg-slate-50 font-bold text-sm"><span class="material-symbols-outlined text-slate-500">open_in_new</span> Lihat Website</a>
                </div>
            </div>

            <x-creator-profile />
        </div>
    </div>
</x-admin.layout>
