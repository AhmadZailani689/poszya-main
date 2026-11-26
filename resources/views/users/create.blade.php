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
                            Tambah Karyawan Baru
                        </h2>
                        <span class="cute-pill bg-pastel-lavender-100 text-pastel-lavender-800 text-[10px]">
                            Tim Kasir <i class="fa-solid fa-user-plus ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Daftarkan akun staf baru, atur role (Kasir/Supervisor/Admin), cabang, dan PIN otorisasi.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('users.store') }}" method="POST" class="cute-card p-6 sm:p-8 space-y-6">
            @csrf

            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-full bg-pastel-lavender-100 text-pastel-lavender-700 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Identitas & Akses Login Karyawan</h3>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Karyawan *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Dewi Lestari" class="cute-input">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Login Akun *</label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="dewi@poszya.com" class="cute-input pl-9">
                        <i class="fa-solid fa-envelope text-slate-400 absolute left-3.5 top-3.5 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp / HP</label>
                    <div class="relative">
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="cute-input pl-9">
                        <i class="fa-brands fa-whatsapp text-pastel-mint-600 absolute left-3.5 top-3.5 text-sm"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Password Login *</label>
                    <input type="password" name="password" required class="cute-input">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Ulangi Password *</label>
                    <input type="password" name="password_confirmation" required class="cute-input">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Peran / Role *</label>
                    <select name="role" required class="cute-input">
                        @foreach ($roles as $r)
                            <option value="{{ $r->name }}">{{ strtoupper($r->name) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Penempatan Cabang</label>
                    <select name="outlet_id" class="cute-input">
                        <option value="">Semua Cabang (Global)</option>
                        @foreach ($outlets as $o)
                            <option value="{{ $o->id }}">{{ $o->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">6-Digit PIN Otorisasi</label>
                    <input type="password" maxlength="6" name="pin_code" placeholder="123456" class="cute-input font-mono font-bold text-center tracking-widest">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan Akun Karyawan Sat-Set!</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
