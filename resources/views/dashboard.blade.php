<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="font-bold text-xl text-slate-900 tracking-tight">
                        Ringkasan Bisnis & Performa Toko
                    </h2>
                    <span class="cute-pill bg-emerald-50 text-[#166534] text-[10px] font-bold border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        LIVE
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Rekap penjualan, margin laba kotor, status shift kasir, dan ketersediaan stok outlet.</p>
            </div>
            @role('cashier')
                <div class="flex items-center gap-2">
                    <a href="{{ route('pos.terminal') }}" class="px-4 py-2 bg-gradient-to-r from-[#166534] to-[#15803D] hover:brightness-105 text-white rounded-lg text-xs font-semibold shadow-xs transition flex items-center gap-2">
                        <i class="fa-solid fa-cash-register text-xs"></i>
                        <span>Buka Terminal Kasir</span>
                    </a>
                </div>
            @endrole
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

        <!-- Hero Welcome Strip -->
        <div class="relative overflow-hidden rounded-xl px-6 py-5 bg-gradient-to-r from-[#166534] via-[#15803D] to-[#16A34A] border border-emerald-700/30 shadow-sm text-white">
            <div
                class="absolute inset-0 opacity-[0.06] pointer-events-none"
                style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 28px 28px;"
            ></div>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 relative z-10">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-white p-0.5 shadow-sm shrink-0 overflow-hidden">
                        <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center rounded-[10px]">
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-base sm:text-lg font-bold text-white tracking-tight">
                                Selamat Datang, {{ Auth::user()->name }}
                            </h3>
                            <span class="cute-pill bg-white/15 text-emerald-50 border border-white/20 text-[11px] font-medium">
                                <i class="fa-solid fa-store text-[10px] text-emerald-200"></i>
                                {{ $outlet->name }}
                            </span>
                        </div>
                        <p class="text-xs text-emerald-100/85 mt-0.5">
                            Operasional toko berjalan normal. Pantau performa penjualan dan stok kritis secara berkala.
                        </p>
                    </div>
                </div>

                <div class="inline-flex items-center gap-2 px-3.5 py-2 bg-white/10 border border-white/20 rounded-lg text-xs font-medium text-emerald-50 self-start md:self-auto shrink-0">
                    <i class="fa-regular fa-calendar text-emerald-200"></i>
                    <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
            </div>
        </div>

        <!-- 5 KPI Metric Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- 1. Penjualan Hari Ini -->
            <div class="cute-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Penjualan Hari Ini</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#166534] border border-emerald-200 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-rupiah-sign"></i>
                    </div>
                </div>
                <div class="text-2xl font-bold text-slate-900 tracking-tight tabular-nums">
                    Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                </div>
                <div class="mt-2 text-[11px] text-emerald-700 font-medium">
                    {{ $todayOrderCount }} transaksi lunas
                </div>
            </div>

            <!-- 2. Laba Kotor -->
            <div class="cute-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Laba Kotor Hari Ini</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#166534] border border-emerald-200 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>
                <div class="text-2xl font-bold text-slate-900 tracking-tight tabular-nums">
                    Rp {{ number_format($todayGrossProfit, 0, ',', '.') }}
                </div>
                <div class="mt-2 text-[11px] text-slate-500 font-medium">
                    Estimasi margin HPP
                </div>
            </div>

            <!-- 3. Penjualan Bulan Ini -->
            <div class="cute-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Penjualan Bulan Ini</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#166534] border border-emerald-200 flex items-center justify-center text-xs">
                        <i class="fa-regular fa-calendar"></i>
                    </div>
                </div>
                <div class="text-2xl font-bold text-slate-900 tracking-tight tabular-nums">
                    Rp {{ number_format($monthRevenue, 0, ',', '.') }}
                </div>
                <div class="mt-2 text-[11px] text-slate-500 font-medium">
                    {{ now()->translatedFormat('F Y') }}
                </div>
            </div>

            <!-- 4. Status Shift Kasir -->
            <div class="cute-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status Shift Kasir</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#166534] border border-emerald-200 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-user-clock"></i>
                    </div>
                </div>
                @if ($activeShift)
                    <div class="text-sm font-bold text-slate-900 flex items-center gap-2 truncate">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                        <span class="truncate">{{ $activeShift->user->name }}</span>
                    </div>
                    <div class="text-[11px] text-slate-500 mt-2 font-medium tabular-nums">
                        Modal awal: Rp {{ number_format($activeShift->start_cash, 0, ',', '.') }}
                    </div>
                @else
                    <div class="text-sm font-semibold text-slate-500">Kasir Tutup</div>
                    <div class="text-[11px] text-slate-400 mt-2">Belum ada shift aktif</div>
                @endif
            </div>

            <!-- 5. Stok Perlu Restok -->
            <div class="cute-card p-5 {{ $lowStockCount > 0 ? 'border-rose-200/90' : '' }}">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold uppercase tracking-wider {{ $lowStockCount > 0 ? 'text-rose-700' : 'text-slate-500' }}">Stok Menipis</span>
                    <div class="w-8 h-8 rounded-lg {{ $lowStockCount > 0 ? 'bg-rose-50 text-rose-600 border border-rose-200' : 'bg-emerald-50 text-[#166534] border border-emerald-200' }} flex items-center justify-center text-xs">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                </div>
                <div class="text-2xl font-bold {{ $lowStockCount > 0 ? 'text-rose-700' : 'text-slate-900' }} tracking-tight tabular-nums">
                    {{ $lowStockCount }} <span class="text-xs font-medium text-slate-500">Item</span>
                </div>
                <div class="mt-2">
                    <a href="{{ route('inventory.index', ['low_stock' => 1]) }}" class="inline-flex items-center gap-1 text-[11px] font-semibold {{ $lowStockCount > 0 ? 'text-rose-700 hover:text-rose-900' : 'text-[#166534] hover:underline' }}">
                        <span>Lihat daftar stok</span>
                        <i class="fa-solid fa-arrow-right text-[9px]"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- 2 Columns: 7 Days Sales Trend & Payment Method Breakdown -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- 7 Days Sales Trend Chart -->
            <div class="lg:col-span-2 cute-card p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h4 class="font-bold text-sm text-slate-900">Penjualan 7 Hari Terakhir</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Grafik pendapatan harian dari seluruh transaksi lunas.</p>
                    </div>
                    <span class="text-[11px] font-medium text-slate-400">Harian</span>
                </div>

                @php
                    $maxRev = collect($salesTrend)->max('revenue') ?: 1;
                @endphp
                <div class="relative flex items-end justify-between gap-3 pt-6 pb-2 h-52 border-b border-slate-200">
                    <!-- Subtle horizontal guide lines -->
                    <div class="absolute inset-x-0 top-6 bottom-8 flex flex-col justify-between pointer-events-none">
                        <div class="border-t border-dashed border-slate-100 w-full"></div>
                        <div class="border-t border-dashed border-slate-100 w-full"></div>
                        <div class="border-t border-dashed border-slate-100 w-full"></div>
                    </div>

                    @foreach ($salesTrend as $day)
                        @php
                            $hasRevenue = (float) $day['revenue'] > 0;
                            $heightPercent = $hasRevenue ? max(6, round(($day['revenue'] / $maxRev) * 100)) : 2;
                        @endphp
                        <div class="relative z-10 flex-1 flex flex-col items-center gap-2 h-full justify-end group">
                            <div class="opacity-0 group-hover:opacity-100 transition-opacity text-[10px] font-semibold bg-slate-900 text-white px-2.5 py-1 rounded-md whitespace-nowrap shadow-sm pointer-events-none mb-1 tabular-nums">
                                Rp {{ number_format($day['revenue'], 0, ',', '.') }}
                            </div>
                            <div
                                class="w-full max-w-[38px] rounded-t-md transition-all {{ $hasRevenue ? 'bg-gradient-to-t from-[#166534] to-[#16A34A] group-hover:brightness-110' : 'bg-emerald-100' }}"
                                style="height: {{ $heightPercent }}%;"
                            ></div>
                            <span class="text-[11px] font-medium text-slate-500 group-hover:text-slate-900 transition">{{ $day['date'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Payment Methods Breakdown -->
            <div class="cute-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="font-bold text-sm text-slate-900">Metode Pembayaran</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Komposisi pembayaran 7 hari terakhir.</p>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#166534] border border-emerald-200 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                    </div>

                    <div class="space-y-2.5 mt-4">
                        @forelse ($paymentMethods as $pm)
                            @php
                                $badgeColor = match($pm->payment_method) {
                                    'cash' => 'bg-emerald-50 text-[#154326] border-emerald-200',
                                    'qris' => 'bg-sky-50 text-sky-800 border-sky-200',
                                    'debit', 'credit', 'card', 'transfer' => 'bg-slate-100 text-slate-700 border-slate-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200'
                                };
                                $icon = match($pm->payment_method) {
                                    'cash' => 'fa-money-bill-wave',
                                    'qris' => 'fa-qrcode',
                                    'debit', 'credit', 'card' => 'fa-credit-card',
                                    'transfer' => 'fa-building-columns',
                                    default => 'fa-wallet'
                                };
                                $label = match($pm->payment_method) {
                                    'cash' => 'Tunai',
                                    'qris' => 'QRIS',
                                    'debit', 'card' => 'Kartu EDC / Debit',
                                    'credit' => 'Kartu Kredit',
                                    'transfer' => 'Transfer Bank',
                                    default => strtoupper($pm->payment_method)
                                };
                            @endphp
                            <div class="p-3 rounded-lg bg-slate-50/80 border border-slate-200/70 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg {{ $badgeColor }} border flex items-center justify-center text-xs">
                                        <i class="fa-solid {{ $icon }}"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold text-slate-900">{{ $label }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $pm->count }} transaksi</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs font-bold text-slate-900 tabular-nums">Rp {{ number_format($pm->amount, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-10 text-slate-400 text-xs">
                                Belum ada transaksi dalam 7 hari terakhir.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 text-center">
                    <span class="text-[11px] text-slate-400 font-medium">Tersinkronisasi otomatis dengan shift kasir</span>
                </div>
            </div>
        </div>

        <!-- Top Selling Products -->
        <div class="cute-card overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-emerald-50/80 via-white to-emerald-50/30 border-b border-emerald-200/75 flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-sm text-slate-900">Produk Terlaris</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar produk dengan kuantitas penjualan tertinggi.</p>
                </div>
                <span class="cute-pill bg-emerald-50 text-[#166534] border border-emerald-200 text-[10px] font-bold">Top 5</span>
            </div>

            <div class="divide-y divide-slate-100 px-6">
                @forelse ($topProducts as $idx => $item)
                    <div class="py-3.5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#166534] border border-emerald-200 flex items-center justify-center font-bold text-xs tabular-nums">
                                #{{ $idx + 1 }}
                            </div>
                            <div>
                                <div class="text-xs font-semibold text-slate-900">{{ $item->product?->name ?? 'Produk Dihapus' }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $item->product?->sku }}</div>
                            </div>
                        </div>
                        <div class="text-right tabular-nums">
                            <div class="text-xs font-bold text-slate-900">{{ $item->total_qty }} Terjual</div>
                            <div class="text-[11px] text-[#15803D] font-semibold">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-slate-400 text-xs">Belum ada data penjualan produk.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Transactions Table -->
        <div class="cute-card overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-emerald-50/80 via-white to-emerald-50/30 border-b border-emerald-200/75 flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-sm text-slate-900">Transaksi Kasir Terbaru</h4>
                    <p class="text-xs text-slate-500 mt-0.5">8 transaksi terakhir yang diproses di kasir.</p>
                </div>
                @role('cashier')
                    <a href="{{ route('pos.terminal') }}" class="text-xs font-semibold text-[#166534] hover:underline">
                        Buka Terminal Kasir &rarr;
                    </a>
                @endrole
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-emerald-50/60 text-[#166534] uppercase text-[10px] tracking-wider border-b border-emerald-200/80">
                            <th class="py-3 px-6 font-bold">No. Invoice</th>
                            <th class="py-3 px-4 font-bold">Waktu</th>
                            <th class="py-3 px-4 font-bold">Pelanggan</th>
                            <th class="py-3 px-4 font-bold">Kasir</th>
                            <th class="py-3 px-4 font-bold">Metode</th>
                            <th class="py-3 px-4 font-bold text-right">Total</th>
                            <th class="py-3 px-4 font-bold text-center">Status</th>
                            <th class="py-3 px-6 font-bold text-right">Struk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-6 font-mono font-semibold text-slate-900 whitespace-nowrap">{{ $order->invoice_number }}</td>
                                <td class="py-3 px-4 text-slate-500 whitespace-nowrap tabular-nums">{{ $order->created_at->format('H:i') }}</td>
                                <td class="py-3 px-4 font-medium text-slate-800">{{ $order->customer?->name ?? 'Pelanggan Umum' }}</td>
                                <td class="py-3 px-4 text-slate-500">{{ $order->user?->name }}</td>
                                <td class="py-3 px-4">
                                    <span class="cute-pill bg-slate-100 text-slate-700 text-[10px] uppercase font-bold whitespace-nowrap">
                                        {{ $order->payment_method }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-900 text-right whitespace-nowrap tabular-nums">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    @if ($order->payment_status === 'paid')
                                        <span class="cute-pill bg-emerald-50 text-[#166534] border border-emerald-200 text-[10px] font-bold">Lunas</span>
                                    @elseif ($order->payment_status === 'void')
                                        <span class="cute-pill bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold">Dibatalkan</span>
                                    @else
                                        <span class="cute-pill bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold">{{ $order->payment_status }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-6 text-right whitespace-nowrap">
                                    <a href="{{ route('invoice.public', $order->uuid) }}" target="_blank" class="cute-pill bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[10px] transition font-semibold">
                                        <i class="fa-solid fa-receipt text-[10px]"></i>
                                        <span>Struk</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-8 text-slate-400">Belum ada transaksi tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
