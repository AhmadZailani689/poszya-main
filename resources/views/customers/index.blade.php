<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Pelanggan & Sistem Membership
                    </h2>
                    <span class="cute-pill bg-pastel-peach-100 text-pastel-peach-800 text-[10px]">
                        Loyalty & Kasbon <i class="fa-solid fa-gift ml-1"></i>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Tingkatan member, akumulasi poin loyalty belanja, dan kontrol limit pelanggan.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('customers.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-bold shadow-md shadow-emerald-700/20 transition-all hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-user-plus text-xs"></i>
                    <span>Tambah Pelanggan Baru</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4" x-data="{
        settleModal: false,
        activeCustomer: null,
        settleAmount: '',
        openSettle(cust) {
            this.activeCustomer = cust;
            this.settleAmount = cust.current_credit;
            this.settleModal = true;
        }
    }">

        <!-- Filter & Search Bar -->
        <div class="rounded-3xl p-4 bg-gradient-to-r from-white via-[#F8FCF9] to-emerald-50/70 border border-emerald-200/80 shadow-[0_10px_28px_-8px_rgba(22,101,52,0.08)] flex flex-col sm:flex-row items-center justify-between gap-3">
            <form action="{{ route('customers.index') }}" method="GET" class="flex-1 flex flex-col sm:flex-row items-center gap-3 w-full">
                <div class="relative w-full sm:w-80">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-emerald-600/70 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, no. HP, email member..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-emerald-200/80 rounded-full text-xs focus:ring-4 focus:ring-emerald-100 focus:border-emerald-600 shadow-2xs">
                </div>

                <select name="tier" class="w-full sm:w-48 py-2.5 px-4 bg-white border border-emerald-200/80 rounded-full text-xs focus:ring-4 focus:ring-emerald-100 focus:border-emerald-600 shadow-2xs">
                    <option value="">Semua Tiering</option>
                    <option value="Platinum" {{ request('tier') == 'Platinum' ? 'selected' : '' }}>Platinum</option>
                    <option value="Gold" {{ request('tier') == 'Gold' ? 'selected' : '' }}>Gold</option>
                    <option value="Silver" {{ request('tier') == 'Silver' ? 'selected' : '' }}>Silver</option>
                    <option value="Bronze" {{ request('tier') == 'Bronze' ? 'selected' : '' }}>Bronze</option>
                </select>

                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-bold shadow-md shadow-emerald-700/20 transition">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'tier']))
                    <a href="{{ route('customers.index') }}" class="px-4 py-2.5 rounded-full bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">Reset</a>
                @endif
            </form>
        </div>

        <!-- Customers Table Card -->
        <div class="cute-card overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] text-white flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-gift"></i>
                </div>
                <div>
                    <h3 class="text-sm font-black text-white">Daftar Member & Pelanggan</h3>
                    <p class="text-[11px] text-emerald-50/90">Pantau level member, poin loyalitas, dan riwayat belanja.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-emerald-50/80 uppercase text-[10px] font-bold text-emerald-900 border-b border-emerald-100">
                        <tr>
                            <th class="py-3.5 px-5">Nama Pelanggan</th>
                            <th class="py-3.5 px-4">Kontak</th>
                            <th class="py-3.5 px-4 text-center">Tier Member</th>
                            <th class="py-3.5 px-4 text-center">Poin Loyalty</th>
                            <th class="py-3.5 px-4 text-right">Saldo Kasbon</th>
                            <th class="py-3.5 px-4 text-right">Limit Kasbon</th>
                            <th class="py-3.5 px-4 text-center">Total Belanja</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($customers as $c)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-pastel-mint-200 text-pastel-mint-900 flex items-center justify-center font-bold text-xs shadow-xs">
                                            {{ strtoupper(substr($c->name, 0, 1)) }}
                                        </div>
                                        <span class="font-extrabold text-slate-900">{{ $c->name }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-800">{{ $c->phone ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $c->email ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @php
                                        $tierBadge = match($c->tier) {
                                            'Platinum' => 'bg-pastel-lavender-100 text-pastel-lavender-900 border-pastel-lavender-200',
                                            'Gold' => 'bg-pastel-butter-100 text-pastel-butter-900 border-pastel-butter-200',
                                            'Silver' => 'bg-pastel-sky-100 text-pastel-sky-900 border-pastel-sky-200',
                                            default => 'bg-pastel-peach-100 text-pastel-peach-900 border-pastel-peach-200',
                                        };
                                    @endphp
                                    <span class="cute-pill {{ $tierBadge }} border text-[9px] uppercase font-black">
                                        {{ $c->tier }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center font-black text-pastel-peach-900">
                                    <span class="cute-pill bg-pastel-butter-50 text-pastel-butter-900 border border-pastel-butter-200 text-[10px] flex items-center justify-center gap-1">
                                        <i class="fa-solid fa-coins text-pastel-butter-600"></i>
                                        <span>{{ $c->loyalty_points }}</span>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right font-black {{ $c->current_credit > 0 ? 'text-pastel-coral-800' : 'text-slate-800' }}">
                                    Rp {{ number_format($c->current_credit, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-right text-slate-500 font-medium">
                                    Rp {{ number_format($c->credit_limit, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="cute-pill bg-slate-100 text-slate-700 text-[10px]">
                                        {{ $c->orders_count }} Transaksi
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if ($c->current_credit > 0)
                                            <button @click="openSettle({{ Js::from($c) }})" class="cute-pill bg-pastel-mint-100 hover:bg-pastel-mint-200 text-pastel-mint-800 border border-pastel-mint-200 text-[10px] font-bold transition">
                                                Bayar Kasbon
                                            </button>
                                        @endif
                                        <a href="{{ route('customers.edit', $c->id) }}" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition shadow-xs">
                                            <i class="fa-solid fa-pen text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-slate-400">
                                    <div class="w-12 h-12 rounded-full bg-pastel-peach-100 text-pastel-peach-700 flex items-center justify-center text-xl mx-auto mb-2">
                                        <i class="fa-solid fa-users"></i>
                                    </div>
                                    <div class="text-xs font-bold text-slate-600">Tidak ada pelanggan terdaftar.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($customers->hasPages())
                <div class="p-4 border-t border-slate-100 bg-[#FAF8F5]/50">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>

        <!-- SETTLE KASBON MODAL -->
        <div x-show="settleModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div @click.outside="settleModal = false" class="bg-white rounded-4xl shadow-cute-lg max-w-sm w-full p-6 text-left border border-slate-100">
                <h3 class="font-black text-slate-900 text-base mb-1">Pelunasan Kasbon Member</h3>
                <p class="text-xs text-slate-400 mb-4">Pelanggan: <strong class="text-slate-800" x-text="activeCustomer?.name"></strong></p>

                <form :action="`/customers/${activeCustomer?.id}/settle-credit`" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nominal yang Dibayarkan</label>
                        <input type="number" name="amount" x-model="settleAmount" required min="1" class="w-full text-lg font-black px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500 shadow-xs">
                    </div>

                    <div class="flex justify-end space-x-2 pt-2">
                        <button type="button" @click="settleModal = false" class="px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-full">Batal</button>
                        <button type="submit" class="px-6 py-2.5 text-xs font-bold bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full shadow-cute">
                            Simpan Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
