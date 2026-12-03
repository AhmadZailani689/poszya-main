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
                    class="px-4 py-2.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition flex items-center gap-2 active:scale-95"
                >
                    <i class="fa-solid fa-file-csv text-sm"></i>
                    <span>Export Excel (CSV)</span>
                </a>
                <button
                    type="button"
                    onclick="window.print()"
                    class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-full text-xs font-black shadow-cute transition flex items-center gap-2 active:scale-95"
                >
                    <i class="fa-solid fa-print text-xs"></i>
                    <span>Cetak Laporan</span>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Filter Bar -->
        <div class="cute-card p-4 print:hidden">
            <form action="{{ route('reports.monthly') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">Bulan Pembukuan</label>
                    <input
                        type="month"
                        name="month"
                        value="{{ $filters['month'] }}"
                        class="w-full py-2.5 px-4 border border-slate-200/80 rounded-full text-xs font-bold focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500 shadow-xs"
                    >
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">Cabang Toko</label>
                    <select name="outlet_id" class="w-full py-2.5 px-4 border border-slate-200/80 rounded-full text-xs font-bold focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500 shadow-xs">
                        <option value="all">Semua Cabang</option>
                        @foreach ($outlets as $o)
                            <option value="{{ $o->id }}" {{ (int) $filters['outlet_id'] === $o->id ? 'selected' : '' }}>{{ $o->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">Metode Pembayaran</label>
                    <select name="payment_method" class="w-full py-2.5 px-4 border border-slate-200/80 rounded-full text-xs font-bold focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500 shadow-xs">
                        <option value="all">Semua Metode (Cash, QRIS, dll)</option>
                        @foreach ($paymentMethodsMeta as $key => $meta)
                            <option value="{{ $key }}" {{ $filters['payment_method'] === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">Status Transaksi</label>
                    <select name="status" class="w-full py-2.5 px-4 border border-slate-200/80 rounded-full text-xs font-bold focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500 shadow-xs">
                        <option value="paid" {{ $filters['status'] === 'paid' ? 'selected' : '' }}>Lunas (Pembukuan Sah)</option>
                        <option value="void" {{ $filters['status'] === 'void' ? 'selected' : '' }}>Void / Dibatalkan</option>
                        <option value="all" {{ $filters['status'] === 'all' ? 'selected' : '' }}>Semua Status</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 py-2.5 px-5 bg-slate-900 hover:bg-slate-800 text-white rounded-full text-xs font-black shadow-cute transition active:scale-95">
                        Tampilkan
                    </button>
                    <a href="{{ route('reports.monthly') }}" class="px-3.5 py-2.5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Summary Bookkeeping Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="cute-card p-5 bg-pastel-mint-50/70 border-pastel-mint-100">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-pastel-mint-900">Total Omzet Lunas</span>
                    <div class="w-8 h-8 rounded-2xl bg-pastel-mint-200 text-pastel-mint-800 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-slate-900">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
                <div class="text-[10px] text-slate-500 font-semibold mt-1">
                    {{ $summary['transaction_count'] }} transaksi · {{ $summary['total_items_sold'] }} barang terjual
                    @if ($summary['void_count'] > 0)
                        · <span class="text-rose-600 font-bold">{{ $summary['void_count'] }} void</span>
                    @endif
                </div>
            </div>

            <div class="cute-card p-5 bg-pastel-peach-50/70 border-pastel-peach-100">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-pastel-peach-900">Estimasi Laba Kotor</span>
                    <div class="w-8 h-8 rounded-2xl bg-pastel-peach-200 text-pastel-peach-800 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-slate-900">Rp {{ number_format($summary['gross_profit'], 0, ',', '.') }}</div>
                <div class="text-[10px] text-slate-500 font-semibold mt-1">Modal HPP: Rp {{ number_format($summary['total_cogs'], 0, ',', '.') }}</div>
            </div>

            <div class="cute-card p-5 bg-white">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-500">Diskon & PPN Pajak</span>
                    <div class="w-8 h-8 rounded-2xl bg-pastel-lavender-100 text-pastel-lavender-800 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-percent"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-slate-900">Rp {{ number_format($summary['total_tax'], 0, ',', '.') }}</div>
                <div class="text-[10px] text-slate-500 font-semibold mt-1">Total Diskon: -Rp {{ number_format($summary['total_discount'], 0, ',', '.') }}</div>
            </div>

            <div class="cute-card p-5 bg-white">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-500">Belanja Kulakan (PO)</span>
                    <div class="w-8 h-8 rounded-2xl bg-pastel-coral-100 text-pastel-coral-800 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-truck-ramp-box"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-slate-900">Rp {{ number_format($summary['total_purchasing'], 0, ',', '.') }}</div>
                <div class="text-[10px] text-slate-500 font-semibold mt-1">Kas Shift Keluar: Rp {{ number_format($summary['total_paid_out'], 0, ',', '.') }}</div>
            </div>

            <div class="cute-card p-5 bg-pastel-sky-50/70 border-pastel-sky-100">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-pastel-sky-900">Arus Kas Bersih</span>
                    <div class="w-8 h-8 rounded-2xl bg-pastel-sky-200 text-pastel-sky-800 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                </div>
                <div class="text-xl font-black {{ $summary['net_cashflow'] >= 0 ? 'text-slate-900' : 'text-rose-700' }}">
                    {{ $summary['net_cashflow'] < 0 ? '-' : '' }}Rp {{ number_format(abs($summary['net_cashflow']), 0, ',', '.') }}
                </div>
                <div class="text-[10px] text-slate-500 font-semibold mt-1">Kas Shift Masuk: +Rp {{ number_format($summary['total_paid_in'], 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Payment Methods Breakdown + Daily Bookkeeping Recap -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Payment Method Breakdown (Cash, QRIS, Debit, Transfer, Split) -->
            <div class="lg:col-span-5 cute-card p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Rincian Metode Pembayaran</h3>
                        <p class="text-[11px] text-slate-400">Komposisi transaksi Cash, QRIS, Kartu EDC, Transfer Bank, dan Split.</p>
                    </div>
                    <span class="cute-pill bg-slate-100 text-slate-700 text-[10px] font-bold">
                        {{ $summary['transaction_count'] }} Trx
                    </span>
                </div>

                <div class="space-y-3">
                    @foreach ($paymentBreakdown as $pm)
                        <div class="p-3 rounded-2xl bg-slate-50/70 border border-slate-100 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="cute-pill {{ $pm['badge'] }} border text-[10px] font-bold">
                                        <i class="fa-solid {{ $pm['icon'] }} text-[10px]"></i>
                                        <span>{{ $pm['label'] }}</span>
                                    </span>
                                    <span class="text-[11px] font-bold text-slate-500">{{ $pm['count'] }}x</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs font-black text-slate-900">Rp {{ number_format($pm['amount'], 0, ',', '.') }}</span>
                                    <span class="text-[10px] text-slate-400 font-bold ml-1">({{ $pm['percentage'] }}%)</span>
                                </div>
                            </div>
                            <div class="w-full h-1.5 bg-slate-200/70 rounded-full overflow-hidden">
                                <div class="h-full bg-[#3B683A] rounded-full" style="width: {{ min(100, $pm['percentage']) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Daily Bookkeeping Recap Table -->
            <div class="lg:col-span-7 cute-card overflow-hidden flex flex-col">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Rekap Buku Kas Harian ({{ $filters['start']->translatedFormat('F Y') }})</h3>
                        <p class="text-[11px] text-slate-400">Ringkasan pemasukan harian dipisahkan antara Tunai (Cash), QRIS, dan metode lainnya.</p>
                    </div>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50/70 uppercase text-[10px] font-bold text-slate-400 border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-4">Tanggal</th>
                                <th class="py-3 px-3 text-center">Trx</th>
                                <th class="py-3 px-3 text-right">Cash / Tunai</th>
                                <th class="py-3 px-3 text-right">QRIS</th>
                                <th class="py-3 px-3 text-right">Lainnya</th>
                                <th class="py-3 px-4 text-right">Total Harian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse ($dailyRecap as $day)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="py-3 px-4 font-bold text-slate-800">{{ $day['date'] }}</td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="cute-pill bg-slate-100 text-slate-700 text-[10px]">{{ $day['count'] }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-right font-semibold text-emerald-700">Rp {{ number_format($day['cash'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-3 text-right font-semibold text-sky-700">Rp {{ number_format($day['qris'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-3 text-right font-semibold text-slate-600">Rp {{ number_format($day['other'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-right font-black text-slate-900">Rp {{ number_format($day['total'], 0, ',', '.') }}</td>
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

        <!-- Product / Item Transaction Report -->
        <div class="cute-card overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-sm font-black text-slate-900">Laporan Transaksi Barang ({{ $filters['start']->translatedFormat('F Y') }})</h3>
                    <p class="text-[11px] text-slate-400">Rekap setiap menu/barang terjual beserta jumlah qty per metode bayar (Cash, QRIS, lainnya), modal HPP, dan laba kotor.</p>
                </div>
                <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-900 text-[10px] font-bold">
                    Total {{ $summary['total_items_sold'] }} Barang Terjual
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/70 uppercase text-[10px] font-bold text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-4">Barang / Menu & SKU</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4 text-center">Qty Terjual</th>
                            <th class="py-3.5 px-4 text-center">Rincian Metode Bayar</th>
                            <th class="py-3.5 px-4 text-right">Omzet Barang</th>
                            <th class="py-3.5 px-4 text-right">Modal HPP</th>
                            <th class="py-3.5 px-4 text-right">Estimasi Laba</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($itemBreakdown as $itemRow)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3 px-4">
                                    <div class="font-extrabold text-slate-900">
                                        {{ $itemRow['product_name'] }}
                                        @if ($itemRow['variant_name'])
                                            <span class="text-slate-500 font-semibold">({{ $itemRow['variant_name'] }})</span>
                                        @endif
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $itemRow['sku'] }}</div>
                                </td>
                                <td class="py-3 px-4 text-slate-600">{{ $itemRow['category'] }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-900 text-[10px] font-black">
                                        {{ $itemRow['qty_sold'] }} {{ $itemRow['unit'] }}
                                    </span>
                                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $itemRow['transaction_count'] }} transaksi</div>
                                </td>
                                <td class="py-3 px-4 text-center text-[10px] space-x-1 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold">Cash: {{ $itemRow['cash_qty'] }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-sky-50 text-sky-700 font-bold">QRIS: {{ $itemRow['qris_qty'] }}</span>
                                    @if ($itemRow['other_qty'] > 0)
                                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-bold">Lain: {{ $itemRow['other_qty'] }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right font-bold text-slate-900">Rp {{ number_format($itemRow['total_revenue'], 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right text-slate-500">Rp {{ number_format($itemRow['total_cogs'], 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right font-black text-emerald-700">Rp {{ number_format($itemRow['gross_profit'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">Belum ada barang terjual pada bulan ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Detailed Monthly Transaction Ledger -->
        <div class="cute-card overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-sm font-black text-slate-900">Buku Besar Rincian Transaksi & Keterangan Pembayaran</h3>
                    <p class="text-[11px] text-slate-400">Daftar lengkap seluruh transaksi dan barang terjual bulan {{ $filters['start']->translatedFormat('F Y') }} beserta metode bayar (Cash / QRIS / EDC / Transfer).</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/70 uppercase text-[10px] font-bold text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-4">Waktu</th>
                            <th class="py-3.5 px-4">Invoice & Barang</th>
                            <th class="py-3.5 px-4">Cabang & Kasir</th>
                            <th class="py-3.5 px-4">Pelanggan</th>
                            <th class="py-3.5 px-4">Keterangan Pembayaran</th>
                            <th class="py-3.5 px-4 text-right">Subtotal / Diskon</th>
                            <th class="py-3.5 px-4 text-right">Total Bayar</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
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
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-800">{{ $order->created_at->format('d/m/Y') }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $order->created_at->format('H:i:s') }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <a href="{{ route('invoice.public', $order->uuid) }}" target="_blank" class="font-mono font-bold text-[#3B683A] hover:underline">
                                        {{ $order->invoice_number }}
                                    </a>
                                    <div class="text-[10px] text-slate-500 mt-1 space-y-0.5">
                                        @foreach ($order->items as $it)
                                            <div>• {{ $it->qty }}x {{ $it->product?->name ?? 'Produk' }}{{ $it->variant ? ' ('.$it->variant->name.')' : '' }}</div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-800">{{ $order->user?->name ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $order->outlet?->name ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4">{{ $order->customer?->name ?? 'Umum' }}</td>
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
                                    <div class="text-slate-700">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</div>
                                    @if ($totalDisc > 0)
                                        <div class="text-[10px] text-emerald-600 font-bold">-Rp {{ number_format($totalDisc, 0, ',', '.') }}</div>
                                    @endif
                                    @if ($order->tax_amount > 0)
                                        <div class="text-[10px] text-slate-400">+PPN Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right font-black text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="cute-pill text-[10px] font-bold uppercase {{ $order->payment_status === 'paid' ? 'bg-pastel-mint-100 text-pastel-mint-800' : 'bg-rose-100 text-rose-700' }}">
                                        {{ $order->payment_status === 'paid' ? 'Lunas' : strtoupper($order->payment_status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-slate-400">Tidak ada data transaksi untuk filter bulan/metode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="p-4 border-t border-slate-100 bg-[#FAF8F5]/50 print:hidden">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
