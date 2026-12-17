<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Riwayat Shift & Rekonsiliasi Kas
                    </h2>
                    <span class="cute-pill bg-pastel-butter-100 text-pastel-butter-800 text-[10px]">
                        Laci Kasir <i class="fa-solid fa-cash-register ml-1"></i>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Pemantauan siklus kasir, modal awal kas, ekspektasi kas sistem, dan selisih kas.</p>
            </div>
            @role('cashier')
                <div class="flex items-center gap-2">
                    <a href="{{ route('pos.terminal') }}" class="px-4 py-2 bg-gradient-to-r from-[#166534] to-[#15803D] hover:brightness-105 text-white rounded-lg text-xs font-semibold shadow-xs transition flex items-center gap-2">
                        <i class="fa-solid fa-desktop text-xs"></i>
                        <span>Buka Terminal POS</span>
                    </a>
                </div>
            @endrole
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="cute-card overflow-hidden">
            <div class="px-5 py-3.5 bg-gradient-to-r from-emerald-50/80 via-white to-emerald-50/30 border-b border-emerald-200/75">
                <h3 class="text-sm font-bold text-slate-900">Rekap Shift & Laci Kasir</h3>
                <p class="text-[11px] text-slate-500">Pantau pembukaan modal awal, uang masuk sistem, dan selisih kas per shift.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-emerald-50/60 uppercase text-[10px] font-bold text-[#166534] border-b border-emerald-200/80">
                        <tr>
                            <th class="py-3.5 px-5">ID Shift</th>
                            <th class="py-3.5 px-4">Kasir</th>
                            <th class="py-3.5 px-4">Buka Shift</th>
                            <th class="py-3.5 px-4">Tutup Shift</th>
                            <th class="py-3.5 px-4 text-right">Modal Awal</th>
                            <th class="py-3.5 px-4 text-right">Fisik Dihitung</th>
                            <th class="py-3.5 px-4 text-right">Ekspektasi Kas</th>
                            <th class="py-3.5 px-4 text-center">Selisih Kas</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($shifts as $s)
                            @php
                                $var = $s->variance ?? 0;
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-5 font-mono font-bold text-pastel-mint-900">#{{ $s->id }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-pastel-peach-200 text-slate-800 flex items-center justify-center font-bold text-xs shadow-xs">
                                            {{ strtoupper(substr($s->user->name, 0, 1)) }}
                                        </div>
                                        <span class="font-extrabold text-slate-900">{{ $s->user->name }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-500">{{ $s->opened_at->format('d/m/Y H:i') }}</td>
                                <td class="py-3.5 px-4 text-slate-500">{{ $s->closed_at ? $s->closed_at->format('d/m/Y H:i') : '-' }}</td>
                                <td class="py-3.5 px-4 text-right font-medium">Rp {{ number_format($s->start_cash, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4 text-right font-black text-slate-900">
                                    {{ $s->end_cash_actual !== null ? 'Rp ' . number_format($s->end_cash_actual, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-right text-slate-500">
                                    {{ $s->end_cash_system !== null ? 'Rp ' . number_format($s->end_cash_system, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if ($s->status === 'closed')
                                        @if ($var == 0)
                                            <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-800 text-[10px]">Sesuai</span>
                                        @elseif ($var > 0)
                                            <span class="cute-pill bg-pastel-sky-100 text-pastel-sky-800 text-[10px]">+Rp {{ number_format($var, 0, ',', '.') }}</span>
                                        @else
                                            <span class="cute-pill bg-pastel-coral-100 text-pastel-coral-800 text-[10px]">-Rp {{ number_format(abs($var), 0, ',', '.') }}</span>
                                        @endif
                                    @else
                                        <span class="cute-pill bg-slate-100 text-slate-400 text-[10px]">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if ($s->status === 'open')
                                        <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-800 border border-pastel-mint-200 text-[10px]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-pastel-mint-500 animate-pulse"></span>
                                            Sedang Aktif
                                        </span>
                                    @else
                                        <span class="cute-pill bg-slate-100 text-slate-600 text-[10px]">Tutup</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('shifts.show', $s->id) }}" title="Detail Shift" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition shadow-xs">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </a>
                                        @if ($s->status === 'closed')
                                            <a href="{{ route('shifts.z-report', $s->id) }}" target="_blank" title="Cetak Z-Report" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-pastel-peach-100 text-slate-700 hover:text-pastel-peach-800 flex items-center justify-center transition shadow-xs">
                                                <i class="fa-solid fa-receipt text-xs"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-10 text-slate-400">
                                    <div class="w-12 h-12 rounded-full bg-pastel-butter-100 text-pastel-butter-700 flex items-center justify-center text-xl mx-auto mb-2">
                                        <i class="fa-solid fa-receipt"></i>
                                    </div>
                                    <div class="text-xs font-bold text-slate-600">Belum ada riwayat shift kasir.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($shifts->hasPages())
                <div class="p-4 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $shifts->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
