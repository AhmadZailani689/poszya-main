<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('inventory.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Penyesuaian Stok & Write-Off Barang
                        </h2>
                        <span class="cute-pill bg-pastel-peach-100 text-pastel-peach-800 text-[10px]">
                            Koreksi Stok <i class="fa-solid fa-sliders ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Catat opname fisik, barang kedaluwarsa, atau barang rusak agar data stok tetap presisi.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8"
        x-data="{
            items: @js($stockItems),
            selectedKey: @js(old('product_id') ? old('product_id').'-'.(old('variant_id') ?: '0') : ''),
            type: @js(old('type', 'write_off_expired')),
            quantity: @js(old('quantity', '')),
            get selectedItem() {
                return this.items.find(i => i.key === this.selectedKey) || null;
            },
            get isDeduction() {
                return this.type !== 'adjustment_add';
            },
            get availableStock() {
                return this.selectedItem ? Number(this.selectedItem.stock) : 0;
            },
            get exceedsStock() {
                return this.isDeduction && this.selectedItem && Number(this.quantity) > this.availableStock;
            }
        }">
        <form action="{{ route('inventory.adjustment.store') }}" method="POST" class="cute-card p-6 sm:p-8 space-y-6">
            @csrf

            <input type="hidden" name="product_id" :value="selectedItem ? selectedItem.product_id : ''">
            <input type="hidden" name="variant_id" :value="selectedItem && selectedItem.variant_id ? selectedItem.variant_id : ''">

            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs font-bold space-y-1">
                    @foreach ($errors->all() as $err)
                        <div><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <div class="p-4 bg-pastel-peach-50 rounded-2xl border border-pastel-peach-200/80 text-xs text-pastel-peach-900 flex items-start gap-3">
                <div class="w-7 h-7 rounded-full bg-pastel-peach-200 text-pastel-peach-800 flex items-center justify-center text-xs shrink-0 mt-0.5">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div class="text-[11px] leading-relaxed">
                    Penarikan stok atau write-off barang kedaluwarsa/rusak otomatis dibatasi maksimal sejumlah stok tersedia dan tercatat ke kartu stok serta log audit.
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-bold text-slate-700">Pilih Produk / Varian yang Dikoreksi *</label>
                    <template x-if="selectedItem">
                        <span class="cute-pill text-[10px] font-black"
                            :class="availableStock > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700'">
                            Stok Tersedia: <span x-text="availableStock"></span>
                        </span>
                    </template>
                </div>
                <select x-model="selectedKey" required class="cute-input w-full">
                    <option value="">-- Pilih Produk / Varian --</option>
                    <template x-for="item in items" :key="item.key">
                        <option :value="item.key" x-text="item.label + ' (Stok: ' + item.stock + ')'"></option>
                    </template>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Penyesuaian *</label>
                <select name="type" x-model="type" required class="cute-input w-full">
                    <option value="adjustment_add">Tambah Stok Manual (Ditemukan saat Stok Opname)</option>
                    <option value="adjustment_sub">Kurangi Stok Manual (Selisih Kurang Stok)</option>
                    <option value="write_off_expired">Write-Off Barang Kedaluwarsa (Expired)</option>
                    <option value="write_off_damaged">Write-Off Barang Rusak / Pecah (Damaged)</option>
                </select>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-bold text-slate-700">Jumlah Kuantitas (Qty) *</label>
                    <template x-if="isDeduction && selectedItem">
                        <span class="text-[11px] font-bold text-slate-400">
                            Maks. penarikan: <strong class="text-slate-700" x-text="availableStock"></strong>
                        </span>
                    </template>
                </div>
                <input
                    type="number"
                    name="quantity"
                    x-model="quantity"
                    min="1"
                    :max="isDeduction && selectedItem ? availableStock : null"
                    required
                    placeholder="Contoh: 5"
                    class="cute-input w-full text-base font-black">
                <p x-show="exceedsStock" x-cloak class="mt-1.5 text-xs font-bold text-rose-600">
                    Jumlah penarikan melebihi stok tersedia (<span x-text="availableStock"></span>).
                </p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan Penyesuaian / Keterangan *</label>
                <textarea name="reason" rows="3" required placeholder="Jelaskan alasan pemusnahan atau penyesuaian stok ini..." class="cute-input w-full">{{ old('reason') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('inventory.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
                    Batal
                </a>
                <button
                    type="submit"
                    :disabled="exceedsStock || (isDeduction && selectedItem && availableStock <= 0)"
                    :class="(exceedsStock || (isDeduction && selectedItem && availableStock <= 0)) ? 'opacity-50 cursor-not-allowed' : 'hover:bg-pastel-peach-600 hover:-translate-y-0.5 active:scale-95'"
                    class="px-6 py-2.5 bg-pastel-peach-500 text-white rounded-full text-xs font-black shadow-cute transition-all flex items-center gap-2">
                    <i class="fa-solid fa-check"></i>
                    <span>Eksekusi Koreksi Stok Sat-Set!</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
