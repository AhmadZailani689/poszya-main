<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('promotions.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Buat Promosi / Voucher Baru
                        </h2>
                        <span class="cute-pill bg-pastel-coral-100 text-pastel-coral-800 text-[10px]">
                            Diskon Cuan <i class="fa-solid fa-tags ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Bikin promo diskon persen, nominal, atau kode voucher belanja biar customer makin loyal.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('promotions.store') }}" method="POST" class="cute-card p-6 sm:p-8 space-y-6">
            @csrf

            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-full bg-pastel-coral-100 text-pastel-coral-700 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-tag"></i>
                </div>
                <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Konfigurasi Kupon Promo</h3>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Promosi *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Diskon Pelanggan Baru 15%" class="cute-input">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Voucher (Klaim Kasir)</label>
                    <div class="relative">
                        <input type="text" name="code" value="{{ old('code') }}" placeholder="Contoh: PROMOSATSET" class="cute-input font-mono font-bold uppercase pl-9">
                        <i class="fa-solid fa-ticket text-slate-400 absolute left-3.5 top-3.5 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Promosi *</label>
                    <select name="type" required class="cute-input">
                        <option value="discount_percent">Diskon Persentase (%)</option>
                        <option value="discount_fixed">Potongan Tetap (Rp)</option>
                        <option value="buy_x_get_y">Beli X Gratis Y (Buy X Get Y)</option>
                        <option value="happy_hour">Diskon Happy Hour</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nilai Diskon (% / Rp) *</label>
                    <input type="number" name="discount_value" value="{{ old('discount_value', 10) }}" required class="cute-input font-black text-pastel-coral-900 bg-pastel-coral-50/40">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Maks. Diskon (Rp)</label>
                    <input type="number" name="max_discount" value="{{ old('max_discount') }}" placeholder="Kosongkan jika bebas" class="cute-input">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Min. Belanja (Rp) *</label>
                    <input type="number" name="min_purchase" value="{{ old('min_purchase', 0) }}" required class="cute-input">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Berlaku di Cabang</label>
                    <select name="outlet_id" class="cute-input">
                        <option value="">Semua Cabang Toko (Global)</option>
                        @foreach ($outlets as $o)
                            <option value="{{ $o->id }}">{{ $o->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Keaktifan</label>
                    <label class="flex items-center cursor-pointer mt-2.5">
                        <input type="checkbox" name="is_active" value="1" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pastel-mint-500"></div>
                        <span class="ml-2.5 text-xs font-extrabold text-slate-800">Promo Aktif Langsung</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('promotions.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan Promo Sat-Set!</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
