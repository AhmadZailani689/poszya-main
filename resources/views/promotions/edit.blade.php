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
                            Edit Promosi: {{ $promotion->name }}
                        </h2>
                        <span class="cute-pill bg-pastel-coral-100 text-pastel-coral-800 text-[10px]">
                            Update Promo <i class="fa-solid fa-pen-nib ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Ubah persentase diskon, batas potongan, atau kode kupon belanja.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('promotions.update', $promotion->id) }}" method="POST" class="cute-card p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-full bg-pastel-coral-100 text-pastel-coral-700 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-tag"></i>
                </div>
                <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Detail Promosi Kasir</h3>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Promosi *</label>
                <input type="text" name="name" value="{{ old('name', $promotion->name) }}" required class="cute-input">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Voucher (Klaim Kasir)</label>
                    <div class="relative">
                        <input type="text" name="code" value="{{ old('code', $promotion->code) }}" class="cute-input font-mono font-bold uppercase pl-9">
                        <i class="fa-solid fa-ticket text-slate-400 absolute left-3.5 top-3.5 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Promosi *</label>
                    <select name="type" required class="cute-input">
                        <option value="discount_percent" {{ $promotion->type === 'discount_percent' ? 'selected' : '' }}>Diskon Persentase (%)</option>
                        <option value="discount_fixed" {{ $promotion->type === 'discount_fixed' ? 'selected' : '' }}>Potongan Nominal Tetap (Rp)</option>
                        <option value="buy_x_get_y" {{ $promotion->type === 'buy_x_get_y' ? 'selected' : '' }}>Beli X Gratis Y (Buy X Get Y)</option>
                        <option value="happy_hour" {{ $promotion->type === 'happy_hour' ? 'selected' : '' }}>Diskon Happy Hour</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nilai Diskon *</label>
                    <input type="number" name="discount_value" value="{{ old('discount_value', $promotion->discount_value) }}" required class="cute-input font-black text-pastel-coral-900 bg-pastel-coral-50/40">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Maks. Diskon (Rp)</label>
                    <input type="number" name="max_discount" value="{{ old('max_discount', $promotion->max_discount) }}" class="cute-input">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Min. Belanja (Rp) *</label>
                    <input type="number" name="min_purchase" value="{{ old('min_purchase', $promotion->min_purchase) }}" required class="cute-input">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Cabang Khusus</label>
                    <select name="outlet_id" class="cute-input">
                        <option value="">Semua Cabang Toko</option>
                        @foreach ($outlets as $o)
                            <option value="{{ $o->id }}" {{ $promotion->outlet_id == $o->id ? 'selected' : '' }}>{{ $o->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Keaktifan</label>
                    <label class="flex items-center cursor-pointer mt-2.5">
                        <input type="checkbox" name="is_active" value="1" {{ $promotion->is_active ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pastel-mint-500"></div>
                        <span class="ml-2.5 text-xs font-extrabold text-slate-800">Promo Aktif</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('promotions.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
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
