<x-app-layout>
    <div x-data="posTerminal({{ Js::from([
        'outlet' => $outlet,
        'activeShift' => $activeShift,
        'categories' => $categories,
        'products' => $products,
        'customers' => $customers,
        'promotions' => $promotions,
        'csrf' => csrf_token(),
    ]) }})" class="h-full flex-1 flex flex-col bg-[#FAF8F5] overflow-hidden select-none" @keydown.window="handleGlobalKeydown($event)">

        <!-- POS Top Cute Control Bar -->
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-100 px-4 sm:px-6 py-2.5 flex items-center justify-between shrink-0 shadow-xs z-30">
            <div class="flex items-center space-x-3">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-full bg-pastel-mint-100 text-pastel-mint-700 flex items-center justify-center text-xs font-bold shadow-xs">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <span class="font-extrabold text-slate-900 text-sm tracking-tight">
                        {{ $outlet->name }}
                    </span>
                </div>

                <!-- Active Shift Indicator Pill (Natural Language) -->
                <template x-if="shift">
                    <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-900 border border-pastel-mint-200">
                        <span class="w-2 h-2 rounded-full bg-pastel-mint-500 animate-pulse"></span>
                        Shift Lagi On-Fire #<span x-text="shift.id"></span> (<span x-text="shift.user?.name"></span>)
                    </span>
                </template>
                <template x-if="!shift">
                    <span class="cute-pill bg-pastel-coral-100 text-pastel-coral-900 border border-pastel-coral-200">
                        <i class="fa-solid fa-lock text-[10px]"></i>
                        Shift Masih Digembok
                    </span>
                </template>
            </div>

            <!-- Top Action Controls -->
            <div class="flex items-center space-x-2">
                <!-- Sound FX Toggle Button -->
                <button
                    @click="soundEnabled = !soundEnabled"
                    :title="soundEnabled ? 'Suara Kasir: Aktif' : 'Suara Kasir: Bisu'"
                    class="w-8 h-8 rounded-full bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 flex items-center justify-center transition shadow-xs"
                >
                    <i :class="soundEnabled ? 'fa-solid fa-volume-high text-pastel-mint-700' : 'fa-solid fa-volume-xmark text-slate-400'" class="text-xs"></i>
                </button>

                <!-- Shift Buttons -->
                <template x-if="!shift">
                    <button @click="modals.openShift = true" class="px-4 py-1.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-bold shadow-cute transition-all flex items-center gap-1.5 active:scale-95">
                        <i class="fa-solid fa-door-open text-xs"></i> Buka Kasir (Modal Awal)
                    </button>
                </template>

                <template x-if="shift">
                    <div class="flex items-center space-x-1.5">
                        <button @click="modals.cashTransaction = true" class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 rounded-full text-xs font-bold transition border border-slate-200/80 shadow-xs flex items-center gap-1.5 active:scale-95">
                            <i class="fa-solid fa-money-bill-transfer text-pastel-mint-600"></i> Tarik / Tambah Kas
                        </button>
                        <button @click="modals.closeShift = true" class="px-3.5 py-1.5 bg-pastel-coral-50 hover:bg-pastel-coral-100 text-pastel-coral-900 rounded-full text-xs font-bold transition border border-pastel-coral-200 shadow-xs flex items-center gap-1.5 active:scale-95">
                            <i class="fa-solid fa-calculator text-pastel-coral-600"></i> Tutup Kasir & Rekap Cuan
                        </button>
                    </div>
                </template>

                <!-- Recent Orders / Void Button -->
                <button @click="openRecentOrders()" class="px-3.5 py-1.5 bg-white hover:bg-slate-50 text-slate-700 rounded-full text-xs font-bold transition border border-slate-200/80 shadow-xs flex items-center gap-1.5 active:scale-95">
                    <i class="fa-solid fa-clock-rotate-left text-slate-400"></i>
                    <span>Riwayat & Batalin</span>
                </button>
            </div>
        </header>

        <!-- Main Workspace: Category Sub-Sidebar + Products Grid + Cart Ticket -->
        <div class="flex-1 flex overflow-hidden">

            <!-- COLUMN 1: DISH CATEGORY SUB-SIDEBAR (NO EMOJIS - FONTAWESOME) -->
            <aside class="w-56 bg-white/70 backdrop-blur-md border-r border-slate-100 flex flex-col p-4 shrink-0 overflow-y-auto">
                <div class="flex items-center justify-between mb-4 px-1">
                    <h3 class="font-extrabold text-slate-900 text-xs tracking-tight flex items-center gap-1.5">
                        <i class="fa-solid fa-list text-pastel-mint-600"></i> Pilihan Kategori
                    </h3>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="refreshProducts()" title="Sinkronkan Katalog & Stok" class="text-[10px] text-slate-400 hover:text-[#3B683A] font-bold transition">
                            <i class="fa-solid fa-arrows-rotate"></i>
                        </button>
                        <a href="{{ route('products.index') }}" class="text-[9px] font-bold text-slate-400 hover:text-slate-700 uppercase tracking-wider">Katalog</a>
                    </div>
                </div>

                <div class="space-y-1.5 flex-1">
                    <!-- Semua Kategori Pill -->
                    <button
                        @click="selectedCategory = null; playAudioFx('pop')"
                        :class="selectedCategory === null ? 'bg-pastel-mint-100 text-pastel-mint-950 font-black shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 font-bold'"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all text-left group active:scale-95"
                    >
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-utensils text-xs text-pastel-mint-700"></i>
                            <span class="truncate">Semua Menu Favorit</span>
                        </div>
                        <span
                            :class="selectedCategory === null ? 'bg-pastel-mint-500 text-white' : 'bg-slate-100 text-slate-600 group-hover:bg-slate-200'"
                            class="px-2 py-0.5 rounded-full text-[10px] font-bold transition"
                            x-text="products.length"
                        ></span>
                    </button>

                    <!-- Category List -->
                    <template x-for="cat in categories" :key="cat.id">
                        <button
                            @click="selectedCategory = cat.id; playAudioFx('pop')"
                            :class="selectedCategory === cat.id ? 'bg-pastel-mint-100 text-pastel-mint-950 font-black shadow-xs' : 'text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 font-bold'"
                            class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all text-left group active:scale-95"
                        >
                            <div class="flex items-center gap-2.5 truncate">
                                <i :class="'fa-solid ' + getCategoryIcon(cat.name)" class="text-xs text-slate-500 group-hover:text-slate-900"></i>
                                <span class="truncate" x-text="cat.name"></span>
                            </div>
                            <span
                                :class="selectedCategory === cat.id ? 'bg-pastel-mint-500 text-white' : 'bg-slate-100 text-slate-600 group-hover:bg-slate-200'"
                                class="px-2 py-0.5 rounded-full text-[10px] font-bold transition"
                                x-text="products.filter(p => p.category_id === cat.id).length"
                            ></span>
                        </button>
                    </template>
                </div>

                @hasanyrole('admin|supervisor')
                    <!-- Bottom Button: + Tambah Menu Baru -->
                    <div class="pt-4 border-t border-slate-100 mt-2">
                        <a href="{{ route('products.create') }}" class="w-full py-2.5 px-3 bg-pastel-mint-50 hover:bg-pastel-mint-100 text-pastel-mint-950 border border-pastel-mint-200 rounded-2xl text-xs font-black transition flex items-center justify-center gap-2 shadow-xs active:scale-95">
                            <i class="fa-solid fa-plus text-xs"></i>
                            <span>+ Menu Baru</span>
                        </a>
                    </div>
                @endhasanyrole
            </aside>

            <!-- COLUMN 2: CENTER WORKSPACE (Hero Banner + Search Bar + Cute Product Grid) -->
            <div class="flex-1 flex flex-col p-4 sm:p-5 overflow-hidden">

                <!-- Cute Hero Banner (Slang & Natural Language - NO EMOJI) -->
                <div class="mb-4 p-5 rounded-3xl bg-gradient-to-r from-pastel-peach-100/90 via-pastel-peach-50/70 to-pastel-mint-50/70 border border-pastel-peach-200/60 shadow-cute shrink-0 flex items-center justify-between relative overflow-hidden">
                    <div class="relative z-10">
                        <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <span>Gaskeun Layani Customer Sat-Set!</span>
                            <i class="fa-solid fa-wand-magic-sparkles text-pastel-peach-600 text-sm"></i>
                        </h2>
                        <p class="text-xs text-slate-600 mt-1 max-w-xl leading-relaxed">
                            Scan barcode atau klik menu favorit. Pesanan masuk keranjang secepat kilat. Tekan <strong class="text-slate-900 font-black">F9</strong> buat langsung proses bayar ya!
                        </p>
                    </div>
                    <div class="hidden md:flex items-center gap-2 shrink-0">
                        <div class="w-12 h-12 rounded-3xl bg-white/90 shadow-cute border border-pastel-peach-200 flex items-center justify-center text-pastel-peach-600 text-lg">
                            <i class="fa-solid fa-mug-hot"></i>
                        </div>
                        <div class="w-12 h-12 rounded-3xl bg-white/90 shadow-cute border border-pastel-mint-200 flex items-center justify-center text-pastel-mint-600 text-lg">
                            <i class="fa-solid fa-cookie-bite"></i>
                        </div>
                    </div>
                </div>

                <!-- Search & Barcode Scan Bar + Filter Toggles -->
                <div class="flex items-center space-x-3 mb-4 shrink-0">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-sm">
                            <i class="fa-solid fa-barcode text-base"></i>
                        </div>
                        <input
                            type="text"
                            x-ref="searchInput"
                            x-model="search"
                            @keydown.enter.prevent="handleBarcodeOrSearch()"
                            placeholder="Tembak barcode scanner atau cari nama menu favorit... (Tekan F1)"
                            class="w-full pl-11 pr-14 py-3 bg-white border border-slate-200/80 rounded-full text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500 shadow-cute transition-all"
                        >
                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full border border-slate-200">
                            F1
                        </span>
                    </div>

                    <!-- Reset Filter Button -->
                    <button x-show="search || selectedCategory" @click="resetFilters()" class="px-4 py-3 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 rounded-full text-xs font-bold shadow-cute transition active:scale-95">
                        Reset Filter
                    </button>
                </div>

                <!-- Products Grid -->
                <div class="flex-1 overflow-y-auto pr-1">
                    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-3.5">
                        
                        @hasanyrole('admin|supervisor')
                            <!-- 1. "+ Add New Dish" Card -->
                            <a href="{{ route('products.create') }}" class="rounded-3xl border-2 border-dashed border-pastel-mint-300 hover:border-pastel-mint-500 bg-white/40 hover:bg-pastel-mint-50/40 p-4 flex flex-col items-center justify-center text-center transition group min-h-[190px] active:scale-95">
                                <div class="w-11 h-11 rounded-2xl bg-pastel-mint-100 text-pastel-mint-700 flex items-center justify-center text-base group-hover:bg-pastel-mint-500 group-hover:text-white transition shadow-xs mb-2">
                                    <i class="fa-solid fa-plus"></i>
                                </div>
                                <span class="font-black text-xs text-slate-800 group-hover:text-pastel-mint-950">Tambah Menu</span>
                                <span class="text-[10px] text-slate-400 mt-0.5">Produk & Varian Baru</span>
                            </a>
                        @endhasanyrole

                        <!-- Product Cards -->
                        <template x-for="product in filteredProducts" :key="product.id">
                            <div
                                @click="handleProductClick(product)"
                                class="cute-card-interactive p-4 flex flex-col justify-between cursor-pointer group relative select-none active:scale-95"
                                :class="{'opacity-50 grayscale cursor-not-allowed': product.total_stock <= 0}"
                            >
                                <div>
                                    <!-- Thumbnail Box with FontAwesome Icon or Custom Image -->
                                    <div class="w-full aspect-square rounded-2xl bg-gradient-to-br from-pastel-cream via-slate-50 to-pastel-mint-50/40 border border-slate-100/80 flex items-center justify-center text-3xl mb-3 shadow-xs group-hover:scale-105 transition-transform overflow-hidden relative">
                                        <template x-if="product.image">
                                            <img :src="product.image" :alt="product.name" class="w-full h-full object-cover rounded-2xl">
                                        </template>
                                        <template x-if="!product.image">
                                            <i :class="'fa-solid ' + getProductIcon(product.name, product.category_id)" class="text-pastel-mint-800 text-3xl"></i>
                                        </template>

                                        <!-- Top-right stock/variant badge -->
                                        <div class="absolute top-2 right-2 flex flex-col items-end gap-1">
                                            <span
                                                :class="product.total_stock > 5 ? 'bg-pastel-mint-100 text-pastel-mint-900 border-pastel-mint-200' : (product.total_stock > 0 ? 'bg-pastel-peach-100 text-pastel-peach-900 border-pastel-peach-200' : 'bg-pastel-coral-100 text-pastel-coral-900 border-pastel-coral-200')"
                                                class="cute-pill text-[9px] border shadow-xs font-bold"
                                            >
                                                • <span x-text="product.total_stock"></span> <span x-text="product.unit_symbol || 'pcs'"></span>
                                            </span>
                                            <template x-if="product.has_variant">
                                                <span class="cute-pill bg-pastel-lavender-100 text-pastel-lavender-900 border border-pastel-lavender-200 text-[8px] shadow-xs font-bold">
                                                    <span x-text="product.variants.length"></span> Varian
                                                </span>
                                            </template>
                                        </div>
                                    </div>

                                    <!-- SKU & Product Name -->
                                    <div class="text-[10px] font-mono text-slate-400 tracking-wider truncate mb-0.5" x-text="product.sku"></div>
                                    <h4 class="font-extrabold text-slate-900 text-xs leading-snug line-clamp-2 group-hover:text-pastel-mint-800 transition" x-text="product.name"></h4>
                                </div>

                                <!-- Price & Add Button -->
                                <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                                    <div class="text-xs font-black text-slate-900" x-text="formatCurrency(product.selling_price)"></div>
                                    <div class="w-7 h-7 rounded-xl bg-pastel-mint-100 text-pastel-mint-800 flex items-center justify-center text-xs group-hover:bg-pastel-mint-500 group-hover:text-white transition shadow-xs">
                                        <i class="fa-solid fa-plus text-[10px]"></i>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Empty State -->
                    <div x-show="filteredProducts.length === 0" class="h-64 flex flex-col items-center justify-center text-slate-400 text-center">
                        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-2xl text-slate-400 mb-3">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <p class="text-xs font-black text-slate-700">Waduh, Menu Gak Ketemu!</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Coba cek ejaan kata kunci atau pilih kategori yang lain ya.</p>
                    </div>
                </div>

            </div>

            <!-- COLUMN 3: RIGHT SIDE CART / ORDER LINE TICKET -->
            <div class="w-96 lg:w-[400px] bg-white border-l border-slate-100 flex flex-col shadow-cute-lg z-20 shrink-0">

                <!-- Cart Header: Customer Selection -->
                <div class="p-4 border-b border-slate-100 bg-[#FAF8F5]/80">
                    <div class="flex items-center justify-between mb-2.5">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-xl bg-pastel-mint-100 text-pastel-mint-700 flex items-center justify-center text-xs">
                                <i class="fa-solid fa-bag-shopping"></i>
                            </div>
                            <span class="text-xs font-black uppercase tracking-wider text-slate-800">
                                Pesanan Customer
                            </span>
                            <span class="cute-pill bg-slate-200 text-slate-700 text-[10px] font-bold" x-text="cart.length + ' item'"></span>
                        </div>
                        <button x-show="cart.length > 0" @click="clearCart(); playAudioFx('warn')" class="text-[11px] font-black text-rose-500 hover:text-rose-700 transition">
                            Kosongin
                        </button>
                    </div>
                </div>

                <!-- Cart Items List (Scrollable) -->
                <div class="flex-1 overflow-y-auto p-4 space-y-2.5">
                    <template x-if="cart.length === 0">
                        <div class="h-full flex flex-col items-center justify-center text-slate-400 text-center py-12">
                            <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center text-2xl text-slate-300 mb-3">
                                <i class="fa-solid fa-cart-shopping"></i>
                            </div>
                            <p class="text-xs font-black text-slate-700">Keranjang Masih Sepi Nih!</p>
                            <p class="text-[11px] text-slate-400 mt-1 max-w-xs">Pilih menu favorit customer di katalog atau tembak barcode dulu ya.</p>
                        </div>
                    </template>

                    <template x-for="(item, index) in cart" :key="index">
                        <div class="p-3 bg-white border border-slate-100 rounded-2xl flex flex-col space-y-2 shadow-xs hover:border-slate-200 transition">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 pr-2">
                                    <div class="font-extrabold text-slate-900 text-xs leading-snug" x-text="item.name"></div>
                                    <template x-if="item.variant_name">
                                        <span class="cute-pill bg-pastel-lavender-50 text-pastel-lavender-800 text-[9px] mt-0.5" x-text="item.variant_name"></span>
                                    </template>
                                </div>
                                <button @click="removeFromCart(index); playAudioFx('warn')" class="text-slate-300 hover:text-rose-500 transition text-xs p-1">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>

                            <div class="flex items-center justify-between pt-1 border-t border-slate-50">
                                <!-- Price & Subtotal -->
                                <div class="text-xs">
                                    <span class="text-slate-400 text-[11px]" x-text="formatCurrency(item.unit_price)"></span>
                                    <span class="font-black text-slate-900 ml-1.5" x-text="'= ' + formatCurrency(item.unit_price * item.qty)"></span>
                                </div>

                                <!-- Cute Rounded Stepper with Manual Input -->
                                <div class="flex items-center bg-slate-50 border border-slate-200/80 rounded-full p-0.5 shadow-xs">
                                    <button type="button" @click="decreaseQty(index)" class="w-6 h-6 flex items-center justify-center text-slate-600 hover:bg-white rounded-full text-xs font-bold transition active:scale-90">-</button>
                                    <input
                                        type="number"
                                        min="1"
                                        :max="getMaxStock(item)"
                                        x-model.number="item.qty"
                                        @change="sanitizeQty(index)"
                                        @focus="$event.target.select()"
                                        class="w-11 text-center text-xs font-black text-slate-800 bg-transparent border-0 p-0 focus:ring-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                    >
                                    <button type="button" @click="increaseQty(index)" class="w-6 h-6 flex items-center justify-center text-slate-600 hover:bg-white rounded-full text-xs font-bold transition active:scale-90">+</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Cart Calculations & Footer Checkout -->
                <div class="p-4 border-t border-slate-100 bg-[#FAF8F5]/90 shrink-0 space-y-2.5">

                    <!-- Filter Diskon / Promo Sedang Berlaku -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-pastel-mint-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                Promo Berlaku
                            </span>
                            <div class="inline-flex items-center bg-white border border-slate-200 rounded-full p-0.5 text-[10px] font-bold">
                                <button
                                    type="button"
                                    @click="promoFilter = 'all'"
                                    :class="promoFilter === 'all' ? 'bg-slate-900 text-white' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2.5 py-0.5 rounded-full transition"
                                >
                                    Semua (<span x-text="availablePromotions.length"></span>)
                                </button>
                                <button
                                    type="button"
                                    @click="promoFilter = 'eligible'"
                                    :class="promoFilter === 'eligible' ? 'bg-pastel-mint-600 text-white' : 'text-slate-500 hover:text-slate-800'"
                                    class="px-2.5 py-0.5 rounded-full transition"
                                >
                                    Siap Pakai (<span x-text="eligiblePromotionsCount"></span>)
                                </button>
                            </div>
                        </div>

                        <select
                            :value="matchedPromo ? String(matchedPromo.id) : ''"
                            @change="selectPromoById($event.target.value)"
                            aria-label="Filter promo dan diskon berlaku"
                            class="w-full text-xs py-2 px-3.5 bg-white border border-slate-200 rounded-full focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500 shadow-xs font-semibold text-slate-700"
                        >
                            <option value="" x-text="filteredPromotions.length ? '-- Pilih diskon / promo berlaku --' : (promoFilter === 'eligible' && availablePromotions.length ? '-- Belum ada promo siap pakai untuk keranjang ini --' : '-- Tidak ada promo berlaku saat ini --')"></option>
                            <template x-for="promo in filteredPromotions" :key="promo.id">
                                <option
                                    :value="String(promo.id)"
                                    :selected="matchedPromo && matchedPromo.id === promo.id"
                                    x-text="formatPromoOption(promo)"
                                ></option>
                            </template>
                        </select>
                    </div>

                    <!-- Promo Code / Voucher Applicator -->
                    <div class="flex items-center space-x-1.5">
                        <div class="relative flex-1">
                            <input
                                type="text"
                                x-model="promoCode"
                                @input="syncPromoFromInput()"
                                @keydown.enter.prevent="applyPromo()"
                                placeholder="Punya kode voucher? Ketik sini..."
                                class="w-full text-xs py-2 pl-3.5 pr-8 bg-white border border-slate-200 rounded-full focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500 shadow-xs font-medium uppercase placeholder:normal-case"
                            >
                            <button
                                type="button"
                                x-show="promoCode || selectedPromoId"
                                @click="clearPromo()"
                                title="Hapus promo"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rose-500 text-xs font-black"
                            >
                                ✕
                            </button>
                        </div>
                        <button type="button" @click="applyPromo()" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-full text-xs font-black transition shadow-xs active:scale-95">
                            Pasang
                        </button>
                    </div>

                    <template x-if="matchedPromo">
                        <div
                            class="text-[11px] font-semibold px-3 py-1.5 rounded-xl flex items-center justify-between gap-2"
                            :class="calculateDiscount() > 0 ? 'bg-pastel-mint-50 text-pastel-mint-800 border border-pastel-mint-200' : 'bg-amber-50 text-amber-800 border border-amber-200'"
                        >
                            <span x-text="calculateDiscount() > 0 ? ('Promo ' + (matchedPromo.code || matchedPromo.name) + ' aktif (-' + formatCurrency(calculateDiscount()) + ')') : ('Promo ' + (matchedPromo.code || matchedPromo.name) + ': ' + promoRequirementHint(matchedPromo))"></span>
                            <button type="button" @click="clearPromo()" class="text-[10px] font-black underline shrink-0">Lepas</button>
                        </div>
                    </template>
                    <template x-if="!matchedPromo && promoCode.trim()">
                        <div class="text-[11px] font-semibold px-3 py-1.5 rounded-xl flex items-center justify-between gap-2 bg-rose-50 text-rose-700 border border-rose-200">
                            <span>Kode voucher tidak ditemukan atau sedang tidak berlaku.</span>
                            <button type="button" @click="clearPromo()" class="text-[10px] font-black underline shrink-0">Hapus</button>
                        </div>
                    </template>

                    <!-- Loyalty Redemption Checkbox -->
                    <template x-if="selectedCustomer && selectedCustomer.loyalty_points > 0">
                        <label class="flex items-center space-x-2 text-xs font-bold text-slate-700 cursor-pointer p-2 bg-pastel-butter-50 rounded-2xl border border-pastel-butter-200">
                            <input type="checkbox" x-model="redeemLoyalty" class="w-4 h-4 rounded-full border-slate-300 text-pastel-butter-500 focus:ring-pastel-butter-400">
                            <span>Tukarkan <strong x-text="selectedCustomer.loyalty_points"></strong> Poin (<span x-text="formatCurrency(selectedCustomer.loyalty_points * 100)"></span>)</span>
                        </label>
                    </template>

                    <!-- Financial Summary Breakdown -->
                    <div class="space-y-1.5 text-xs text-slate-600 pt-1 border-t border-slate-200/80">
                        <div class="flex justify-between">
                            <span>Subtotal Menu</span>
                            <span class="font-bold text-slate-800" x-text="formatCurrency(calculateSubtotal())"></span>
                        </div>

                        <template x-if="calculateDiscount() > 0">
                            <div class="flex justify-between text-pastel-mint-800 font-bold">
                                <span>Potongan Diskon Mantap</span>
                                <span x-text="'-' + formatCurrency(calculateDiscount())"></span>
                            </div>
                        </template>

                        <template x-if="calculateLoyaltyDiscount() > 0">
                            <div class="flex justify-between text-pastel-peach-800 font-bold">
                                <span>Potongan Poin Member</span>
                                <span x-text="'-' + formatCurrency(calculateLoyaltyDiscount())"></span>
                            </div>
                        </template>

                        <template x-if="outlet.service_charge_percentage > 0">
                            <div class="flex justify-between">
                                <span x-text="`Biaya Layanan (${outlet.service_charge_percentage}%)`"></span>
                                <span class="font-bold text-slate-800" x-text="formatCurrency(calculateServiceCharge())"></span>
                            </div>
                        </template>

                        <template x-if="outlet.tax_percentage > 0">
                            <div class="flex justify-between">
                                <span x-text="`PPN (${outlet.tax_percentage}% ${outlet.is_tax_inclusive ? 'Termasuk' : ''})`"></span>
                                <span class="font-bold text-slate-800" x-text="formatCurrency(calculateTax())"></span>
                            </div>
                        </template>

                        <!-- Grand Total (Slang Cuan) -->
                        <div class="flex justify-between items-center text-sm font-extrabold text-slate-900 pt-2 border-t border-slate-200">
                            <span class="uppercase tracking-wide text-xs font-black">TOTAL HARUS BAYAR</span>
                            <span class="text-xl font-black text-slate-900" x-text="formatCurrency(calculateGrandTotal())"></span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-3 gap-2 pt-1">
                        <button
                            @click="parkActiveOrder()"
                            :disabled="cart.length === 0"
                            class="px-2 py-3 bg-white hover:bg-slate-50 disabled:opacity-50 text-slate-700 border border-slate-200 rounded-full text-xs font-black transition flex items-center justify-center gap-1.5 shadow-xs active:scale-95"
                        >
                            <i class="fa-solid fa-pause text-pastel-peach-500"></i>
                            <span>Hold (F4)</span>
                        </button>

                        <button
                            @click="openPaymentModal()"
                            :disabled="cart.length === 0 || !shift"
                            class="col-span-2 px-4 py-3 bg-pastel-mint-500 hover:bg-pastel-mint-600 disabled:opacity-50 text-white rounded-full text-xs font-black tracking-wide shadow-cute transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2 active:scale-95"
                        >
                            <i class="fa-solid fa-credit-card"></i>
                            <span>BUNGKUS & BAYAR (F9)</span>
                        </button>
                    </div>

                </div>

            </div>

        </div>

        <!-- ==================== CUTE PASTEL MODALS ==================== -->

        <!-- 1. BUKA SHIFT MODAL -->
        <div x-show="modals.openShift" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.outside="if (shift) modals.openShift = false" class="bg-white rounded-4xl shadow-cute-lg max-w-md w-full p-6 text-left border border-slate-100">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 rounded-3xl bg-pastel-mint-100 text-pastel-mint-700 flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-door-open"></i>
                    </div>
                    <div>
                        <h3 class="font-black text-slate-900 text-base">Buka Kasir Baru (Gas Jualan!)</h3>
                        <p class="text-xs text-slate-400">Masukin modal kas awal di laci kasir ya.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Modal Kas Awal di Laci (Rp)</label>
                        <input type="number" x-model="openShiftForm.start_cash" placeholder="e.g. 500000" class="w-full text-lg font-black px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Shift (Boleh Dikosongin)</label>
                        <input type="text" x-model="openShiftForm.notes" placeholder="e.g. Shift pagi kasir 1" class="w-full text-xs px-4 py-2.5 border border-slate-200 rounded-2xl">
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-2">
                    <template x-if="shift">
                        <button @click="modals.openShift = false" class="px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-full">Batal</button>
                    </template>
                    <button @click="submitOpenShift()" class="px-6 py-2.5 text-xs font-bold bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full shadow-cute transition active:scale-95">
                        Gas Buka Kasir & Mulai Jualan
                    </button>
                </div>
            </div>
        </div>

        <!-- 2. KAS IN/OUT MODAL -->
        <div x-show="modals.cashTransaction" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.outside="modals.cashTransaction = false" class="bg-white rounded-4xl shadow-cute-lg max-w-md w-full p-6 text-left border border-slate-100">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 rounded-3xl bg-pastel-sky-100 text-pastel-sky-700 flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                    </div>
                    <div>
                        <h3 class="font-black text-slate-900 text-base">Tarik / Tambah Duit Kas</h3>
                        <p class="text-xs text-slate-400">Catat uang masuk operasional atau kas kecil.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Mau Masukin atau Keluarin Duit?</label>
                        <div class="grid grid-cols-2 gap-2">
                            <button
                                @click="cashTrxForm.type = 'paid_in'"
                                :class="cashTrxForm.type === 'paid_in' ? 'bg-pastel-mint-500 text-white shadow-cute' : 'bg-slate-100 text-slate-700'"
                                class="py-2.5 text-xs font-bold rounded-2xl transition flex items-center justify-center gap-1.5 active:scale-95"
                            >
                                <i class="fa-solid fa-arrow-down"></i> Kas Masuk (Paid-In)
                            </button>
                            <button
                                @click="cashTrxForm.type = 'paid_out'"
                                :class="cashTrxForm.type === 'paid_out' ? 'bg-pastel-coral-500 text-white shadow-cute' : 'bg-slate-100 text-slate-700'"
                                class="py-2.5 text-xs font-bold rounded-2xl transition flex items-center justify-center gap-1.5 active:scale-95"
                            >
                                <i class="fa-solid fa-arrow-up"></i> Kas Keluar (Paid-Out)
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nominal Uang (Rp)</label>
                        <input type="number" x-model="cashTrxForm.amount" placeholder="e.g. 50000" class="w-full text-base font-black px-4 py-2.5 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Keperluan / Alasan</label>
                        <input type="text" x-model="cashTrxForm.reason" placeholder="e.g. Beli es batu / Uang kembalian" class="w-full text-xs px-4 py-2.5 border border-slate-200 rounded-2xl">
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-2">
                    <button @click="modals.cashTransaction = false" class="px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-full">Batal</button>
                    <button @click="submitCashTransaction()" class="px-6 py-2.5 text-xs font-bold bg-slate-900 hover:bg-slate-800 text-white rounded-full shadow-cute active:scale-95">
                        Simpan Catatan Kas
                    </button>
                </div>
            </div>
        </div>

        <!-- 3. TUTUP SHIFT (BLIND CLOSE) & Z-REPORT MODAL -->
        <div x-show="modals.closeShift" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.outside="modals.closeShift = false" class="bg-white rounded-4xl shadow-cute-lg max-w-md w-full p-6 text-left border border-slate-100">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 rounded-3xl bg-pastel-coral-100 text-pastel-coral-700 flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-calculator"></i>
                    </div>
                    <div>
                        <h3 class="font-black text-slate-900 text-base">Tutup Kasir & Rekap Cuan</h3>
                        <p class="text-xs text-slate-400">Hitung seluruh fisik uang di laci kasir secara jujur ya.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="p-3.5 bg-pastel-peach-50 rounded-2xl border border-pastel-peach-200 text-xs text-pastel-peach-900 leading-relaxed">
                        <i class="fa-solid fa-triangle-exclamation mr-1 text-pastel-peach-600"></i>
                        Setelah shift ditutup, terminal kasir bakal digembok dan sistem otomatis ngitung selisih kas fisik vs sistem serta nyetak laporan Z-Report.
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Total Duit Fisik di Laci Kasir (Rp)</label>
                        <input type="number" x-model="closeShiftForm.end_cash_actual" placeholder="e.g. 1500000" class="w-full text-xl font-black px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-pastel-coral-100 focus:border-pastel-coral-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Penutupan</label>
                        <input type="text" x-model="closeShiftForm.notes" placeholder="Catatan shift beres" class="w-full text-xs px-4 py-2.5 border border-slate-200 rounded-2xl">
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-2">
                    <button @click="modals.closeShift = false" class="px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-full">Batal</button>
                    <button @click="submitCloseShift()" class="px-6 py-2.5 text-xs font-bold bg-pastel-coral-500 hover:bg-pastel-coral-600 text-white rounded-full shadow-cute active:scale-95">
                        Tutup Kasir & Cetak Z-Report
                    </button>
                </div>
            </div>
        </div>

        <!-- 4. VARIANT SELECTOR MODAL -->
        <div x-show="modals.variantSelector" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.outside="modals.variantSelector = false" class="bg-white rounded-4xl shadow-cute-lg max-w-md w-full p-6 text-left border border-slate-100">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-black text-slate-900 text-base" x-text="selectedProductForVariant?.name"></h3>
                        <p class="text-xs text-slate-400">Pilih varian rasa / ukuran yang customer mau:</p>
                    </div>
                    <button @click="modals.variantSelector = false" class="w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
                    <template x-for="variant in selectedProductForVariant?.variants" :key="variant.id">
                        <div
                            @click="variant.stock > 0 ? selectVariant(variant) : null"
                            :class="variant.stock > 0 ? 'hover:border-pastel-mint-400 hover:bg-pastel-mint-50/50 cursor-pointer active:scale-95' : 'opacity-50 grayscale cursor-not-allowed bg-slate-50'"
                            class="p-3.5 border border-slate-100 rounded-2xl flex items-center justify-between transition shadow-xs"
                        >
                            <div>
                                <div class="font-extrabold text-xs text-slate-900" x-text="variant.name"></div>
                                <div class="text-[10px] text-slate-400 font-mono" x-text="variant.sku"></div>
                                <div class="text-[10px] font-bold mt-0.5" :class="variant.stock > 0 ? 'text-pastel-mint-700' : 'text-rose-600'">
                                    Sisa Stok: <span x-text="variant.stock"></span>
                                </div>
                            </div>
                            <div class="text-xs font-black text-slate-900" x-text="formatCurrency(variant.final_price)"></div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- 5. CHECKOUT / PAYMENT MODAL -->
        <div x-show="modals.payment" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.outside="modals.payment = false" class="bg-white rounded-4xl shadow-cute-lg max-w-lg w-full p-6 sm:p-7 text-left flex flex-col max-h-[90vh] border border-slate-100">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="font-black text-slate-900 text-base">Waktunya Bayar Pesanan <i class="fa-solid fa-credit-card text-pastel-mint-600 ml-1"></i></h3>
                        <p class="text-xs text-slate-400">Pilih cara bayar dan masukin nominal uang customer.</p>
                    </div>
                    <button @click="modals.payment = false" class="w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <!-- Grand Total Display Pill Box -->
                <div class="my-3.5 p-4 bg-gradient-to-r from-pastel-mint-50 via-white to-pastel-peach-50 rounded-3xl flex items-center justify-between border border-pastel-mint-200/80 shadow-xs">
                    <span class="text-xs font-black text-slate-600 uppercase tracking-wider">Total Tagihan</span>
                    <span class="text-2xl font-black text-slate-900" x-text="formatCurrency(calculateGrandTotal())"></span>
                </div>

                <!-- Payment Methods 4 Cute Chips -->
                <div class="grid grid-cols-4 gap-2 mb-3.5">
                    <button
                        @click="paymentForm.method = 'cash'; updateCashPaid(calculateGrandTotal()); playAudioFx('pop')"
                        :class="paymentForm.method === 'cash' ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        class="py-2.5 rounded-2xl text-xs flex flex-col items-center justify-center transition gap-1 active:scale-95"
                    >
                        <i class="fa-solid fa-money-bill-wave text-base"></i> Tunai
                    </button>
                    <button
                        @click="paymentForm.method = 'qris'; paymentForm.paid_amount = calculateGrandTotal(); playAudioFx('pop')"
                        :class="paymentForm.method === 'qris' ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        class="py-2.5 rounded-2xl text-xs flex flex-col items-center justify-center transition gap-1 active:scale-95"
                    >
                        <i class="fa-solid fa-qrcode text-base"></i> QRIS
                    </button>
                    <button
                        @click="paymentForm.method = 'debit'; paymentForm.paid_amount = calculateGrandTotal(); playAudioFx('pop')"
                        :class="paymentForm.method === 'debit' ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        class="py-2.5 rounded-2xl text-xs flex flex-col items-center justify-center transition gap-1 active:scale-95"
                    >
                        <i class="fa-solid fa-credit-card text-base"></i> Kartu EDC
                    </button>
                    <button
                        @click="paymentForm.method = 'kasbon'; paymentForm.paid_amount = calculateGrandTotal(); playAudioFx('pop')"
                        :class="paymentForm.method === 'kasbon' ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                        class="py-2.5 rounded-2xl text-xs flex flex-col items-center justify-center transition gap-1 active:scale-95"
                    >
                        <i class="fa-solid fa-book-bookmark text-base"></i> Kasbon
                    </button>
                </div>

                <!-- Method-Specific Input Fields -->
                <div class="flex-1 overflow-y-auto space-y-3 pr-1">
                    <!-- CASH METHOD -->
                    <template x-if="paymentForm.method === 'cash'">
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Uang Tunai Diterima (Rp)</label>
                                <input
                                    type="number"
                                    x-model="paymentForm.paid_amount"
                                    class="w-full text-xl font-black px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500 shadow-xs"
                                >
                            </div>

                            <!-- Quick Cash Rounded Chips (Slang Duit Pas) -->
                            <div class="flex flex-wrap gap-1.5">
                                <button @click="updateCashPaid(calculateGrandTotal()); playAudioFx('pop')" class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-800 rounded-full text-xs font-black border border-slate-200 shadow-xs transition active:scale-90">Duit Pas</button>
                                <button @click="updateCashPaid(20000); playAudioFx('pop')" class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-800 rounded-full text-xs font-bold border border-slate-200 shadow-xs transition active:scale-90">20.000</button>
                                <button @click="updateCashPaid(50000); playAudioFx('pop')" class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-800 rounded-full text-xs font-bold border border-slate-200 shadow-xs transition active:scale-90">50.000</button>
                                <button @click="updateCashPaid(100000); playAudioFx('pop')" class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-800 rounded-full text-xs font-bold border border-slate-200 shadow-xs transition active:scale-90">100.000</button>
                                <button @click="updateCashPaid(200000); playAudioFx('pop')" class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-800 rounded-full text-xs font-bold border border-slate-200 shadow-xs transition active:scale-90">200.000</button>
                                <button @click="updateCashPaid(500000); playAudioFx('pop')" class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-800 rounded-full text-xs font-bold border border-slate-200 shadow-xs transition active:scale-90">500.000</button>
                            </div>

                            <!-- Change Calculation Box -->
                            <div class="p-4 bg-pastel-mint-50 rounded-3xl border border-pastel-mint-200 flex items-center justify-between shadow-xs">
                                <span class="text-xs font-bold text-pastel-mint-950">Kembalian Buat Customer</span>
                                <span class="text-xl font-black text-pastel-mint-800" x-text="formatCurrency(Math.max(0, paymentForm.paid_amount - calculateGrandTotal()))"></span>
                            </div>
                        </div>
                    </template>

                    <!-- QRIS METHOD -->
                    <template x-if="paymentForm.method === 'qris'">
                        <div class="flex flex-col items-center justify-center p-5 bg-[#FAF8F5] rounded-3xl border border-slate-100 text-center">
                            <div class="p-3 bg-white rounded-2xl shadow-cute border border-slate-100 mb-2">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=POSZYA-PAYMENT" alt="QRIS Simulator" class="w-36 h-36">
                            </div>
                            <span class="text-xs font-bold text-slate-800">Scan QRIS Dinamis Toko</span>
                            <span class="text-[10px] text-slate-400 mt-0.5">Dukung BCA, GoPay, OVO, Dana, ShopeePay & Bank Mandiri</span>
                        </div>
                    </template>

                    <!-- EDC / KARTU METHOD -->
                    <template x-if="paymentForm.method === 'debit' || paymentForm.method === 'credit'">
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700">Nomor Trace / Approval EDC</label>
                            <input type="text" x-model="paymentForm.reference" placeholder="e.g. REF-9823412" class="w-full text-xs px-4 py-2.5 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-pastel-mint-100">
                        </div>
                    </template>

                    <!-- KASBON METHOD -->
                    <template x-if="paymentForm.method === 'kasbon'">
                        <div class="p-3.5 bg-pastel-peach-50 rounded-2xl border border-pastel-peach-200 text-xs text-pastel-peach-900 space-y-1">
                            <template x-if="!selectedCustomer">
                                <p class="font-bold text-rose-600"><i class="fa-solid fa-circle-exclamation mr-1"></i> Pilih data member dulu di atas keranjang!</p>
                            </template>
                            <template x-if="selectedCustomer">
                                <div>
                                    <p>Member: <strong x-text="selectedCustomer.name"></strong></p>
                                    <p>Limit Kasbon: <strong x-text="formatCurrency(selectedCustomer.credit_limit)"></strong></p>
                                    <p>Saldo Piutang Saat Ini: <strong x-text="formatCurrency(selectedCustomer.current_credit)"></strong></p>
                                    <p>Sisa Limit Tersedia: <strong x-text="formatCurrency(Math.max(0, selectedCustomer.credit_limit - selectedCustomer.current_credit))"></strong></p>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <div class="pt-4 border-t border-slate-100 mt-3 flex justify-end space-x-2">
                    <button @click="modals.payment = false" class="px-5 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-full">Batal</button>
                    <button
                        @click="executeCheckout()"
                        :disabled="isProcessingCheckout || (paymentForm.method === 'cash' && paymentForm.paid_amount < calculateGrandTotal())"
                        class="px-6 py-2.5 text-xs font-black bg-pastel-mint-500 hover:bg-pastel-mint-600 disabled:opacity-50 text-white rounded-full shadow-cute flex items-center transition active:scale-95"
                    >
                        <i x-show="isProcessingCheckout" class="fa-solid fa-spinner fa-spin mr-2"></i>
                        <span x-text="isProcessingCheckout ? 'Lagi Diproses...' : 'Beres! Cetak Struk'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 6. RECEIPT SUCCESS MODAL (THERMAL PREVIEW) -->
        <div x-show="modals.receipt" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.outside="modals.receipt = false" class="bg-white rounded-4xl shadow-cute-lg max-w-sm w-full p-6 text-left flex flex-col max-h-[90vh] border border-slate-100">
                <div class="text-center pb-3 border-b border-slate-100">
                    <div class="w-12 h-12 bg-pastel-mint-100 text-pastel-mint-700 rounded-full flex items-center justify-center mx-auto text-xl mb-2 shadow-xs">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <h3 class="font-black text-slate-900 text-base">Mantap, Transaksi Beres! <i class="fa-solid fa-circle-check text-pastel-mint-600 ml-1"></i></h3>
                    <p class="text-xs text-slate-400 font-mono mt-0.5" x-text="lastCompletedOrder?.invoice_number"></p>
                </div>

                <!-- Thermal Receipt Paper Preview -->
                <div class="my-3 p-4 bg-[#FAF8F5] border border-slate-200/80 rounded-3xl font-mono text-[11px] text-slate-700 overflow-y-auto max-h-72 space-y-1">
                    <div class="text-center font-bold text-xs" x-text="outlet.name"></div>
                    <div class="text-center text-[10px]" x-text="outlet.address"></div>
                    <div class="border-b border-dashed border-slate-300 my-2"></div>

                    <div class="flex justify-between text-[10px]">
                        <span>No: <span x-text="lastCompletedOrder?.invoice_number"></span></span>
                        <span>Kasir: <span x-text="lastCompletedOrder?.user?.name"></span></span>
                    </div>

                    <div class="border-b border-dashed border-slate-300 my-2"></div>

                    <!-- Items -->
                    <template x-for="item in lastCompletedOrder?.items" :key="item.id">
                        <div>
                            <div class="font-semibold" x-text="item.product?.name + (item.variant ? ' (' + item.variant.name + ')' : '')"></div>
                            <div class="flex justify-between text-[10px] text-slate-500">
                                <span x-text="`${item.qty} x ${formatCurrency(item.unit_price)}`"></span>
                                <span class="font-bold text-slate-800" x-text="formatCurrency(item.total_price)"></span>
                            </div>
                        </div>
                    </template>

                    <div class="border-b border-dashed border-slate-300 my-2"></div>

                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span x-text="formatCurrency(lastCompletedOrder?.subtotal || 0)"></span>
                    </div>
                    <template x-if="lastCompletedOrder?.discount_amount > 0">
                        <div class="flex justify-between text-pastel-mint-800 font-bold">
                            <span>Diskon:</span>
                            <span x-text="'-' + formatCurrency(lastCompletedOrder?.discount_amount || 0)"></span>
                        </div>
                    </template>
                    <template x-if="lastCompletedOrder?.tax_amount > 0">
                        <div class="flex justify-between">
                            <span>PPN:</span>
                            <span x-text="formatCurrency(lastCompletedOrder?.tax_amount || 0)"></span>
                        </div>
                    </template>
                    <div class="flex justify-between font-bold text-xs pt-1 border-t border-slate-200">
                        <span>TOTAL:</span>
                        <span x-text="formatCurrency(lastCompletedOrder?.total || 0)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Diterima:</span>
                        <span x-text="formatCurrency(lastCompletedOrder?.paid_amount || 0)"></span>
                    </div>
                    <div class="flex justify-between font-bold text-pastel-mint-800">
                        <span>Kembali:</span>
                        <span x-text="formatCurrency(lastCompletedOrder?.change_amount || 0)"></span>
                    </div>

                    <div class="border-b border-dashed border-slate-300 my-2"></div>
                    <div class="text-center text-[10px] text-slate-500 whitespace-pre-line" x-text="outlet.receipt_footer"></div>
                </div>

                <!-- Receipt Actions -->
                <div class="space-y-2">
                    <button @click="printReceiptWindow(lastCompletedOrder?.uuid)" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-full text-xs font-black transition flex items-center justify-center gap-2 shadow-cute active:scale-95">
                        <i class="fa-solid fa-print"></i> Cetak Struk Thermal
                    </button>
                    <a :href="'/invoice/' + lastCompletedOrder?.uuid" target="_blank" class="w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full text-xs font-bold transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Nota Digital (Web)
                    </a>
                    <button @click="modals.receipt = false" class="w-full py-2 text-xs font-black text-pastel-mint-800 hover:bg-pastel-mint-50 rounded-full transition flex items-center justify-center gap-1.5">
                        <span>Lanjut Layani Customer Berikutnya</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- 7. PARK ORDER MODAL -->
        <div x-show="modals.park" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.outside="modals.park = false" class="bg-white rounded-4xl shadow-cute-lg max-w-sm w-full p-6 text-left border border-slate-100">
                <h3 class="font-black text-slate-900 text-base mb-1">Hold / Parkir Pesanan</h3>
                <p class="text-xs text-slate-400 mb-4">Simpan antrean keranjang customer ini buat dilanjut nanti.</p>

                <div class="space-y-3">
                    <label class="block text-xs font-bold text-slate-700">Nama Referensi / No. Meja</label>
                    <input type="text" x-model="parkReferenceName" placeholder="e.g. Meja 05 / Kak Ani" class="w-full text-xs px-4 py-2.5 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-pastel-peach-100">
                </div>

                <div class="mt-5 flex justify-end space-x-2">
                    <button @click="modals.park = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-full">Batal</button>
                    <button @click="submitParkOrder()" class="px-5 py-2 text-xs font-bold bg-pastel-peach-500 hover:bg-pastel-peach-600 text-white rounded-full shadow-cute active:scale-95">Simpan Antrean</button>
                </div>
            </div>
        </div>

        <!-- 8. PARKED ORDERS LIST MODAL -->
        <div x-show="modals.parkedList" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.outside="modals.parkedList = false" class="bg-white rounded-4xl shadow-cute-lg max-w-md w-full p-6 text-left flex flex-col max-h-[80vh] border border-slate-100">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="font-black text-slate-900 text-base">Daftar Antrean Terparkir</h3>
                    <button @click="modals.parkedList = false" class="w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto py-3 space-y-2">
                    <template x-if="parkedOrdersList.length === 0">
                        <div class="text-center py-8 text-slate-400 text-xs">Belum ada antrean yang diparkir.</div>
                    </template>

                    <template x-for="p in parkedOrdersList" :key="p.id">
                        <div class="p-3.5 bg-[#FAF8F5] border border-slate-100 rounded-2xl flex items-center justify-between shadow-xs">
                            <div>
                                <span class="font-extrabold text-xs text-slate-900" x-text="p.reference_name"></span>
                                <div class="text-[10px] text-slate-400 mt-0.5" x-text="`${p.cart_data.length} item | Jam ${new Date(p.created_at).toLocaleTimeString()}`"></div>
                            </div>
                            <div class="flex items-center space-x-1.5">
                                <button @click="restoreParkedOrder(p)" class="px-3.5 py-1.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-bold shadow-xs active:scale-95">
                                    Terapkan
                                </button>
                                <button @click="deleteParkedOrder(p.id)" class="w-7 h-7 rounded-full text-slate-400 hover:text-rose-500 hover:bg-rose-50 flex items-center justify-center transition">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- 9. RECENT ORDERS & VOID MODAL -->
        <div x-show="modals.recentOrders" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.outside="modals.recentOrders = false" class="bg-white rounded-4xl shadow-cute-lg max-w-2xl w-full p-6 text-left flex flex-col max-h-[85vh] border border-slate-100">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="font-black text-slate-900 text-base">Riwayat Transaksi Terakhir</h3>
                        <p class="text-xs text-slate-400">Cetak ulang nota struk atau batalkan order dengan PIN supervisor.</p>
                    </div>
                    <button @click="modals.recentOrders = false" class="w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto py-3 space-y-2 pr-1">
                    <template x-for="ord in recentOrdersList" :key="ord.id">
                        <div class="p-3.5 bg-[#FAF8F5] border border-slate-100 rounded-2xl flex items-center justify-between shadow-xs">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <span class="font-mono font-extrabold text-xs text-slate-900" x-text="ord.invoice_number"></span>
                                    <span
                                        :class="ord.payment_status === 'paid' ? 'bg-pastel-mint-100 text-pastel-mint-800' : 'bg-pastel-coral-100 text-pastel-coral-800'"
                                        class="cute-pill text-[9px] uppercase font-bold"
                                        x-text="ord.payment_status"
                                    ></span>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1">
                                    <span x-text="formatCurrency(ord.total)"></span> | <span x-text="ord.payment_method.toUpperCase()"></span> | Kasir: <span x-text="ord.user?.name"></span>
                                </div>
                            </div>

                            <div class="flex items-center space-x-2">
                                <button @click="printReceiptWindow(ord.uuid)" class="w-8 h-8 rounded-full bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 flex items-center justify-center text-xs shadow-xs active:scale-90">
                                    <i class="fa-solid fa-print"></i>
                                </button>
                                <template x-if="ord.payment_status === 'paid'">
                                    <button @click="openVoidModal(ord)" class="px-3 py-1.5 bg-pastel-coral-50 hover:bg-pastel-coral-100 text-pastel-coral-800 border border-pastel-coral-200 rounded-full text-xs font-bold transition shadow-xs active:scale-95">
                                        Void
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- 10. SUPERVISOR PIN VOID MODAL -->
        <div x-show="modals.voidConfirm" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.outside="modals.voidConfirm = false" class="bg-white rounded-4xl shadow-cute-lg max-w-sm w-full p-6 text-left border border-slate-100">
                <div class="flex items-center space-x-3 mb-4 text-pastel-coral-600">
                    <div class="w-12 h-12 rounded-3xl bg-pastel-coral-100 text-pastel-coral-700 flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h3 class="font-black text-slate-900 text-base">Otorisasi Supervisor</h3>
                        <p class="text-xs text-slate-400">Batalin order: <strong class="text-slate-800" x-text="selectedOrderForVoid?.invoice_number"></strong></p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Pembatalan / Void</label>
                        <input type="text" x-model="voidForm.reason" placeholder="e.g. Customer salah pesen / ganti menu" class="w-full text-xs px-4 py-2.5 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-pastel-coral-100">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">6-Digit PIN Supervisor</label>
                        <input type="password" maxlength="6" x-model="voidForm.supervisor_pin" placeholder="******" class="w-full text-center text-xl font-black tracking-widest px-4 py-2.5 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-pastel-coral-100">
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-2">
                    <button @click="modals.voidConfirm = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-full">Batal</button>
                    <button @click="submitVoidOrder()" class="px-5 py-2 text-xs font-bold bg-pastel-coral-500 hover:bg-pastel-coral-600 text-white rounded-full shadow-cute active:scale-95">
                        Konfirmasi Void
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- Alpine.js POS State Engine & Cute Interactive Audio FX -->
    <script>
        function posTerminal(initial) {
            return {
                outlet: initial.outlet,
                shift: initial.activeShift,
                categories: initial.categories,
                products: initial.products,
                customers: initial.customers,
                promotions: initial.promotions,
                csrf: initial.csrf,

                search: '',
                selectedCategory: null,
                selectedCustomerId: '',
                selectedCustomer: null,

                cart: [],
                promoCode: '',
                selectedPromoId: null,
                promoFilter: 'all',
                redeemLoyalty: false,
                parkedCount: 0,
                soundEnabled: true,

                modals: {
                    openShift: !initial.activeShift,
                    closeShift: false,
                    cashTransaction: false,
                    variantSelector: false,
                    payment: false,
                    receipt: false,
                    park: false,
                    parkedList: false,
                    recentOrders: false,
                    voidConfirm: false,
                },

                openShiftForm: { start_cash: 500000, notes: '' },
                closeShiftForm: { end_cash_actual: '', notes: '' },
                cashTrxForm: { type: 'paid_in', amount: '', reason: '' },
                paymentForm: { method: 'cash', paid_amount: 0, reference: '' },
                voidForm: { supervisor_pin: '', reason: '' },

                selectedProductForVariant: null,
                selectedOrderForVoid: null,
                lastCompletedOrder: null,
                parkReferenceName: '',
                parkedOrdersList: [],
                recentOrdersList: [],
                isProcessingCheckout: false,

                init() {
                    this.fetchParkedOrders();
                    window.addEventListener('focus', () => this.refreshProducts());
                },

                async refreshProducts() {
                    try {
                        const res = await fetch('/pos/products', { headers: { 'Accept': 'application/json' } });
                        const data = await res.json();
                        if (res.ok && data.products) {
                            this.products = data.products;
                        }
                        if (res.ok && Array.isArray(data.promotions)) {
                            this.promotions = data.promotions;
                        }
                    } catch (e) {}
                },

                // Immersive Web Audio API Synth FX (Zero External Assets Needed!)
                playAudioFx(type) {
                    if (!this.soundEnabled) return;
                    try {
                        const AudioCtx = window.AudioContext || window.webkitAudioContext;
                        if (!AudioCtx) return;
                        const ctx = new AudioCtx();

                        if (type === 'pop') {
                            const osc = ctx.createOscillator();
                            const gain = ctx.createGain();
                            osc.connect(gain);
                            gain.connect(ctx.destination);
                            osc.type = 'triangle';
                            osc.frequency.setValueAtTime(550, ctx.currentTime);
                            gain.gain.setValueAtTime(0.12, ctx.currentTime);
                            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.08);
                            osc.start();
                            osc.stop(ctx.currentTime + 0.08);
                        } else if (type === 'beep') {
                            const osc = ctx.createOscillator();
                            const gain = ctx.createGain();
                            osc.connect(gain);
                            gain.connect(ctx.destination);
                            osc.type = 'sine';
                            osc.frequency.setValueAtTime(950, ctx.currentTime);
                            gain.gain.setValueAtTime(0.1, ctx.currentTime);
                            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.1);
                            osc.start();
                            osc.stop(ctx.currentTime + 0.1);
                        } else if (type === 'success') {
                            // Upbeat 4-note celebration chime
                            [523.25, 659.25, 783.99, 1046.50].forEach((freq, idx) => {
                                const note = ctx.createOscillator();
                                const noteGain = ctx.createGain();
                                note.connect(noteGain);
                                noteGain.connect(ctx.destination);
                                note.frequency.value = freq;
                                noteGain.gain.setValueAtTime(0.08, ctx.currentTime + idx * 0.08);
                                noteGain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + idx * 0.08 + 0.25);
                                note.start(ctx.currentTime + idx * 0.08);
                                note.stop(ctx.currentTime + idx * 0.08 + 0.25);
                            });
                        } else if (type === 'warn') {
                            const osc = ctx.createOscillator();
                            const gain = ctx.createGain();
                            osc.connect(gain);
                            gain.connect(ctx.destination);
                            osc.type = 'sawtooth';
                            osc.frequency.setValueAtTime(260, ctx.currentTime);
                            gain.gain.setValueAtTime(0.08, ctx.currentTime);
                            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.15);
                            osc.start();
                            osc.stop(ctx.currentTime + 0.15);
                        }
                    } catch(e) {}
                },

                get filteredProducts() {
                    let list = this.products;
                    if (this.selectedCategory) {
                        list = list.filter(p => p.category_id === this.selectedCategory);
                    }
                    if (this.search.trim()) {
                        const q = this.search.toLowerCase().trim();
                        list = list.filter(p =>
                            p.name.toLowerCase().includes(q) ||
                            (p.sku && p.sku.toLowerCase().includes(q)) ||
                            (p.barcode && p.barcode.toLowerCase().includes(q))
                        );
                    }
                    return list;
                },

                // FontAwesome Category Icons (NO EMOJI)
                getCategoryIcon(catName) {
                    const n = (catName || '').toLowerCase();
                    if (n.includes('minum') || n.includes('beverage') || n.includes('kopi') || n.includes('coffee') || n.includes('tea')) return 'fa-mug-hot';
                    if (n.includes('makan') || n.includes('main') || n.includes('dish') || n.includes('nasi')) return 'fa-bowl-rice';
                    if (n.includes('snack') || n.includes('roti') || n.includes('cake') || n.includes('dessert') || n.includes('pastry')) return 'fa-cookie-bite';
                    if (n.includes('pizza') || n.includes('pasta') || n.includes('burger')) return 'fa-pizza-slice';
                    if (n.includes('mie') || n.includes('noodle') || n.includes('ramen')) return 'fa-bowl-food';
                    return 'fa-utensils';
                },

                // FontAwesome Product Icons (NO EMOJI)
                getProductIcon(prodName, catId) {
                    const n = (prodName || '').toLowerCase();
                    if (n.includes('latte') || n.includes('cappuccino') || n.includes('americano') || n.includes('espresso')) return 'fa-mug-saucer';
                    if (n.includes('tea') || n.includes('matcha') || n.includes('boba')) return 'fa-glass-water';
                    if (n.includes('croissant') || n.includes('pastry')) return 'fa-bread-slice';
                    if (n.includes('sandwich') || n.includes('toast')) return 'fa-bread-slice';
                    if (n.includes('cake') || n.includes('brownie')) return 'fa-cake-candles';
                    if (n.includes('rice') || n.includes('nasi') || n.includes('curry')) return 'fa-bowl-rice';
                    if (n.includes('pasta') || n.includes('spaghetti')) return 'fa-bowl-food';
                    if (n.includes('pizza')) return 'fa-pizza-slice';
                    if (n.includes('burger')) return 'fa-burger';
                    return 'fa-bag-shopping';
                },

                handleGlobalKeydown(e) {
                    if (e.key === 'F1') {
                        e.preventDefault();
                        this.$refs.searchInput.focus();
                    } else if (e.key === 'F4') {
                        e.preventDefault();
                        if (this.cart.length > 0) this.parkActiveOrder();
                    } else if (e.key === 'F7') {
                        e.preventDefault();
                        this.openParkedList();
                    } else if (e.key === 'F9') {
                        e.preventDefault();
                        if (this.cart.length > 0 && this.shift) this.openPaymentModal();
                    } else if (e.key === 'Escape') {
                        for (let k in this.modals) this.modals[k] = false;
                    }
                },

                handleBarcodeOrSearch() {
                    const q = this.search.trim();
                    if (!q) return;

                    const matched = this.products.find(p => p.barcode === q || p.sku === q);
                    if (matched) {
                        this.playAudioFx('beep');
                        this.handleProductClick(matched);
                        this.search = '';
                    }
                },

                handleProductClick(product) {
                    if (!this.shift) {
                        this.playAudioFx('warn');
                        this.modals.openShift = true;
                        return;
                    }

                    if (Number(product.total_stock) <= 0) {
                        this.playAudioFx('warn');
                        alert('Stok untuk ' + product.name + ' sedang habis!');
                        return;
                    }

                    if (product.has_variant && product.variants.length > 0) {
                        this.selectedProductForVariant = product;
                        this.modals.variantSelector = true;
                    } else {
                        this.addToCart(product, null);
                    }
                },

                selectVariant(variant) {
                    this.addToCart(this.selectedProductForVariant, variant);
                    this.modals.variantSelector = false;
                },

                addToCart(product, variant = null) {
                    const available = variant ? Number(variant.stock) : Number(product.stock);
                    if (available <= 0) {
                        this.playAudioFx('warn');
                        alert('Stok untuk ' + product.name + (variant ? ' (' + variant.name + ')' : '') + ' sedang habis!');
                        return;
                    }

                    const existingIndex = this.cart.findIndex(i =>
                        i.product_id === product.id && i.variant_id === (variant ? variant.id : null)
                    );

                    if (existingIndex > -1) {
                        if (Number(this.cart[existingIndex].qty) >= available) {
                            this.playAudioFx('warn');
                            alert('Jumlah melebihi stok tersedia (' + available + ')!');
                            return;
                        }
                        this.playAudioFx('pop');
                        this.cart[existingIndex].qty = Number(this.cart[existingIndex].qty) + 1;
                    } else {
                        this.playAudioFx('pop');
                        const unitPrice = variant ? variant.final_price : product.selling_price;
                        this.cart.push({
                            product_id: product.id,
                            variant_id: variant ? variant.id : null,
                            name: product.name,
                            variant_name: variant ? variant.name : null,
                            unit_price: unitPrice,
                            qty: 1,
                            cogs: variant ? variant.cogs : product.cogs,
                            discount_amount: 0,
                            notes: '',
                        });
                    }
                },

                getMaxStock(item) {
                    const prod = this.products.find(p => p.id === item.product_id);
                    if (!prod) return null;
                    if (item.variant_id && prod.variants) {
                        const v = prod.variants.find(vr => vr.id === item.variant_id);
                        return v ? Number(v.stock) : null;
                    }
                    return Number(prod.stock);
                },

                sanitizeQty(idx) {
                    let qty = parseInt(this.cart[idx].qty, 10);
                    if (isNaN(qty) || qty < 1) {
                        qty = 1;
                    }
                    const max = this.getMaxStock(this.cart[idx]);
                    if (max !== null && max <= 0) {
                        this.playAudioFx('warn');
                        alert('Stok untuk ' + this.cart[idx].name + ' sedang habis!');
                        this.removeFromCart(idx);
                        return;
                    }
                    if (max !== null && qty > max) {
                        qty = max;
                        this.playAudioFx('warn');
                        alert('Jumlah ' + this.cart[idx].name + ' dibatasi sesuai stok tersedia (' + max + ')!');
                    }
                    this.cart[idx].qty = qty;
                },

                increaseQty(idx) {
                    const max = this.getMaxStock(this.cart[idx]);
                    if (max !== null && Number(this.cart[idx].qty) >= max) {
                        this.playAudioFx('warn');
                        alert('Jumlah melebihi stok tersedia (' + max + ')!');
                        return;
                    }
                    this.playAudioFx('pop');
                    this.cart[idx].qty = Number(this.cart[idx].qty) + 1;
                },

                decreaseQty(idx) {
                    this.playAudioFx('pop');
                    if (this.cart[idx].qty > 1) {
                        this.cart[idx].qty -= 1;
                    } else {
                        this.removeFromCart(idx);
                    }
                },

                removeFromCart(idx) {
                    this.cart.splice(idx, 1);
                },

                clearCart() {
                    this.cart = [];
                    this.promoCode = '';
                    this.selectedPromoId = null;
                    this.redeemLoyalty = false;
                },

                handleCustomerChange() {
                    if (!this.selectedCustomerId) {
                        this.selectedCustomer = null;
                        this.redeemLoyalty = false;
                        return;
                    }
                    this.selectedCustomer = this.customers.find(c => c.id == this.selectedCustomerId) || null;
                },

                calculateSubtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.unit_price * item.qty), 0);
                },

                getOutletNowParts() {
                    const now = new Date();
                    const today = new Intl.DateTimeFormat('en-CA', {
                        timeZone: 'Asia/Makassar',
                        year: 'numeric',
                        month: '2-digit',
                        day: '2-digit',
                    }).format(now);
                    const time = new Intl.DateTimeFormat('en-GB', {
                        timeZone: 'Asia/Makassar',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false,
                    }).format(now);
                    return { today, time };
                },

                isPromoCurrentlyValid(promo) {
                    if (!promo || !promo.is_active) return false;
                    const { today, time } = this.getOutletNowParts();

                    if (promo.start_date) {
                        const startDate = String(promo.start_date).slice(0, 10);
                        if (today < startDate) return false;
                    }
                    if (promo.end_date) {
                        const endDate = String(promo.end_date).slice(0, 10);
                        if (today > endDate) return false;
                    }
                    if (promo.start_time && time < String(promo.start_time)) return false;
                    if (promo.end_time && time > String(promo.end_time)) return false;

                    return true;
                },

                get availablePromotions() {
                    return (this.promotions || []).filter(p => this.isPromoCurrentlyValid(p));
                },

                get eligiblePromotionsCount() {
                    return this.availablePromotions.filter(p => this.isPromoEligibleForCart(p)).length;
                },

                get filteredPromotions() {
                    if (this.promoFilter === 'eligible') {
                        return this.availablePromotions.filter(p => this.isPromoEligibleForCart(p));
                    }
                    return this.availablePromotions;
                },

                get matchedPromo() {
                    if (this.selectedPromoId) {
                        const byId = this.availablePromotions.find(p => Number(p.id) === Number(this.selectedPromoId));
                        if (byId) return byId;
                    }
                    const code = (this.promoCode || '').trim().toUpperCase();
                    if (!code) return null;
                    return this.availablePromotions.find(p => p.code && String(p.code).trim().toUpperCase() === code) || null;
                },

                estimatePromoDiscount(promo) {
                    const subtotal = this.calculateSubtotal();
                    if (!promo || !this.isPromoCurrentlyValid(promo)) return 0;
                    if (subtotal <= 0 || subtotal < Number(promo.min_purchase || 0)) return 0;

                    let discount = 0;
                    if (promo.type === 'discount_percent' || promo.type === 'happy_hour') {
                        discount = Math.round(((subtotal * Number(promo.discount_value || 0)) / 100) * 100) / 100;
                        if (promo.max_discount) {
                            discount = Math.min(discount, Number(promo.max_discount));
                        }
                    } else if (promo.type === 'discount_fixed') {
                        discount = Math.min(subtotal, Number(promo.discount_value || 0));
                    } else if (promo.type === 'buy_x_get_y' && Number(promo.buy_qty) > 0 && Number(promo.free_qty) > 0) {
                        const totalQty = this.cart.reduce((sum, item) => sum + Number(item.qty), 0);
                        if (totalQty >= (Number(promo.buy_qty) + Number(promo.free_qty)) && this.cart.length > 0) {
                            const cheapestPrice = Math.min(...this.cart.map(item => Number(item.unit_price)));
                            discount = Math.round(Math.min(subtotal, cheapestPrice * Number(promo.free_qty)) * 100) / 100;
                        }
                    }
                    return discount;
                },

                isPromoEligibleForCart(promo) {
                    return this.estimatePromoDiscount(promo) > 0;
                },

                promoRequirementHint(promo) {
                    const minPurchase = Number(promo?.min_purchase || 0);
                    if (this.calculateSubtotal() < minPurchase) {
                        return 'Min. belanja ' + this.formatCurrency(minPurchase);
                    }
                    if (promo?.type === 'buy_x_get_y') {
                        const needed = Number(promo.buy_qty || 0) + Number(promo.free_qty || 0);
                        return 'Minimal ' + needed + ' item di keranjang';
                    }
                    return 'Tambahkan item ke keranjang dulu';
                },

                formatPromoOption(promo) {
                    let benefit = '';
                    if (promo.type === 'discount_percent' || promo.type === 'happy_hour') {
                        benefit = 'Diskon ' + Number(promo.discount_value) + '%';
                    } else if (promo.type === 'discount_fixed') {
                        benefit = 'Potongan ' + this.formatCurrency(promo.discount_value);
                    } else if (promo.type === 'buy_x_get_y') {
                        benefit = 'Beli ' + promo.buy_qty + ' Gratis ' + promo.free_qty;
                    }

                    const codePrefix = promo.code ? promo.code + ' — ' : '[Otomatis] ';
                    const minPurchase = Number(promo.min_purchase || 0);
                    const minText = minPurchase > 0 ? ' · Min. ' + this.formatCurrency(minPurchase) : '';
                    const statusText = this.isPromoEligibleForCart(promo) ? ' [Siap Pakai]' : '';
                    return `${codePrefix}${promo.name} (${benefit}${minText})${statusText}`;
                },

                selectPromoById(promoId) {
                    const id = promoId ? Number(promoId) : null;
                    if (!id) {
                        this.clearPromo();
                        return;
                    }
                    const promo = this.availablePromotions.find(p => Number(p.id) === id);
                    if (!promo) {
                        this.clearPromo();
                        return;
                    }
                    this.selectedPromoId = Number(promo.id);
                    this.promoCode = promo.code ? String(promo.code).trim().toUpperCase() : '';
                    this.playAudioFx('pop');
                },

                syncPromoFromInput() {
                    const code = (this.promoCode || '').trim().toUpperCase();
                    if (!code) {
                        this.selectedPromoId = null;
                        return;
                    }
                    const match = this.availablePromotions.find(p => p.code && String(p.code).trim().toUpperCase() === code);
                    this.selectedPromoId = match ? Number(match.id) : null;
                },

                clearPromo() {
                    this.promoCode = '';
                    this.selectedPromoId = null;
                },

                calculateDiscount() {
                    const promo = this.matchedPromo;
                    if (!promo) return 0;
                    return this.estimatePromoDiscount(promo);
                },

                calculateLoyaltyDiscount() {
                    if (!this.redeemLoyalty || !this.selectedCustomer || !this.selectedCustomer.loyalty_points) return 0;
                    const subtotal = this.calculateSubtotal() - this.calculateDiscount();
                    const pointValue = this.selectedCustomer.loyalty_points * 100;
                    return Math.min(subtotal, pointValue);
                },

                calculateTaxableAmount() {
                    return Math.max(0, this.calculateSubtotal() - this.calculateDiscount() - this.calculateLoyaltyDiscount());
                },

                calculateServiceCharge() {
                    if (Number(this.outlet.service_charge_percentage || 0) <= 0) return 0;
                    return Math.round(((this.calculateTaxableAmount() * Number(this.outlet.service_charge_percentage)) / 100) * 100) / 100;
                },

                calculateTax() {
                    const taxPct = Number(this.outlet.tax_percentage || 0);
                    if (taxPct <= 0) return 0;
                    const taxable = this.calculateTaxableAmount();
                    if (this.outlet.is_tax_inclusive) {
                        return Math.round((taxable - (taxable / (1 + (taxPct / 100)))) * 100) / 100;
                    }
                    return Math.round(((taxable * taxPct) / 100) * 100) / 100;
                },

                calculateGrandTotal() {
                    const taxable = this.calculateTaxableAmount();
                    const service = this.calculateServiceCharge();
                    const tax = this.outlet.is_tax_inclusive ? 0 : this.calculateTax();
                    return Math.round(taxable + service + tax);
                },

                applyPromo() {
                    this.promoCode = (this.promoCode || '').trim().toUpperCase();
                    if (!this.promoCode && !this.selectedPromoId) {
                        this.playAudioFx('warn');
                        alert('Pilih promo dari daftar atau ketik kode voucher terlebih dahulu.');
                        return;
                    }

                    const promo = this.matchedPromo;
                    if (!promo) {
                        this.playAudioFx('warn');
                        alert('Kode voucher tidak ditemukan, sudah berakhir, atau tidak berlaku di jam ini.');
                        return;
                    }

                    const disc = this.calculateDiscount();
                    if (disc > 0) {
                        this.playAudioFx('pop');
                        alert('Mantap! Promo ' + (promo.code || promo.name) + ' berhasil dipasang!');
                    } else {
                        this.playAudioFx('warn');
                        alert('Promo ' + (promo.code || promo.name) + ' belum bisa digunakan: ' + this.promoRequirementHint(promo));
                    }
                },

                openPaymentModal() {
                    for (let i = 0; i < this.cart.length; i++) {
                        const item = this.cart[i];
                        const max = this.getMaxStock(item);
                        if (max !== null && (max <= 0 || Number(item.qty) > max)) {
                            this.playAudioFx('warn');
                            alert('Stok ' + item.name + ' tidak mencukupi (Tersedia: ' + Math.max(0, max) + ').');
                            this.sanitizeQty(i);
                            return;
                        }
                    }

                    const hasTypedOrSelectedPromo = Boolean((this.promoCode || '').trim() || this.selectedPromoId);
                    if (hasTypedOrSelectedPromo) {
                        const promo = this.matchedPromo;
                        if (!promo) {
                            this.playAudioFx('warn');
                            alert('Kode voucher tidak berlaku atau sudah kedaluwarsa. Hapus atau ganti promo terlebih dahulu.');
                            return;
                        }
                        if (this.calculateDiscount() <= 0) {
                            this.playAudioFx('warn');
                            alert('Promo ' + (promo.code || promo.name) + ' belum memenuhi syarat (' + this.promoRequirementHint(promo) + '). Tambah pesanan atau klik Lepas promo dulu.');
                            return;
                        }
                    }

                    this.paymentForm.paid_amount = this.calculateGrandTotal();
                    this.modals.payment = true;
                },

                updateCashPaid(amount) {
                    this.paymentForm.paid_amount = amount;
                },

                async executeCheckout() {
                    this.isProcessingCheckout = true;
                    try {
                        const payload = {
                            items: this.cart,
                            customer_id: this.selectedCustomerId || null,
                            promo_id: this.matchedPromo ? this.matchedPromo.id : null,
                            promo_code: this.matchedPromo ? (this.matchedPromo.code || null) : ((this.promoCode || '').trim() || null),
                            loyalty_points_redeemed: this.redeemLoyalty ? this.selectedCustomer?.loyalty_points : 0,
                            payment_method: this.paymentForm.method,
                            paid_amount: this.paymentForm.paid_amount,
                            payment_reference: this.paymentForm.reference,
                        };

                        const res = await fetch('/pos/checkout', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrf,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(payload),
                        });

                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message || 'Gagal memproses transaksi.');

                        this.playAudioFx('success');
                        this.lastCompletedOrder = data.order;
                        this.modals.payment = false;
                        this.modals.receipt = true;
                        this.clearCart();
                        this.refreshProducts();
                    } catch (e) {
                        this.playAudioFx('warn');
                        alert(e.message);
                    } finally {
                        this.isProcessingCheckout = false;
                    }
                },

                printReceiptWindow(uuid) {
                    if (!uuid) return;
                    window.open('/invoice/' + uuid + '/print', '_blank', 'width=350,height=600');
                },

                async submitOpenShift() {
                    try {
                        const res = await fetch('/pos/start-shift', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrf,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(this.openShiftForm),
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message);

                        this.playAudioFx('success');
                        this.shift = data.shift;
                        this.modals.openShift = false;
                        alert('Shift kasir berhasil dibuka! Selamat jualan cuan!');
                    } catch (e) {
                        this.playAudioFx('warn');
                        alert(e.message);
                    }
                },

                async submitCloseShift() {
                    try {
                        const res = await fetch('/pos/close-shift', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrf,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(this.closeShiftForm),
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message);

                        this.playAudioFx('success');
                        this.shift = null;
                        this.modals.closeShift = false;
                        alert('Shift ditutup! Selisih kas (variance): ' + this.formatCurrency(data.z_report.variance));
                        window.open('/shifts/' + data.z_report.shift_id + '/z-report', '_blank', 'width=400,height=650');
                    } catch (e) {
                        this.playAudioFx('warn');
                        alert(e.message);
                    }
                },

                async submitCashTransaction() {
                    try {
                        const res = await fetch('/pos/cash-transaction', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrf,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(this.cashTrxForm),
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message);

                        this.playAudioFx('pop');
                        alert(data.message);
                        this.modals.cashTransaction = false;
                        this.cashTrxForm.amount = '';
                        this.cashTrxForm.reason = '';
                    } catch (e) {
                        this.playAudioFx('warn');
                        alert(e.message);
                    }
                },

                parkActiveOrder() {
                    this.parkReferenceName = 'Antrean #' + (this.parkedCount + 1);
                    this.modals.park = true;
                },

                async submitParkOrder() {
                    try {
                        const res = await fetch('/pos/park', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrf,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                reference_name: this.parkReferenceName,
                                cart_data: this.cart,
                                customer_id: this.selectedCustomerId || null,
                            }),
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message);

                        this.playAudioFx('pop');
                        this.clearCart();
                        this.modals.park = false;
                        this.fetchParkedOrders();
                        alert('Pesanan customer berhasil di-hold!');
                    } catch (e) {
                        this.playAudioFx('warn');
                        alert(e.message);
                    }
                },

                async fetchParkedOrders() {
                    try {
                        const res = await fetch('/pos/parked', { headers: { 'Accept': 'application/json' } });
                        const data = await res.json();
                        this.parkedOrdersList = data.data || [];
                        this.parkedCount = this.parkedOrdersList.length;
                    } catch (e) {}
                },

                openParkedList() {
                    this.fetchParkedOrders();
                    this.modals.parkedList = true;
                },

                async restoreParkedOrder(parked) {
                    this.cart = parked.cart_data;
                    this.selectedCustomerId = parked.customer_id || '';
                    this.handleCustomerChange();
                    await this.deleteParkedOrder(parked.id);
                    this.modals.parkedList = false;
                    this.playAudioFx('pop');
                },

                async deleteParkedOrder(id) {
                    try {
                        await fetch('/pos/parked/' + id, {
                            method: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': this.csrf, 'Accept': 'application/json' },
                        });
                        this.fetchParkedOrders();
                    } catch (e) {}
                },

                async openRecentOrders() {
                    try {
                        const res = await fetch('/pos/recent-orders', { headers: { 'Accept': 'application/json' } });
                        const data = await res.json();
                        this.recentOrdersList = data.data || [];
                        this.modals.recentOrders = true;
                    } catch (e) {}
                },

                openVoidModal(order) {
                    this.selectedOrderForVoid = order;
                    this.voidForm.supervisor_pin = '';
                    this.voidForm.reason = '';
                    this.modals.recentOrders = false;
                    this.modals.voidConfirm = true;
                },

                async submitVoidOrder() {
                    try {
                        const res = await fetch('/pos/void', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrf,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                order_id: this.selectedOrderForVoid.id,
                                supervisor_pin: this.voidForm.supervisor_pin,
                                reason: this.voidForm.reason,
                            }),
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message);

                        this.playAudioFx('warn');
                        this.modals.voidConfirm = false;
                        this.refreshProducts();
                        alert(data.message);
                    } catch (e) {
                        this.playAudioFx('warn');
                        alert(e.message);
                    }
                },

                resetFilters() {
                    this.search = '';
                    this.selectedCategory = null;
                },

                formatCurrency(num) {
                    return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
                }
            };
        }
    </script>
</x-app-layout>
