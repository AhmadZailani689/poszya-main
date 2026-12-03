<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Pantau Cuan & Performa Toko
                    </h2>
                    <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-900 text-[10px] font-black border border-pastel-mint-200">
                        <i class="fa-solid fa-circle-dot text-[7px] text-pastel-mint-600 animate-pulse mr-1"></i> LIVE
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Cek rekap omzet, laba bersih HPP, dan performa tim kasir secara real-time biar bisnis makin cuan.</p>
            </div>
            @role('cashier')
                <div class="flex items-center gap-2">
                    <a href="{{ route('pos.terminal') }}" class="px-5 py-2.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 active:scale-95 flex items-center gap-2">
                        <i class="fa-solid fa-cash-register text-xs"></i>
                        <span>Gas Buka Meja Kasir</span>
                    </a>
                </div>
            @endrole
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Cute Greeting & Outlet Hero Banner (NO EMOJI - FONTAWESOME) -->
        <div class="cute-card p-6 bg-gradient-to-r from-pastel-peach-50 via-white to-pastel-mint-50/50 border border-pastel-peach-100/60 relative overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 relative z-10">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full overflow-hidden shadow-cute shrink-0">
                        <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center scale-105">
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base sm:text-lg font-black text-slate-900">
                                Semangat Cuan Hari Ini, {{ Auth::user()->name }}!
                            </h3>
                            <span class="cute-pill bg-white/80 text-slate-700 border border-slate-200 text-[10px] font-bold">
                                <i class="fa-solid fa-store text-[9px] text-pastel-mint-600 mr-1"></i>
                                {{ $outlet->name }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            Toko lagi beroperasi lancar. Pantau menu yang laris manis dan jangan sampai stok menipis ya!
                        </p>
                    </div>
                </div>

                <!-- Segmented Date Filter Tabs (Tactile & Immersive) -->
                <div class="inline-flex p-1 bg-white/80 backdrop-blur-sm rounded-full border border-slate-200/80 shadow-xs text-xs font-bold self-start md:self-auto">
                    <button class="px-4 py-1.5 rounded-full bg-slate-900 text-white shadow-xs active:scale-95 transition">Hari Ini</button>
                    <button class="px-4 py-1.5 rounded-full text-slate-600 hover:text-slate-900 transition active:scale-95">7 Hari</button>
                    <button class="px-4 py-1.5 rounded-full text-slate-600 hover:text-slate-900 transition active:scale-95">Bulan Ini</button>
                </div>
            </div>
        </div>

        <!-- 5 Cute Pastel Metric Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- 1. Omset Masuk Hari Ini (Mint Pastel Card) -->
            <div class="cute-card p-5 bg-pastel-mint-50/70 border-pastel-mint-100 hover:border-pastel-mint-200 transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-black uppercase tracking-wider text-pastel-mint-900">Omzet Masuk Hari Ini</span>
                    <div class="w-8 h-8 rounded-2xl bg-pastel-mint-200 text-pastel-mint-800 flex items-center justify-center text-xs font-bold shadow-xs">
                        <i class="fa-solid fa-rupiah-sign"></i>
                    </div>
                </div>
                <div>
                    <div class="text-2xl font-black text-slate-900 tracking-tight">
                        Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                    </div>
                    <div class="flex items-center gap-1.5 mt-2">
                        <span class="cute-pill bg-white text-pastel-mint-900 text-[10px] font-black border border-pastel-mint-200">
                            <i class="fa-solid fa-circle-check text-[8px] text-pastel-mint-600 mr-1"></i>
                            {{ $todayOrderCount }} Transaksi Sukses
                        </span>
                    </div>
                </div>
            </div>

            <!-- 2. Laba Bersih Margin HPP (Peach Pastel Card) -->
            <div class="cute-card p-5 bg-pastel-peach-50/70 border-pastel-peach-100 hover:border-pastel-peach-200 transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-black uppercase tracking-wider text-pastel-peach-900">Laba Kotor (Margin HPP)</span>
                    <div class="w-8 h-8 rounded-2xl bg-pastel-peach-200 text-pastel-peach-800 flex items-center justify-center text-xs font-bold shadow-xs">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>
                <div>
                    <div class="text-2xl font-black text-pastel-peach-950 tracking-tight">
                        Rp {{ number_format($todayGrossProfit, 0, ',', '.') }}
                    </div>
                    <div class="flex items-center gap-1.5 mt-2">
                        <span class="cute-pill bg-white text-pastel-peach-900 text-[10px] font-black border border-pastel-peach-200">
                            Profit Bersih Modal
                        </span>
                    </div>
                </div>
            </div>

            <!-- 3. Total Omzet Bulan Ini (Butter / Cream Card) -->
            <div class="cute-card p-5 bg-pastel-butter-50/80 border-pastel-butter-100 hover:border-pastel-butter-200 transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-black uppercase tracking-wider text-pastel-butter-900">Total Omzet Bulan Ini</span>
                    <div class="w-8 h-8 rounded-2xl bg-pastel-butter-200 text-pastel-butter-800 flex items-center justify-center text-xs font-bold shadow-xs">
                        <i class="fa-solid fa-calendar"></i>
                    </div>
                </div>
                <div>
                    <div class="text-2xl font-black text-slate-900 tracking-tight">
                        Rp {{ number_format($monthRevenue, 0, ',', '.') }}
                    </div>
                    <div class="flex items-center gap-1.5 mt-2">
                        <span class="cute-pill bg-white text-pastel-butter-900 text-[10px] font-black border border-pastel-butter-200">
                            {{ now()->translatedFormat('F Y') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- 4. Laci Kasir Toko (Sky Blue Card) -->
            <div class="cute-card p-5 bg-pastel-sky-50/70 border-pastel-sky-100 hover:border-pastel-sky-200 transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-black uppercase tracking-wider text-pastel-sky-900">Status Laci Kasir</span>
                    <div class="w-8 h-8 rounded-2xl bg-pastel-sky-200 text-pastel-sky-800 flex items-center justify-center text-xs font-bold shadow-xs">
                        <i class="fa-solid fa-user-clock"></i>
                    </div>
                </div>
                <div>
                    @if ($activeShift)
                        <div class="text-sm font-black text-slate-900 flex items-center gap-1.5 truncate">
                            <span class="w-2 h-2 rounded-full bg-pastel-mint-500 animate-pulse"></span>
                            {{ $activeShift->user->name }}
                        </div>
                        <div class="text-[11px] text-pastel-sky-900 mt-2 font-bold">
                            Modal Awal: Rp {{ number_format($activeShift->start_cash, 0, ',', '.') }}
                        </div>
                    @else
                        <div class="text-sm font-bold text-slate-400">Kasir Tutup</div>
                        <div class="text-[11px] text-slate-400 mt-2 font-medium">Laci kasir belum dibuka</div>
                    @endif
                </div>
            </div>

            <!-- 5. Stok Kritis (Coral / Rose Card) -->
            <div class="cute-card p-5 bg-pastel-coral-50/70 border-pastel-coral-100 hover:border-pastel-coral-200 transition-all">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-black uppercase tracking-wider text-pastel-coral-900">Waduh, Stok Mau Habis!</span>
                    <div class="w-8 h-8 rounded-2xl bg-pastel-coral-200 text-pastel-coral-800 flex items-center justify-center text-xs font-bold shadow-xs">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                </div>
                <div>
                    <div class="text-2xl font-black {{ $lowStockCount > 0 ? 'text-pastel-coral-800' : 'text-slate-900' }} tracking-tight">
                        {{ $lowStockCount }} <span class="text-xs font-bold text-slate-500">Item</span>
                    </div>
                    <div class="mt-2">
                        <a href="{{ route('inventory.index', ['low_stock' => 1]) }}" class="cute-pill bg-white text-pastel-coral-800 hover:bg-pastel-coral-100 text-[10px] font-black border border-pastel-coral-200 transition">
                            Cek Item Segera &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Columns: 7 Days Sales Trend & Payment Method Breakdown -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- 7 Days Sales Trend Chart Card (2 Cols) -->
            <div class="lg:col-span-2 cute-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h4 class="font-black text-base text-slate-900">Grafik Cuan 7 Hari Terakhir</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Pantau lonjakan omzet harian seluruh transaksi lunas.</p>
                    </div>
                    <div class="w-8 h-8 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-chart-simple"></i>
                    </div>
                </div>

                <!-- Cute Minimalist Bar Visual -->
                @php
                    $maxRev = collect($salesTrend)->max('revenue') ?: 1;
                @endphp
                <div class="flex items-end justify-between gap-3 pt-6 pb-2 h-48 border-b border-slate-100">
                    @foreach ($salesTrend as $day)
                        @php
                            $heightPercent = max(8, round(($day['revenue'] / $maxRev) * 100));
                        @endphp
                        <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                            <!-- Tooltip on hover -->
                            <div class="opacity-0 group-hover:opacity-100 transition-opacity text-[10px] font-black bg-slate-900 text-white px-2 py-1 rounded-full whitespace-nowrap shadow-cute pointer-events-none mb-1">
                                Rp {{ number_format($day['revenue'], 0, ',', '.') }}
                            </div>
                            <!-- Cute Rounded Bar -->
                            <div class="w-full max-w-[42px] rounded-2xl bg-gradient-to-t from-pastel-mint-400 to-pastel-mint-300 group-hover:from-pastel-mint-500 group-hover:to-pastel-mint-400 transition-all shadow-xs" style="height: {{ $heightPercent }}%;"></div>
                            <span class="text-[11px] font-bold text-slate-500 group-hover:text-slate-800 transition">{{ $day['date'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Payment Methods Breakdown (1 Col) -->
            <div class="cute-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="font-black text-base text-slate-900">Metode Bayar Favorit</h4>
                            <p class="text-xs text-slate-400 mt-0.5">Cara customer bayar dalam 7 hari terakhir.</p>
                        </div>
                        <div class="w-8 h-8 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center text-sm">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                    </div>

                    <div class="space-y-3 mt-4">
                        @forelse ($paymentMethods as $pm)
                            @php
                                $badgeColor = match($pm->payment_method) {
                                    'cash' => 'bg-pastel-mint-100 text-pastel-mint-800 border-pastel-mint-200',
                                    'qris' => 'bg-pastel-peach-100 text-pastel-peach-800 border-pastel-peach-200',
                                    'debit', 'credit', 'card' => 'bg-pastel-sky-100 text-pastel-sky-800 border-pastel-sky-200',
                                    'kasbon' => 'bg-pastel-coral-100 text-pastel-coral-800 border-pastel-coral-200',
                                    default => 'bg-slate-100 text-slate-800 border-slate-200'
                                };
                                $icon = match($pm->payment_method) {
                                    'cash' => 'fa-money-bill-wave',
                                    'qris' => 'fa-qrcode',
                                    'debit', 'credit', 'card' => 'fa-credit-card',
                                    'kasbon' => 'fa-book-bookmark',
                                    default => 'fa-wallet'
                                };
                                $label = match($pm->payment_method) {
                                    'cash' => 'Tunai (Cash)',
                                    'qris' => 'QRIS Dinamis',
                                    'debit', 'card' => 'Kartu Debit',
                                    'credit' => 'Kartu Kredit',
                                    'kasbon' => 'Kasbon Member',
                                    'split' => 'Split Payment',
                                    default => strtoupper($pm->payment_method)
                                };
                            @endphp
                            <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-xl {{ $badgeColor }} border flex items-center justify-center text-xs">
                                        <i class="fa-solid {{ $icon }}"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs font-black text-slate-800">{{ $label }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $pm->count }} kali transaksi</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs font-black text-slate-900">Rp {{ number_format($pm->amount, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-slate-400 text-xs">
                                Belum ada transaksi tercatat.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 text-center">
                    <span class="text-[11px] text-slate-400 font-bold">Semua data otomatis sinkron ke laci kasir aktif</span>
                </div>
            </div>
        </div>

        <!-- 2 Columns: Top Selling Menu vs Dead Stock -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Top Selling Menu -->
            <div class="cute-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h4 class="font-black text-base text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-fire text-pastel-peach-600"></i>
                            <span>Menu Paling Laris Manis (Best Seller)</span>
                        </h4>
                        <p class="text-xs text-slate-400 mt-0.5">Produk favorit yang kuantitas penjualannya paling tinggi.</p>
                    </div>
                    <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-900 text-[10px] font-black">Top 5</span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($topProducts as $idx => $item)
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-2xl bg-pastel-mint-100 text-pastel-mint-800 flex items-center justify-center font-black text-xs">
                                    #{{ $idx + 1 }}
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-900">{{ $item->product?->name ?? 'Produk Dihapus' }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $item->product?->sku }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-black text-slate-900">{{ $item->total_qty }} Pcs Terjual</div>
                                <div class="text-[10px] text-pastel-mint-700 font-semibold">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400 text-xs">Belum ada penjualan.</div>
                    @endforelse
                </div>
            </div>

            <!-- Dead Stock Alert -->
            <div class="cute-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h4 class="font-black text-base text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-bed text-pastel-coral-500"></i>
                            <span>Stok Nganggur (> 30 Hari Gak Gerak)</span>
                        </h4>
                        <p class="text-xs text-slate-400 mt-0.5">Stok ada di rak tapi gak ada penjualan dalam sebulan.</p>
                    </div>
                    <span class="cute-pill bg-pastel-coral-100 text-pastel-coral-800 text-[10px] font-black">Perhatian</span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($deadStockProducts as $product)
                        @php
                            $stk = $product->stocks->first()?->stock ?? 0;
                        @endphp
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-2xl bg-pastel-coral-100 text-pastel-coral-800 flex items-center justify-center font-bold text-xs">
                                    <i class="fa-solid fa-box"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-900">{{ $product->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $product->sku }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-black text-pastel-coral-700">Sisa Stok: {{ $stk }} Pcs</div>
                                <a href="{{ route('promotions.create') }}" class="text-[10px] text-slate-500 hover:text-slate-800 underline">Beri Diskon Promo &rarr;</a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-pastel-mint-700 text-xs font-bold flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-face-smile text-pastel-mint-600"></i>
                            <span>Mantap! Gak ada stok nganggur yang numpuk di gudang.</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Transactions Table Card -->
        <div class="cute-card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h4 class="font-black text-base text-slate-900">Transaksi Kasir Paling Baru</h4>
                    <p class="text-xs text-slate-400 mt-0.5">8 Pesanan terakhir yang berhasil dibungkus di meja kasir.</p>
                </div>
                @role('cashier')
                    <a href="{{ route('pos.terminal') }}" class="text-xs font-black text-pastel-mint-700 hover:underline">
                        Buka Meja Kasir &rarr;
                    </a>
                @endrole
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 uppercase text-[10px] tracking-wider border-b border-slate-100">
                            <th class="pb-3 font-bold">No. Order</th>
                            <th class="pb-3 font-bold">Waktu</th>
                            <th class="pb-3 font-bold">Customer</th>
                            <th class="pb-3 font-bold">Kasir</th>
                            <th class="pb-3 font-bold">Metode</th>
                            <th class="pb-3 font-bold text-right">Total</th>
                            <th class="pb-3 font-bold text-center">Status</th>
                            <th class="pb-3 font-bold text-right">Struk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 font-mono font-bold text-slate-900">{{ $order->invoice_number }}</td>
                                <td class="py-3 text-slate-500">{{ $order->created_at->format('H:i') }}</td>
                                <td class="py-3 font-medium text-slate-800">{{ $order->customer?->name ?? 'Customer Umum' }}</td>
                                <td class="py-3 text-slate-500">{{ $order->user?->name }}</td>
                                <td class="py-3">
                                    <span class="cute-pill bg-slate-100 text-slate-700 text-[10px] uppercase font-bold">
                                        {{ $order->payment_method }}
                                    </span>
                                </td>
                                <td class="py-3 font-black text-slate-900 text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="py-3 text-center">
                                    @if ($order->payment_status === 'paid')
                                        <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-800 text-[10px] font-bold">Lunas</span>
                                    @elseif ($order->payment_status === 'void')
                                        <span class="cute-pill bg-pastel-coral-100 text-pastel-coral-800 text-[10px] font-bold">Batal (Void)</span>
                                    @else
                                        <span class="cute-pill bg-pastel-butter-100 text-pastel-butter-800 text-[10px] font-bold">{{ $order->payment_status }}</span>
                                    @endif
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('invoice.public', $order->uuid) }}" target="_blank" class="cute-pill bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 text-[10px] transition font-bold">
                                        <i class="fa-solid fa-receipt mr-1"></i> Struk
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-6 text-slate-400">Belum ada riwayat transaksi nih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
