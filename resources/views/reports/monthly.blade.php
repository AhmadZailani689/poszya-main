<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Laporan & Pembukuan Bulanan
                    </h2>
                    <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-900 text-[10px] font-black border border-pastel-mint-200">
                        <i class="fa-solid fa-book-open text-[9px] mr-1 text-pastel-mint-700"></i>
                        {{ $filters['start']->translatedFormat('F Y') }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Rekap omzet, transaksi barang terjual, laba kotor, belanja PO, arus kas, serta rincian Cash, QRIS, Kartu EDC, Transfer, dan lainnya.</p>
            </div>
            <div class="flex items-center gap-2 print:hidden">
                <a
                    href="{{ route('reports.monthly.export', request()->query()) }}"
                    class="px-4 py-2.5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-black shadow-md shadow-emerald-700/20 transition flex items-center gap-2 active:scale-95"
                >
                    <i class="fa-solid fa-file-csv text-sm"></i>
                    <span>Export Excel CSV</span>
                </a>
                <button
                    type="button"
                    onclick="window.print()"
                    class="px-4 py-2.5 bg-white hover:bg-emerald-50 text-emerald-900 border border-emerald-200 rounded-full text-xs font-black shadow-xs transition flex items-center gap-2 active:scale-95"
                >
                    <i class="fa-solid fa-print text-xs text-emerald-700"></i>
                    <span>Cetak Laporan</span>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Filter Bar -->
        <div class="rounded-3xl p-4 bg-gradient-to-r from-white via-[#F8FCF9] to-emerald-50/70 border border-emerald-200/80 shadow-[0_10px_28px_-8px_rgba(22,101,52,0.08)] print:hidden">
            <form action="{{ route('reports.monthly') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-emerald-800/80 mb-1">Bulan Pembukuan</label>
                    <input
                        type="month"
                        name="month"
                        value="{{ $filters['month'] }}"
                        class="w-full py-2.5 px-4 bg-white border border-emerald-200/80 rounded-full text-xs font-bold focus:ring-4 focus:ring-emerald-100 focus:border-emerald-600 shadow-2xs"
                    >
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-emerald-800/80 mb-1">Cabang Toko</label>
                    <select name="outlet_id" class="w-full py-2.5 px-4 bg-white border border-emerald-200/80 rounded-full text-xs font-bold focus:ring-4 focus:ring-emerald-100 focus:border-emerald-600 shadow-2xs">
                        <option value="all">Semua Cabang</option>
                        @foreach ($outlets as $o)
                            <option value="{{ $o->id }}" {{ (int) $filters['outlet_id'] === $o->id ? 'selected' : '' }}>{{ $o->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-emerald-800/80 mb-1">Metode Pembayaran</label>
                    <select name="payment_method" class="w-full py-2.5 px-4 bg-white border border-emerald-200/80 rounded-full text-xs font-bold focus:ring-4 focus:ring-emerald-100 focus:border-emerald-600 shadow-2xs">
                        <option value="all">Semua Metode Pembayaran</option>
                        @foreach ($paymentMethodsMeta as $key => $meta)
                            <option value="{{ $key }}" {{ $filters['payment_method'] === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-emerald-800/80 mb-1">Status Transaksi</label>
                    <select name="status" class="w-full py-2.5 px-4 bg-white border border-emerald-200/80 rounded-full text-xs font-bold focus:ring-4 focus:ring-emerald-100 focus:border-emerald-600 shadow-2xs">
                        <option value="paid" {{ $filters['status'] === 'paid' ? 'selected' : '' }}>Lunas · Pembukuan Sah</option>
                        <option value="void" {{ $filters['status'] === 'void' ? 'selected' : '' }}>Void / Dibatalkan</option>
                        <option value="all" {{ $filters['status'] === 'all' ? 'selected' : '' }}>Semua Status</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 py-2.5 px-5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-black shadow-md shadow-emerald-700/20 transition active:scale-95">
                        Tampilkan
                    </button>
                    <a href="{{ route('reports.monthly') }}" class="px-3.5 py-2.5 rounded-full bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Summary Bookkeeping Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="relative overflow-hidden rounded-3xl p-5 bg-gradient-to-br from-[#14532D] via-[#166534] to-[#22C55E] border border-emerald-600/40 shadow-[0_12px_28px_-8px_rgba(22,101,52,0.35)] text-white">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-emerald-100">Total Omzet Lunas</span>
                    <div class="w-8 h-8 rounded-2xl bg-white/20 text-white border border-white/25 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-white">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
                <div class="text-[10px] text-emerald-100 font-semibold mt-1">
                    {{ $summary['transaction_count'] }} transaksi · {{ $summary['total_items_sold'] }} barang terjual
                    @if ($summary['void_count'] > 0)
                        · <span class="text-rose-200 font-bold">{{ $summary['void_count'] }} void</span>
                    @endif
                </div>
            </div>

            <div class="rounded-3xl p-5 bg-gradient-to-br from-emerald-50 via-white to-emerald-100/60 border border-emerald-200/80 shadow-[0_10px_28px_-8px_rgba(22,101,52,0.09)]">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-emerald-900">Estimasi Laba Kotor</span>
                    <div class="w-8 h-8 rounded-2xl bg-gradient-to-br from-[#166534] to-[#22C55E] text-white flex items-center justify-center text-xs shadow-xs">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-emerald-950">Rp {{ number_format($summary['gross_profit'], 0, ',', '.') }}</div>
                <div class="text-[10px] text-emerald-800/80 font-semibold mt-1">Modal HPP: Rp {{ number_format($summary['total_cogs'], 0, ',', '.') }}</div>
            </div>

            <div class="rounded-3xl p-5 bg-gradient-to-br from-white via-[#F6FCF7] to-emerald-50 border border-emerald-200/70 shadow-[0_10px_28px_-8px_rgba(22,101,52,0.08)]">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-emerald-800">Diskon & PPN Pajak</span>
                    <div class="w-8 h-8 rounded-2xl bg-emerald-100 text-emerald-800 border border-emerald-200 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-percent"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-emerald-950">Rp {{ number_format($summary['total_tax'], 0, ',', '.') }}</div>
                <div class="text-[10px] text-slate-500 font-semibold mt-1">Total Diskon: -Rp {{ number_format($summary['total_discount'], 0, ',', '.') }}</div>
            </div>

            <div class="rounded-3xl p-5 bg-gradient-to-br from-[#F4FBF5] via-white to-emerald-100/50 border border-emerald-200/80 shadow-[0_10px_28px_-8px_rgba(22,101,52,0.08)]">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-emerald-900">Belanja Kulakan</span>
                    <div class="w-8 h-8 rounded-2xl bg-emerald-100 text-emerald-800 border border-emerald-200 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-truck-ramp-box"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-emerald-950">Rp {{ number_format($summary['total_purchasing'], 0, ',', '.') }}</div>
                <div class="text-[10px] text-slate-500 font-semibold mt-1">Kas Shift Keluar: Rp {{ number_format($summary['total_paid_out'], 0, ',', '.') }}</div>
            </div>

            <div class="rounded-3xl p-5 bg-gradient-to-br from-white via-[#F6FCF7] to-teal-50/80 border border-emerald-200/80 shadow-[0_10px_28px_-8px_rgba(22,101,52,0.09)]">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-emerald-900">Arus Kas Bersih</span>
                    <div class="w-8 h-8 rounded-2xl bg-gradient-to-br from-[#15803D] to-[#4ADE80] text-white flex items-center justify-center text-xs shadow-xs">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                </div>
                <div class="text-xl font-black {{ $summary['net_cashflow'] >= 0 ? 'text-emerald-950' : 'text-rose-700' }}">
                    {{ $summary['net_cashflow'] < 0 ? '-' : '' }}Rp {{ number_format(abs($summary['net_cashflow']), 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-slate-500 font-semibold mt-1">Kas Shift Masuk: +Rp {{ number_format($summary['total_paid_in'], 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Payment Methods Breakdown + Daily Bookkeeping Recap -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Payment Method Breakdown -->
            <div class="lg:col-span-5 cute-card overflow-hidden flex flex-col">
                <div class="p-5 bg-gradient-to-r from-emerald-50/80 via-[#F8FCF9] to-white border-b border-emerald-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-black text-emerald-950">Rincian Metode Pembayaran</h3>
                        <p class="text-[11px] text-slate-500">Komposisi transaksi Cash, QRIS, Kartu EDC, Transfer Bank, dan Split.</p>
                    </div>
                    <span class="cute-pill bg-white text-emerald-800 border border-emerald-200 text-[10px] font-bold shadow-2xs">
                        {{ $summary['transaction_count'] }} Trx
                    </span>
                </div>

                <div class="p-5 space-y-3">
                    @foreach ($paymentBreakdown as $pm)
                        <div class="p-3 rounded-2xl bg-gradient-to-r from-[#F7FCF8] to-white border border-emerald-100/90 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="cute-pill {{ $pm['badge'] }} border text-[10px] font-bold">
                                        <i class="fa-solid {{ $pm['icon'] }} text-[10px]"></i>
                                        <span>{{ $pm['label'] }}</span>
                                    </span>
                                    <span class="text-[11px] font-bold text-slate-500">{{ $pm['count'] }}x</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs font-black text-emerald-950">Rp {{ number_format($pm['amount'], 0, ',', '.') }}</span>
                                    <span class="text-[10px] text-emerald-700 font-bold ml-1">· {{ $pm['percentage'] }}%</span>
                                </div>
                            </div>
                            <div class="w-full h-1.5 bg-emerald-100/80 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-[#15803D] via-[#22C55E] to-[#4ADE80] rounded-full" style="width: {{ min(100, $pm['percentage']) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Daily Bookkeeping Recap Table -->
            <div class="lg:col-span-7 cute-card overflow-hidden flex flex-col">
                <div class="p-5 bg-gradient-to-r from-emerald-50/80 via-[#F8FCF9] to-white border-b border-emerald-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-black text-emerald-950">Rekap Buku Kas Harian · {{ $filters['start']->translatedFormat('F Y') }}</h3>
                        <p class="text-[11px] text-slate-500">Ringkasan pemasukan harian dipisahkan antara Tunai, QRIS, dan metode lainnya.</p>
                    </div>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-emerald-50/70 uppercase text-[10px] font-bold text-emerald-800 border-b border-emerald-100">
                            <tr>
                                <th class="py-3 px-4">Tanggal</th>
                                <th class="py-3 px-3 text-center">Trx</th>
                                <th class="py-3 px-3 text-right">Cash / Tunai</th>
                                <th class="py-3 px-3 text-right">QRIS</th>
                                <th class="py-3 px-3 text-right">Lainnya</th>
                                <th class="py-3 px-4 text-right">Total Harian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-100/70 font-medium">
                            @forelse ($dailyRecap as $day)
                                <tr class="hover:bg-emerald-50/40 transition">
                                    <td class="py-3 px-4 font-bold text-slate-800">{{ $day['date'] }}</td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="cute-pill bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px]">{{ $day['count'] }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-right font-semibold text-emerald-700">Rp {{ number_format($day['cash'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-3 text-right font-semibold text-sky-700">Rp {{ number_format($day['qris'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-3 text-right font-semibold text-slate-600">Rp {{ number_format($day['other'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-right font-black text-emerald-950">Rp {{ number_format($day['total'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-slate-400">Belum ada transaksi lunas pada bulan ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Unified Monthly Transaction & Product Bookkeeping Table -->
        <div class="cute-card overflow-hidden">
            <div class="p-5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-sm font-black text-white">Buku Besar Transaksi Barang & Pembayaran · {{ $filters['start']->translatedFormat('F Y') }}</h3>
                    <p class="text-[11px] text-emerald-50/90">Ringkasan lengkap transaksi, rincian barang terjual, modal HPP, laba kotor, serta metode pembayaran Cash, QRIS, EDC, dan Transfer dalam satu tabel.</p>
                </div>
                <span class="cute-pill bg-white/15 backdrop-blur-xs text-white border border-white/25 text-[10px] font-bold shrink-0">
                    {{ $summary['transaction_count'] }} Transaksi · {{ $summary['total_items_sold'] }} Barang Terjual
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-emerald-50/80 uppercase text-[10px] font-bold text-emerald-900 border-b border-emerald-100">
                        <tr>
                            <th class="py-3.5 px-4">Waktu & Invoice</th>
                            <th class="py-3.5 px-4">Barang Terjual</th>
                            <th class="py-3.5 px-4">Kasir & Pelanggan</th>
                            <th class="py-3.5 px-4">Metode & Keterangan Bayar</th>
                            <th class="py-3.5 px-4 text-right">Modal HPP & Laba</th>
                            <th class="py-3.5 px-4 text-right">Subtotal / Diskon</th>
                            <th class="py-3.5 px-4 text-right">Total & Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($orders as $order)
                            @php
                                $methodKey = strtolower((string) ($order->payment_method ?: 'cash'));
                                $meta = $paymentMethodsMeta[$methodKey] ?? [
                                    'label' => strtoupper($methodKey),
                                    'badge' => 'bg-slate-100 text-slate-700 border-slate-200',
                                    'icon' => 'fa-wallet',
                                ];
                                $totalDisc = (float) $order->discount_amount + (float) $order->loyalty_discount_amount;
                                $orderCogs = (float) $order->items->sum(fn ($it) => (float) $it->cogs * (int) $it->qty);
                                $orderProfit = max(0, ((float) $order->subtotal - $totalDisc) - $orderCogs);
                            @endphp
                            <tr class="hover:bg-emerald-50/40 transition align-top">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <a href="{{ route('invoice.public', $order->uuid) }}" target="_blank" class="font-mono font-bold text-[#3B683A] hover:underline block">
                                        {{ $order->invoice_number }}
                                    </a>
                                    <div class="text-[11px] font-bold text-slate-700 mt-0.5">{{ $order->created_at->format('d/m/Y') }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $order->created_at->format('H:i:s') }}</div>
                                </td>
                                <td class="py-3.5 px-4 min-w-[220px]">
                                    <div class="space-y-1">
                                        @foreach ($order->items as $it)
                                            <div class="flex items-start justify-between gap-2 text-[11px]">
                                                <div>
                                                    <span class="font-extrabold text-slate-900">{{ $it->qty }} {{ $it->product?->unit ?? 'pcs' }}</span>
                                                    <span class="text-slate-700 font-semibold">{{ $it->product?->name ?? 'Produk' }}</span>
                                                    @if ($it->variant)
                                                        <span class="text-emerald-700/80 font-semibold">— {{ $it->variant->name }}</span>
                                                    @endif
                                                </div>
                                                <span class="text-slate-500 font-mono shrink-0">Rp {{ number_format($it->total_price, 0, ',', '.') }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-800">{{ $order->user?->name ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $order->outlet?->name ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-500 mt-1">Pelanggan: <span class="font-semibold">{{ $order->customer?->name ?? 'Umum' }}</span></div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="cute-pill {{ $meta['badge'] }} border text-[10px] font-bold">
                                        <i class="fa-solid {{ $meta['icon'] }} text-[10px]"></i>
                                        <span>{{ $meta['label'] }}</span>
                                    </span>
                                    @if ($order->payment_reference)
                                        <div class="text-[10px] text-slate-500 mt-1 font-mono">Ref: {{ $order->payment_reference }}</div>
                                    @endif
                                    @if ($order->payment_method === 'split' && is_array($order->split_payments))
                                        <div class="text-[10px] text-slate-500 mt-1">
                                            @foreach ($order->split_payments as $sp)
                                                <span class="inline-block mr-1.5">{{ strtoupper($sp['method'] ?? '-') }}: Rp {{ number_format((float) ($sp['amount'] ?? 0), 0, ',', '.') }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if ($order->discount_type)
                                        <div class="text-[10px] text-emerald-700 font-semibold mt-0.5">{{ $order->discount_type }}</div>
                                    @endif
                                    @if ($order->void_reason)
                                        <div class="text-[10px] text-rose-600 font-semibold mt-0.5">Alasan Void: {{ $order->void_reason }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="text-[11px] text-slate-500">HPP: Rp {{ number_format($orderCogs, 0, ',', '.') }}</div>
                                    <div class="text-xs font-black text-emerald-700 mt-0.5">Laba: Rp {{ number_format($orderProfit, 0, ',', '.') }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="text-slate-700">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</div>
                                    @if ($totalDisc > 0)
                                        <div class="text-[10px] text-emerald-600 font-bold">-Rp {{ number_format($totalDisc, 0, ',', '.') }}</div>
                                    @endif
                                    @if ($order->tax_amount > 0)
                                        <div class="text-[10px] text-slate-400">+PPN Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="font-black text-slate-900 text-xs">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                                    <span class="cute-pill text-[9px] font-bold uppercase mt-1 inline-flex {{ $order->payment_status === 'paid' ? 'bg-pastel-mint-100 text-pastel-mint-800' : 'bg-rose-100 text-rose-700' }}">
                                        {{ $order->payment_status === 'paid' ? 'Lunas' : strtoupper($order->payment_status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-400">Tidak ada data transaksi untuk filter bulan/metode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($orders->count() > 0)
                        <tfoot class="bg-gradient-to-r from-emerald-50 via-[#F6FCF7] to-emerald-50 border-t-2 border-emerald-200 font-black text-xs text-emerald-950">
                            <tr>
                                <td class="py-3.5 px-4" colspan="2">Total Rekap Lunas — {{ $summary['transaction_count'] }} transaksi · {{ $summary['total_items_sold'] }} barang</td>
                                <td class="py-3.5 px-4" colspan="2"></td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="text-[10px] font-bold text-slate-500">HPP: Rp {{ number_format($summary['total_cogs'], 0, ',', '.') }}</div>
                                    <div class="text-emerald-700">Laba: Rp {{ number_format($summary['gross_profit'], 0, ',', '.') }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div>Rp {{ number_format($summary['total_subtotal'], 0, ',', '.') }}</div>
                                    <div class="text-[10px] text-slate-400 font-semibold">+PPN Rp {{ number_format($summary['total_tax'], 0, ',', '.') }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="p-4 border-t border-emerald-100 bg-emerald-50/40 print:hidden">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
