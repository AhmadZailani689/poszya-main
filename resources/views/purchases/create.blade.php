<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('purchases.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Buat Purchase Order Baru
                        </h2>
                        <span class="cute-pill bg-pastel-sky-100 text-pastel-sky-800 text-[10px]">
                            Restok Gudang <i class="fa-solid fa-truck-ramp-box ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Cabang: <strong class="text-slate-700">{{ $outlet?->name ?? 'Outlet Aktif' }}</strong> — Stok & HPP terhubung otomatis dengan Katalog & Stok FEFO.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('inventory.index', ['low_stock' => 1]) }}" class="px-3.5 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 rounded-full text-xs font-bold shadow-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-boxes-stacked text-pastel-peach-600 text-xs"></i>
                    <span>Cek Stok FEFO</span>
                </a>
                <a href="{{ route('products.index') }}" class="px-3.5 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 rounded-full text-xs font-bold shadow-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-utensils text-pastel-mint-600 text-xs"></i>
                    <span>Katalog Menu</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <form
            action="{{ route('purchases.store') }}"
            method="POST"
            x-data="poCreator({
                catalogItems: {{ Js::from($catalogItems) }},
                preselectedKey: {{ Js::from($preselectedKey) }},
                preselectedSupplierId: {{ Js::from(old('supplier_id', $preselectedSupplierId) ? (string) old('supplier_id', $preselectedSupplierId) : '') }}
            })"
            class="cute-card p-6 sm:p-8 space-y-6"
        >
            @csrf

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                    <div class="font-black">Periksa kembali isian PO:</div>
                    @foreach ($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Rekanan Supplier *</label>
                    <select name="supplier_id" x-model="supplierId" @change="onSelectSupplier()" required class="cute-input w-full">
                        <option value="">-- Pilih Supplier Rekanan --</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ (string) $s->id }}" {{ old('supplier_id', $preselectedSupplierId) == $s->id ? 'selected' : '' }}>
                                {{ $s->name }}{{ $s->contact_person ? ' · '.$s->contact_person : '' }}
                            </option>
                        @endforeach
                    </select>
                    <p x-show="supplierId" x-cloak class="mt-1.5 text-[11px] font-semibold text-teal-700">
                        <i class="fa-solid fa-filter text-[10px] mr-1"></i>
                        Menampilkan <span x-text="filteredCatalogItems.length"></span> produk/varian dari supplier terpilih.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Order / Instruksi Pengiriman</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Catatan jam tiba, request kemasan, dsb." class="cute-input w-full">
                </div>
            </div>

            <!-- Items Repeater -->
            <div class="space-y-3.5 pt-2">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-pastel-sky-100 text-pastel-sky-700 flex items-center justify-center text-xs shrink-0">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <div>
                            <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Daftar Item Produk & Varian yang Dipesan</h3>
                            <p class="text-[11px] text-slate-400">Menampilkan stok outlet & modal HPP aktual tiap produk/varian.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            x-show="lowStockItems.length > 0"
                            @click="fillLowStockItems()"
                            class="px-3.5 py-1.5 bg-pastel-peach-100 hover:bg-pastel-peach-200 text-pastel-peach-900 rounded-full text-xs font-bold flex items-center gap-1.5 transition"
                        >
                            <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                            <span>Isi Stok Kritis</span>
                            <span class="px-1.5 py-0.5 rounded-full bg-white/80 text-[10px] font-black" x-text="lowStockItems.length"></span>
                        </button>
                        <button
                            type="button"
                            @click="addBlankRow()"
                            class="px-3.5 py-1.5 bg-pastel-mint-100 hover:bg-pastel-mint-200 text-pastel-mint-800 rounded-full text-xs font-bold flex items-center gap-1.5 transition"
                        >
                            <i class="fa-solid fa-plus text-[10px]"></i>
                            <span>Tambah Item</span>
                        </button>
                    </div>
                </div>

                <template x-for="(item, idx) in items" :key="idx">
                    <div class="p-4 bg-slate-50/70 border border-slate-200/80 rounded-2xl space-y-2.5">
                        <input type="hidden" :name="`items[${idx}][product_id]`" :value="item.product_id">
                        <input type="hidden" :name="`items[${idx}][variant_id]`" :value="item.variant_id || ''">

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                            <div class="sm:col-span-6">
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">Pilih Produk / Varian *</label>
                                <select
                                    x-model="item.selectedKey"
                                    @change="onSelectProduct(idx)"
                                    required
                                    class="cute-input w-full py-2 text-xs"
                                >
                                    <option
                                        value=""
                                        x-text="supplierId ? (filteredCatalogItems.length > 0 ? '-- Pilih Produk dari Supplier Ini --' : '-- Belum ada produk terdaftar di supplier ini --') : '-- Pilih Produk / Varian --'"
                                    ></option>
                                    <template x-for="p in filteredCatalogItems" :key="p.key">
                                        <option
                                            :value="p.key"
                                            :selected="item.selectedKey === p.key"
                                            x-text="`${p.name} · ${p.sku} · Stok: ${p.current_stock} ${p.unit}${p.current_stock <= 0 ? ' · HABIS' : (p.is_low_stock ? ' · MENIPIS' : '')}`"
                                        ></option>
                                    </template>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">Jumlah Order *</label>
                                <input
                                    type="number"
                                    min="1"
                                    :name="`items[${idx}][qty_ordered]`"
                                    x-model.number="item.qty_ordered"
                                    required
                                    class="cute-input w-full py-2 font-bold text-xs text-center"
                                >
                            </div>

                            <div class="sm:col-span-3">
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">Harga Beli Satuan *</label>
                                <input
                                    type="number"
                                    min="0"
                                    :name="`items[${idx}][unit_cost]`"
                                    x-model.number="item.unit_cost"
                                    required
                                    class="cute-input w-full py-2 font-bold text-xs"
                                >
                            </div>

                            <div class="sm:col-span-1 flex justify-end">
                                <button
                                    type="button"
                                    @click="items.splice(idx, 1)"
                                    :disabled="items.length === 1"
                                    title="Hapus baris"
                                    class="w-9 h-9 bg-pastel-coral-100 text-pastel-coral-800 hover:bg-pastel-coral-200 disabled:opacity-40 rounded-full text-xs font-bold transition flex items-center justify-center"
                                >
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Live Stock & Price Relation Info Bar -->
                        <template x-if="getSelectedCatalog(item)">
                            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-200/70 text-[11px]">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span
                                        class="cute-pill text-[10px] font-bold border"
                                        :class="getSelectedCatalog(item).current_stock <= 0 ? 'bg-rose-50 text-rose-700 border-rose-200' : (getSelectedCatalog(item).is_low_stock ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-pastel-mint-50 text-pastel-mint-800 border-pastel-mint-200')"
                                    >
                                        Stok Sekarang: <span x-text="getSelectedCatalog(item).current_stock"></span> <span x-text="getSelectedCatalog(item).unit"></span>
                                    </span>
                                    <span class="text-slate-500">
                                        Setelah PO diterima:
                                        <strong class="text-slate-900" x-text="(Number(getSelectedCatalog(item).current_stock) + Number(item.qty_ordered || 0)) + ' ' + getSelectedCatalog(item).unit"></strong>
                                    </span>
                                    <span class="text-slate-400">|</span>
                                    <span class="text-slate-500">
                                        Harga Jual: <strong class="text-slate-800" x-text="formatRp(getSelectedCatalog(item).selling_price)"></strong>
                                    </span>
                                    <template x-if="getSelectedCatalog(item).supplier_name">
                                        <span class="text-slate-500">
                                            <span class="text-slate-400 mr-2">|</span>Supplier: <strong class="text-teal-700" x-text="getSelectedCatalog(item).supplier_name"></strong>
                                        </span>
                                    </template>
                                </div>
                                <div class="font-black text-slate-900">
                                    Subtotal: <span x-text="formatRp(Number(item.qty_ordered || 0) * Number(item.unit_cost || 0))"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <div class="p-4 bg-pastel-mint-50/80 rounded-2xl flex items-center justify-between border border-pastel-mint-200/70 shadow-xs">
                    <span class="text-xs font-black text-pastel-mint-950 uppercase tracking-wider">Perkiraan Total Nilai PO:</span>
                    <span class="text-lg font-black text-pastel-mint-900" x-text="formatRp(calculateTotal())"></span>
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

    <script>
        function poCreator(config) {
            const catalogItems = config.catalogItems || [];
            const initialItems = [];
            let initialSupplierId = config.preselectedSupplierId ? String(config.preselectedSupplierId) : '';

            if (config.preselectedKey) {
                const found = catalogItems.find(p => p.key === config.preselectedKey);
                if (found) {
                    const suggestedQty = Math.max(10, (Number(found.min_stock || 5) * 2) - Number(found.current_stock || 0));
                    initialItems.push({
                        selectedKey: found.key,
                        product_id: found.product_id,
                        variant_id: found.variant_id,
                        qty_ordered: suggestedQty,
                        unit_cost: found.cogs,
                    });
                    if (!initialSupplierId && found.supplier_id) {
                        initialSupplierId = String(found.supplier_id);
                    }
                }
            }

            if (initialItems.length === 0) {
                initialItems.push({
                    selectedKey: '',
                    product_id: '',
                    variant_id: null,
                    qty_ordered: 10,
                    unit_cost: 0,
                });
            }

            return {
                catalogItems,
                supplierId: initialSupplierId,
                items: initialItems,

                get filteredCatalogItems() {
                    if (!this.supplierId) {
                        return this.catalogItems;
                    }

                    return this.catalogItems.filter(p => String(p.supplier_id || '') === String(this.supplierId));
                },

                get lowStockItems() {
                    return this.filteredCatalogItems.filter(p => p.is_low_stock);
                },

                onSelectSupplier() {
                    if (!this.supplierId) {
                        return;
                    }

                    const validRows = this.items.filter(row => {
                        if (!row.selectedKey) return false;
                        const found = this.catalogItems.find(p => p.key === row.selectedKey);
                        return found && String(found.supplier_id || '') === String(this.supplierId);
                    });

                    this.items = validRows.length > 0
                        ? validRows
                        : [{
                            selectedKey: '',
                            product_id: '',
                            variant_id: null,
                            qty_ordered: 10,
                            unit_cost: 0,
                        }];
                },

                getSelectedCatalog(item) {
                    if (!item.selectedKey) return null;
                    return this.catalogItems.find(p => p.key === item.selectedKey) || null;
                },

                addBlankRow() {
                    this.items.push({
                        selectedKey: '',
                        product_id: '',
                        variant_id: null,
                        qty_ordered: 10,
                        unit_cost: 0,
                    });
                },

                onSelectProduct(idx) {
                    const row = this.items[idx];
                    const found = this.catalogItems.find(p => p.key === row.selectedKey);
                    if (found) {
                        row.product_id = found.product_id;
                        row.variant_id = found.variant_id;
                        row.unit_cost = found.cogs;
                        if (found.supplier_id && (idx === 0 || !this.supplierId)) {
                            this.supplierId = String(found.supplier_id);
                        }
                    } else {
                        row.product_id = '';
                        row.variant_id = null;
                        row.unit_cost = 0;
                    }
                },

                fillLowStockItems() {
                    if (this.lowStockItems.length === 0) return;
                    if (!this.supplierId) {
                        const firstSupplier = this.lowStockItems.find(p => p.supplier_id)?.supplier_id;
                        if (firstSupplier) {
                            this.supplierId = String(firstSupplier);
                        }
                    }

                    const targetItems = this.lowStockItems;
                    if (targetItems.length === 0) return;

                    this.items = targetItems.map(p => ({
                        selectedKey: p.key,
                        product_id: p.product_id,
                        variant_id: p.variant_id,
                        qty_ordered: Math.max(10, (Number(p.min_stock || 5) * 2) - Number(p.current_stock || 0)),
                        unit_cost: p.cogs,
                    }));
                },

                calculateTotal() {
                    return this.items.reduce((sum, item) => sum + (Number(item.qty_ordered || 0) * Number(item.unit_cost || 0)), 0);
                },

                formatRp(num) {
                    return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
                },
            };
        }
    </script>
</x-app-layout>
