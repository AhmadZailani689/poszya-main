<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('users.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Edit Karyawan: {{ $user->name }}
                        </h2>
                        <span class="cute-pill bg-pastel-lavender-100 text-pastel-lavender-800 text-[10px]">
                            Update Akun <i class="fa-solid fa-user-pen ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Perbarui peran akses (RBAC), penempatan outlet cabang, atau reset PIN otorisasi.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('users.update', $user->id) }}" method="POST" class="cute-card p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-full bg-pastel-lavender-100 text-pastel-lavender-700 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Identitas & Akses Login Karyawan</h3>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Karyawan *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="cute-input">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Login Akun *</label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="cute-input pl-9">
                        <i class="fa-solid fa-envelope text-slate-400 absolute left-3.5 top-3.5 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp / HP</label>
                    <div class="relative">
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="cute-input pl-9">
                        <i class="fa-brands fa-whatsapp text-pastel-mint-600 absolute left-3.5 top-3.5 text-sm"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru (Kosongkan bila tetap)</label>
                    <input type="password" name="password" class="cute-input">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Ulangi Password Baru</label>
                    <input type="password" name="password_confirmation" class="cute-input">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Peran / Role *</label>
                    <select name="role" required class="cute-input">
                        @foreach ($roles as $r)
                            <option value="{{ $r->name }}" {{ $user->hasRole($r->name) ? 'selected' : '' }}>{{ strtoupper($r->name) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Penempatan Cabang</label>
                    <select name="outlet_id" class="cute-input">
                        <option value="">Semua Cabang (Global)</option>
                        @foreach ($outlets as $o)
                            <option value="{{ $o->id }}" {{ $user->outlet_id == $o->id ? 'selected' : '' }}>{{ $o->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Reset PIN Otorisasi</label>
                    <input type="password" maxlength="6" name="pin_code" placeholder="Kosongkan jika tetap" class="cute-input font-mono font-bold text-center tracking-widest">
                </div>
            </div>

            <div class="pt-1">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pastel-mint-500"></div>
                    <span class="ml-2.5 text-xs font-extrabold text-slate-800">Akun Karyawan Aktif Bekerja</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan Perubahan Sat-Set!</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
