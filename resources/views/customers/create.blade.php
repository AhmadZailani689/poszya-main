<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('customers.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Tambah Pelanggan Baru
                        </h2>
                        <span class="cute-pill bg-pastel-peach-100 text-pastel-peach-800 text-[10px]">
                            Member Sat-Set <i class="fa-solid fa-gift ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Daftarkan profil customer biar dapat poin loyalti dan fasilitas kasbon terukur.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('customers.store') }}" method="POST" class="cute-card p-6 sm:p-8 space-y-6">
            @csrf

            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-full bg-pastel-peach-100 text-pastel-peach-700 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-user"></i>
                </div>
                <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Biodata & Kontak Member</h3>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Customer *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Hendra Wijaya" class="cute-input">
                @error('name') <span class="text-rose-500 text-[11px] font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp / HP</label>
                    <div class="relative">
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="cute-input pl-9">
                        <i class="fa-brands fa-whatsapp text-pastel-mint-600 absolute left-3.5 top-3.5 text-sm"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="customer@domain.com" class="cute-input pl-9">
                        <i class="fa-solid fa-envelope text-slate-400 absolute left-3.5 top-3.5 text-xs"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Level Tiering Member *</label>
                    <select name="tier" required class="cute-input">
                        <option value="Bronze">Bronze (Member Baru)</option>
                        <option value="Silver">Silver (Member Reguler)</option>
                        <option value="Gold">Gold (Member Prioritas)</option>
                        <option value="Platinum">Platinum (Sultan VIP)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Batas Limit Kasbon (Rp) *</label>
                    <input type="number" name="credit_limit" value="{{ old('credit_limit', 500000) }}" required class="cute-input font-bold text-slate-800">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Domisili</label>
                <textarea name="address" rows="2" placeholder="Alamat pengiriman / rumah pelanggan..." class="cute-input"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('customers.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan Data Member</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
