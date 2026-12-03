<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('shifts.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Rincian Shift Kasir #{{ $shift->id }}
                        </h2>
                        <span class="cute-pill bg-pastel-butter-100 text-pastel-butter-800 text-[10px]">
                            Laci Kasir <i class="fa-solid fa-receipt ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Kasir: <strong class="text-slate-700">{{ $shift->user->name }}</strong> | Cabang: {{ $shift->outlet->name }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('shifts.z-report', $shift->id) }}" target="_blank" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-full text-xs font-bold shadow-cute transition flex items-center gap-2">
                    <i class="fa-solid fa-print text-xs"></i>
                    <span>Cetak Z-Report Thermal</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Shift Metrics Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="cute-card p-5">
                <span class="text-[10px] text-slate-400 font-black uppercase tracking-wider block">Modal Kas Awal</span>
                <div class="text-lg font-black text-slate-900 mt-1">Rp {{ number_format($shift->start_cash, 0, ',', '.') }}</div>
                <div class="text-[10px] text-slate-400 mt-1 flex items-center gap-1">
                    <i class="fa-regular fa-clock text-[9px]"></i>
                    <span>{{ $shift->opened_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            <div class="cute-card p-5">
                <span class="text-[10px] text-pastel-mint-800 font-black uppercase tracking-wider block">Penjualan Tunai</span>
                @php
                    $cashSales = (float) $shift->orders->where('payment_status', 'paid')->where('payment_method', 'cash')->sum('total');
                @endphp
                <div class="text-lg font-black text-pastel-mint-900 mt-1">Rp {{ number_format($cashSales, 0, ',', '.') }}</div>
                <div class="text-[10px] text-slate-400 mt-1">{{ $shift->orders->where('payment_status', 'paid')->where('payment_method', 'cash')->count() }} transaksi tunai</div>
            </div>

            <div class="cute-card p-5">
                <span class="text-[10px] text-pastel-sky-800 font-black uppercase tracking-wider block">Non-Tunai (QRIS/EDC)</span>
                @php
                    $nonCashSales = (float) $shift->orders->where('payment_status', 'paid')->where('payment_method', '!=', 'cash')->sum('total');
                @endphp
                <div class="text-lg font-black text-pastel-sky-900 mt-1">Rp {{ number_format($nonCashSales, 0, ',', '.') }}</div>
                <div class="text-[10px] text-slate-400 mt-1">{{ $shift->orders->where('payment_status', 'paid')->where('payment_method', '!=', 'cash')->count() }} transaksi digital</div>
            </div>

            <div class="cute-card p-5">
                <span class="text-[10px] font-black uppercase tracking-wider block {{ $shift->variance < 0 ? 'text-pastel-coral-800' : 'text-slate-400' }}">Selisih (Variance)</span>
                <div class="text-lg font-black mt-1 {{ $shift->variance < 0 ? 'text-pastel-coral-800' : ($shift->variance > 0 ? 'text-pastel-sky-800' : 'text-slate-900') }}">
                    {{ $shift->variance !== null ? ($shift->variance > 0 ? '+' : '') . 'Rp ' . number_format($shift->variance, 0, ',', '.') : 'Shift Berjalan' }}
                </div>
                <div class="text-[10px] text-slate-400 mt-1">Ekspektasi: Rp {{ number_format($expectedCash, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Cash Transactions (Paid-In / Paid-Out) -->
        <div class="cute-card overflow-hidden">
            <div class="p-4 bg-slate-50/70 border-b border-slate-100 text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-money-bill-transfer text-pastel-peach-600"></i>
                <span>Mutasi Kas Laci Kasir (Paid-In / Paid-Out)</span>
            </div>
            <div class="divide-y divide-slate-100 text-xs font-medium">
                @forelse ($shift->getCashTransactionsList() as $ctx)
                    <div class="p-3.5 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="cute-pill text-[10px] font-bold uppercase {{ $ctx['type'] === 'paid_in' ? 'bg-pastel-mint-100 text-pastel-mint-800' : 'bg-pastel-coral-100 text-pastel-coral-800' }}">
                                {{ $ctx['type'] === 'paid_in' ? 'Kas Masuk' : 'Kas Keluar' }}
                            </span>
                            <span class="text-slate-800 font-bold">{{ $ctx['reason'] }}</span>
                        </div>
                        <div class="font-black {{ $ctx['type'] === 'paid_in' ? 'text-pastel-mint-800' : 'text-pastel-coral-800' }}">
                            {{ $ctx['type'] === 'paid_in' ? '+' : '-' }}Rp {{ number_format($ctx['amount'], 0, ',', '.') }}
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400 text-xs">Tidak ada catatan kas masuk / keluar operasional selama shift ini.</div>
                @endforelse
            </div>
        </div>

        <!-- Orders Processed -->
        <div class="cute-card overflow-hidden">
            <div class="p-4 bg-slate-50/70 border-b border-slate-100 text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-receipt text-pastel-mint-600"></i>
                <span>Daftar Penjualan Shift Ini ({{ $shift->orders->count() }} Transaksi)</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/70 uppercase text-[10px] font-bold text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-5">Invoice</th>
                            <th class="py-3.5 px-4">Waktu</th>
                            <th class="py-3.5 px-4">Metode Bayar</th>
                            <th class="py-3.5 px-4 text-right">Total</th>
                            <th class="py-3.5 px-5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach ($shift->orders as $ord)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-5 font-mono font-bold text-pastel-mint-900">{{ $ord->invoice_number }}</td>
                                <td class="py-3.5 px-4 text-slate-400">{{ $ord->created_at->format('H:i:s') }}</td>
                                <td class="py-3.5 px-4 uppercase font-bold text-slate-700">{{ $ord->payment_method }}</td>
                                <td class="py-3.5 px-4 text-right font-black text-slate-900">Rp {{ number_format($ord->total, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-5 text-center">
                                    <span class="cute-pill text-[10px] font-bold uppercase {{ $ord->payment_status === 'paid' ? 'bg-pastel-mint-100 text-pastel-mint-800' : 'bg-pastel-coral-100 text-pastel-coral-800' }}">
                                        {{ $ord->payment_status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
