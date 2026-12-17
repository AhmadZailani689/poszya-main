<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Audit Log & Rekam Jejak Sistem
                    </h2>
                    <span class="cute-pill bg-slate-100 text-slate-800 text-[10px]">
                        Keamanan & Otorisasi <i class="fa-solid fa-shield-halved ml-1"></i>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Jejak audit menyeluruh terhadap aksi sensitif seperti pembatalan transaksi, penyesuaian stok, buka atau tutup shift, dan login.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

        <!-- Search / Filter -->
        <div class="cute-card p-4 flex items-center justify-between">
            <form action="{{ route('audit-logs.index') }}" method="GET" class="flex items-center gap-2.5 w-full sm:w-auto">
                <input type="text" name="action" value="{{ request('action') }}" placeholder="Filter aksi, misal order.void atau shift..." class="text-xs py-2.5 px-3.5 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-[#15803D]/15 focus:border-[#15803D] w-72">
                <button type="submit" class="px-4 py-2.5 bg-gradient-to-r from-[#166534] to-[#15803D] hover:brightness-105 text-white rounded-lg text-xs font-semibold transition">
                    Cari
                </button>
                @if (request()->filled('action'))
                    <a href="{{ route('audit-logs.index') }}" class="px-3.5 py-2.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold">Reset</a>
                @endif
            </form>
        </div>

        <!-- Audit Table Card -->
        <div class="cute-card overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-emerald-50/80 via-white to-emerald-50/30 border-b border-emerald-200/75 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#166534] to-[#15803D] text-white flex items-center justify-center text-xs shrink-0">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Rekam Jejak Aktivitas Sistem</h3>
                    <p class="text-[11px] text-slate-500">Catatan lengkap aktivitas sensitif oleh pengguna dan supervisor.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-emerald-50/60 uppercase text-[10px] font-bold text-[#166534] border-b border-emerald-200/80">
                        <tr>
                            <th class="py-3.5 px-5">Waktu</th>
                            <th class="py-3.5 px-4">Aksi</th>
                            <th class="py-3.5 px-4">User Pelaksana</th>
                            <th class="py-3.5 px-4">Supervisor Otorisasi</th>
                            <th class="py-3.5 px-4">Cabang</th>
                            <th class="py-3.5 px-4">IP Address</th>
                            <th class="py-3.5 px-5">Detail Perubahan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-5 text-slate-400 text-[11px]">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="cute-pill font-mono text-[9px] font-bold uppercase
                                        @if (str_contains($log->action, 'void')) bg-pastel-coral-100 text-pastel-coral-800 border border-pastel-coral-200
                                        @elseif (str_contains($log->action, 'created')) bg-pastel-mint-100 text-pastel-mint-800 border border-pastel-mint-200
                                        @elseif (str_contains($log->action, 'closed')) bg-pastel-peach-100 text-pastel-peach-800 border border-pastel-peach-200
                                        @else bg-slate-100 text-slate-700 @endif
                                    ">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">{{ $log->user?->name ?? 'System' }}</td>
                                <td class="py-3.5 px-4 text-pastel-mint-900 font-bold">{{ $log->approver?->name ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-slate-500">{{ $log->outlet?->name ?? '-' }}</td>
                                <td class="py-3.5 px-4 font-mono text-slate-400 text-[11px]">{{ $log->ip_address ?? '-' }}</td>
                                @php
                                    $old = is_array($log->old_values) ? $log->old_values : [];
                                    $new = is_array($log->new_values) ? $log->new_values : [];
                                    $typeLabels = [
                                        'adjustment_add' => 'Tambah Stok',
                                        'adjustment_sub' => 'Kurangi Stok',
                                        'write_off_expired' => 'Write-Off Expired',
                                        'write_off_damaged' => 'Write-Off Rusak',
                                    ];
                                @endphp
                                <td class="py-3.5 px-5 text-[11px] text-slate-700 max-w-sm">
                                    @if ($log->action === 'inventory.adjustment')
                                        <div class="font-bold text-slate-900">
                                            {{ $typeLabels[$new['type'] ?? ''] ?? 'Koreksi Stok' }}:
                                            <span class="text-slate-500">{{ $old['stock_before'] ?? 0 }}</span>
                                            <i class="fa-solid fa-arrow-right text-[9px] mx-1 text-slate-400"></i>
                                            <span class="text-emerald-700">{{ $new['stock_after'] ?? 0 }}</span>
                                        </div>
                                        @if (! empty($new['reason']))
                                            <div class="text-[10px] text-slate-500 mt-0.5">Alasan: {{ $new['reason'] }}</div>
                                        @endif
                                    @elseif ($log->action === 'shift.opened')
                                        <div class="font-bold text-slate-800">
                                            Buka Shift — Modal Awal: Rp {{ number_format((float) ($new['start_cash'] ?? 0), 0, ',', '.') }}
                                        </div>
                                    @elseif ($log->action === 'shift.closed')
                                        <div class="font-bold text-slate-800">
                                            Tutup Shift — Kas Sistem: Rp {{ number_format((float) ($new['expected_cash'] ?? 0), 0, ',', '.') }} |
                                            Aktual: Rp {{ number_format((float) ($new['actual_cash'] ?? 0), 0, ',', '.') }}
                                        </div>
                                        <div class="text-[10px] text-slate-500 mt-0.5">
                                            Selisih: Rp {{ number_format((float) ($new['variance'] ?? 0), 0, ',', '.') }}
                                        </div>
                                    @elseif ($log->action === 'order.created')
                                        <div class="font-bold text-slate-800">
                                            Struk {{ $new['invoice_number'] ?? '-' }} — Rp {{ number_format((float) ($new['total'] ?? 0), 0, ',', '.') }}
                                            <span class="uppercase text-[10px] text-slate-500">· {{ $new['payment_method'] ?? 'cash' }}</span>
                                        </div>
                                    @elseif ($log->action === 'order.void')
                                        <div class="font-bold text-rose-700">Transaksi Dibatalkan</div>
                                        @if (! empty($new['reason']))
                                            <div class="text-[10px] text-slate-500 mt-0.5">Alasan: {{ $new['reason'] }}</div>
                                        @endif
                                    @elseif (str_starts_with($log->action, 'attendance.'))
                                        <div class="font-semibold text-slate-600">
                                            {{ $log->action === 'attendance.clock_in' ? 'Absen masuk berhasil dicatat' : 'Absen pulang berhasil dicatat' }}
                                        </div>
                                    @elseif ($log->action === 'product.deleted')
                                        <div class="font-bold text-rose-700">
                                            Produk dihapus: {{ $old['name'] ?? '-' }}
                                        </div>
                                    @elseif (! empty($new) || ! empty($old))
                                        <div class="space-y-0.5">
                                            @foreach ($new as $k => $v)
                                                @if (! is_array($v))
                                                    <div><span class="font-bold text-slate-500">{{ ucfirst(str_replace('_', ' ', $k)) }}:</span> {{ $v }}</div>
                                                @endif
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-slate-400">Aktivitas tercatat</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-400">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center text-xl mx-auto mb-2">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </div>
                                    <div class="text-xs font-bold text-slate-600">Belum ada catatan aktivitas.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="p-4 border-t border-slate-200/80 bg-slate-50/70">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
