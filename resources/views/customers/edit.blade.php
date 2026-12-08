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
                            Edit Member: {{ $customer->name }}
                        </h2>
                        <span class="cute-pill bg-pastel-peach-100 text-pastel-peach-800 text-[10px]">
                            Update Profil <i class="fa-solid fa-user-pen ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Atur tingkatan tier, poin loyalitas terkumpul, atau plafon piutang kasbon.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="cute-card p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-full bg-pastel-peach-100 text-pastel-peach-700 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-user"></i>
                </div>
                <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Biodata Member Customer</h3>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" required class="cute-input">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp / HP</label>
                    <div class="relative">
                        <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="cute-input pl-9">
                        <i class="fa-brands fa-whatsapp text-pastel-mint-600 absolute left-3.5 top-3.5 text-sm"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="cute-input pl-9">
                        <i class="fa-solid fa-envelope text-slate-400 absolute left-3.5 top-3.5 text-xs"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tiering Member *</label>
                    <select name="tier" required class="cute-input">
                        @foreach (['Bronze', 'Silver', 'Gold', 'Platinum'] as $tier)
                            <option value="{{ $tier }}" {{ old('tier', $customer->tier) === $tier ? 'selected' : '' }}>{{ $tier }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Poin Loyalitas</label>
                    <input type="number" name="loyalty_points" value="{{ old('loyalty_points', $customer->loyalty_points) }}" required class="cute-input font-bold text-pastel-peach-900 bg-pastel-peach-50/50">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Batas Limit Kredit *</label>
                    <input type="number" name="credit_limit" value="{{ old('credit_limit', $customer->credit_limit) }}" required class="cute-input font-bold text-slate-800">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Domisili</label>
                <textarea name="address" rows="2" class="cute-input">{{ old('address', $customer->address) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('customers.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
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
