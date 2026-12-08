<x-admin.layout :title="'Edit User'" :headerTitle="'Edit User'">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900 mb-6">
        <span class="material-symbols-outlined">arrow_back</span>
        Kembali ke Manajemen User
    </a>

    @if($errors->any())
        <div class="mb-6 bg-rose-50 border border-rose-200 rounded-2xl p-5">
            <div class="flex items-center gap-2 text-rose-800 font-extrabold mb-2">
                <span class="material-symbols-outlined">error</span>
                Periksa kembali data pengguna
            </div>
            <ul class="text-sm text-rose-700 list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="bg-white rounded-3xl shadow-xl border border-slate-200 p-5 lg:p-10 max-w-4xl">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 lg:gap-6">
            <div>
                <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
            </div>
            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
            </div>
            <div>
                <label for="nik" class="block text-sm font-bold text-slate-700 mb-2">NIK (opsional)</label>
                <input id="nik" type="text" name="nik" value="{{ old('nik', $user->nik) }}" maxlength="16" class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
            </div>
            <div>
                <label for="whatsapp" class="block text-sm font-bold text-slate-700 mb-2">Nomor WhatsApp (opsional)</label>
                <input id="whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp', $user->whatsapp) }}" class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
            </div>
            <div>
                <label for="role" class="block text-sm font-bold text-slate-700 mb-2">Role</label>
                <select id="role" name="role" required class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                    <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm font-bold text-slate-700 mb-2">Ganti Password <span class="text-slate-400 font-medium">(biarkan kosong jika tidak diubah)</span></p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <input id="password" type="password" name="password" placeholder="Password baru" class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Konfirmasi password baru" class="w-full px-4 py-3 border border-slate-200 bg-slate-50 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-slate-100">
            <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-black hover:from-blue-700 hover:to-indigo-700 transition shadow-lg">
                <span class="material-symbols-outlined">save</span>
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 transition">Batal</a>
        </div>
    </form>
</x-admin.layout>
