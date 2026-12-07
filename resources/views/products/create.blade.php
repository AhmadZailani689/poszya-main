<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('products.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Tambah Produk Jualan Baru
                        </h2>
                        <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-800 text-[10px]">
                            Katalog Sat-Set <i class="fa-solid fa-wand-magic-sparkles ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Bikin menu atau item baru biar langsung siap ditransaksikan di meja kasir.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" x-data="{ hasVariant: false, variants: [], previewUrl: null }" class="cute-card p-6 sm:p-8 space-y-7">
            @csrf

            <!-- Basic Info -->
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-pastel-mint-100 text-pastel-mint-700 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-tag"></i>
                        </div>
                        <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Identitas & Kategori Menu</h3>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Produk / Menu *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Kopi Susu Creamy Gula Aren" class="cute-input">
                        @error('name') <span class="text-rose-500 text-[11px] font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Menu *</label>
                        <select name="category_id" required class="cute-input">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $c)
                                <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-rose-500 text-[11px] font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Brand / Merk</label>
                        <input type="text" name="brand" list="brand-options" value="{{ old('brand') }}" placeholder="-- Tanpa Brand / Ketik Merk --" class="cute-input">
                        <datalist id="brand-options">
                            @foreach ($brands as $b)
                                <option value="{{ $b }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Supplier Utama</label>
                        <select name="supplier_id" class="cute-input">
                            <option value="">-- Pilih Supplier Rekanan --</option>
                            @foreach ($suppliers as $s)
                                <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                            @endforeach
                        </select>
                        @error('supplier_id') <span class="text-rose-500 text-[11px] font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Satuan (UoM)</label>
                        <select name="unit" class="cute-input">
                            @foreach ($units as $u)
                                <option value="{{ $u }}" {{ old('unit', 'Pcs') == $u ? 'selected' : '' }}>{{ $u }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">SKU Unik Produk *</label>
                        <input type="text" name="sku" value="{{ old('sku', 'PRD-' . rand(10000, 99999)) }}" required class="cute-input font-mono">
                        @error('sku') <span class="text-rose-500 text-[11px] font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Barcode Scanner (EAN-13 / Code128)</label>
                        <div class="relative">
                            <input type="text" name="barcode" value="{{ old('barcode') }}" placeholder="Scan atau kosongkan" class="cute-input font-mono pl-9">
                            <i class="fa-solid fa-barcode text-slate-400 absolute left-3.5 top-3.5 text-xs"></i>
                        </div>
                        @error('barcode') <span class="text-rose-500 text-[11px] font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Produk (Opsional)</label>
                        <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50/70 border border-dashed border-slate-200">
                            <div class="w-20 h-20 rounded-2xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden shrink-0 shadow-xs">
                                <template x-if="previewUrl">
                                    <img :src="previewUrl" alt="Preview Foto" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!previewUrl">
                                    <i class="fa-regular fa-image text-2xl text-slate-300"></i>
                                </template>
                            </div>
                            <div class="flex-1 space-y-1.5">
                                <input
                                    type="file"
                                    name="image"
                                    accept="image/jpeg,image/png,image/webp"
                                    @change="const f = $event.target.files[0]; previewUrl = f ? URL.createObjectURL(f) : null;"
                                    class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-pastel-mint-100 file:text-pastel-mint-900 hover:file:bg-pastel-mint-200 cursor-pointer"
                                >
                                <p class="text-[11px] text-slate-400">Format JPG, PNG, atau WEBP (maks. 2 MB). Akan tampil di katalog & meja kasir.</p>
                                @error('image') <span class="text-rose-500 text-[11px] font-bold block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing & Initial Stock -->
            <div class="space-y-4 pt-2">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-pastel-peach-100 text-pastel-peach-700 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-coins"></i>
                        </div>
                        <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Harga Jual & Estimasi Modal (HPP)</h3>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Modal HPP (COGS) *</label>
                        <input type="number" name="cogs" value="{{ old('cogs', 0) }}" required class="cute-input font-bold">
                        @error('cogs') <span class="text-rose-500 text-[11px] font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Jual Normal *</label>
                        <input type="number" name="selling_price" value="{{ old('selling_price', 0) }}" required class="cute-input font-black text-pastel-mint-900 bg-pastel-mint-50/30">
                        @error('selling_price') <span class="text-rose-500 text-[11px] font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div x-show="!hasVariant">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Stok Awal Cabang</label>
                        <input type="number" name="initial_stock" value="{{ old('initial_stock', 50) }}" class="cute-input">
                    </div>
                </div>
            </div>

            <!-- Multi-Variants Section -->
            <div class="space-y-4 pt-2">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Punya Varian? (Ukuran / Suhu / Rasa)</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Aktifkan opsi ini kalau produk punya opsi kustomisasi.</p>
                    </div>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="has_variant" value="1" x-model="hasVariant" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pastel-mint-500"></div>
                        <span class="ml-2.5 text-xs font-extrabold text-slate-800">Aktifkan Varian</span>
                    </label>
                </div>

                <div x-show="hasVariant" x-cloak class="space-y-3">
                    <template x-for="(variant, idx) in variants" :key="idx">
                        <div class="p-3.5 bg-slate-50/70 border border-slate-200/80 rounded-2xl grid grid-cols-1 sm:grid-cols-5 gap-2.5 items-end">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">Nama Varian</label>
                                <input type="text" :name="`variants[${idx}][name]`" x-model="variant.name" placeholder="Contoh: Size L / Hot" required class="cute-input py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">SKU Varian</label>
                                <input type="text" :name="`variants[${idx}][sku]`" x-model="variant.sku" required class="cute-input py-1.5 font-mono text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">Harga Tambahan (+)</label>
                                <input type="number" :name="`variants[${idx}][additional_price]`" x-model="variant.additional_price" placeholder="0" class="cute-input py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-600 mb-1">Stok Awal</label>
                                <input type="number" :name="`variants[${idx}][stock]`" x-model="variant.stock" placeholder="25" class="cute-input py-1.5 text-xs">
                            </div>
                            <div class="flex justify-end">
                                <button type="button" @click="variants.splice(idx, 1)" class="px-3 py-2 bg-pastel-coral-100 text-pastel-coral-800 hover:bg-pastel-coral-200 rounded-full text-xs font-bold transition">
                                    <i class="fa-solid fa-trash-can mr-1"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="variants.push({ name: '', sku: 'VAR-' + Math.floor(Math.random() * 89999 + 10000), additional_price: 0, stock: 20 })" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full text-xs font-bold flex items-center gap-1.5 transition">
                        <i class="fa-solid fa-plus text-xs"></i>
                        <span>Tambah Opsi Varian</span>
                    </button>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan / Deskripsi Menu</label>
                <textarea name="description" rows="2" placeholder="Tuliskan komposisi rasa atau catatan racikan menu..." class="cute-input"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan & Rilis ke Kasir</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
