<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('purchases.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Buat Purchase Order (PO) Baru
                        </h2>
                        <span class="cute-pill bg-pastel-sky-100 text-pastel-sky-800 text-[10px]">
                            Restok Gudang <i class="fa-solid fa-truck-ramp-box ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Order stok bahan baku atau produk dari supplier biar jualan jalan lancar terus.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('purchases.store') }}" method="POST" x-data="{
            items: [
                { product_id: '', qty_ordered: 10, unit_cost: 0 }
            ],
            products: {{ Js::from($products) }},
            updateCost(idx) {
                const prod = this.products.find(p => p.id == this.items[idx].product_id);
                if (prod) this.items[idx].unit_cost = prod.cogs;
            },
            calculateTotal() {
                return this.items.reduce((sum, item) => sum + (Number(item.qty_ordered || 0) * Number(item.unit_cost || 0)), 0);
            }
        }" class="cute-card p-6 sm:p-8 space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Rekanan Supplier *</label>
                    <select name="supplier_id" required class="cute-input">
                        <option value="">-- Pilih Supplier Rekanan --</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->contact_person ?? 'Kontak' }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Order / Instruksi Pengiriman</label>
                    <input type="text" name="notes" placeholder="Catatan jam tiba, request kemasan, dsb." class="cute-input">
                </div>
            </div>

            <!-- Items Repeater -->
            <div class="space-y-3.5 pt-2">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-pastel-sky-100 text-pastel-sky-700 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Daftar Item Produk yang Dipesan</h3>
                    </div>
                    <button type="button" @click="items.push({ product_id: '', qty_ordered: 10, unit_cost: 0 })" class="px-3.5 py-1.5 bg-pastel-mint-100 hover:bg-pastel-mint-200 text-pastel-mint-800 rounded-full text-xs font-bold flex items-center gap-1.5 transition">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                        <span>Tambah Item</span>
                    </button>
                </div>

                <template x-for="(item, idx) in items" :key="idx">
                    <div class="p-3.5 bg-slate-50/70 border border-slate-200/80 rounded-2xl grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
                        <div class="sm:col-span-5">
                            <label class="block text-[10px] font-bold text-slate-600 mb-1">Pilih Produk</label>
                            <select :name="`items[${idx}][product_id]`" x-model="item.product_id" @change="updateCost(idx)" required class="cute-input py-1.5 text-xs">
                                <option value="">-- Pilih Produk --</option>
                                <template x-for="p in products" :key="p.id">
                                    <option :value="p.id" x-text="`${p.name} (SKU: ${p.sku})`"></option>
                                </template>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-600 mb-1">Jumlah Order</label>
                            <input type="number" min="1" :name="`items[${idx}][qty_ordered]`" x-model="item.qty_ordered" required class="cute-input py-1.5 font-bold text-xs">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[10px] font-bold text-slate-600 mb-1">Harga Beli Satuan (Rp)</label>
                            <input type="number" min="0" :name="`items[${idx}][unit_cost]`" x-model="item.unit_cost" required class="cute-input py-1.5 font-bold text-xs">
                        </div>
                        <div class="sm:col-span-2 flex justify-end">
                            <button type="button" @click="items.splice(idx, 1)" :disabled="items.length === 1" class="px-3 py-2 bg-pastel-coral-100 text-pastel-coral-800 hover:bg-pastel-coral-200 disabled:opacity-40 rounded-full text-xs font-bold transition">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </template>

                <div class="p-4 bg-pastel-mint-50/80 rounded-2xl flex items-center justify-between border border-pastel-mint-200/70 shadow-xs">
                    <span class="text-xs font-black text-pastel-mint-950 uppercase tracking-wider">Perkiraan Total Nilai PO:</span>
                    <span class="text-lg font-black text-pastel-mint-900" x-text="'Rp ' + calculateTotal().toLocaleString('id-ID')"></span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('purchases.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Kirim & Terbitkan PO Sat-Set!</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
