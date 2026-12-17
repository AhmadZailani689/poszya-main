@php
    $user = Auth::user();
    $role = $user?->role ?? 'staff';
    $isManager = in_array($role, ['admin', 'supervisor'], true);
    $isWarehouseOrManager = in_array($role, ['admin', 'supervisor', 'warehouse'], true);

    $roleLabels = [
        'admin' => 'Administrator',
        'supervisor' => 'Supervisor',
        'cashier' => 'Kasir',
        'warehouse' => 'Staf Gudang',
    ];
    $roleDisplay = $roleLabels[$role] ?? ucfirst($role);

    $navGroups = [
        [
            'title' => 'Utama',
            'items' => array_values(array_filter([
                [
                    'label' => 'Ringkasan Bisnis',
                    'route' => route('dashboard'),
                    'active' => request()->routeIs('dashboard'),
                    'icon' => 'fa-chart-pie',
                    'show' => true,
                ],
                [
                    'label' => 'Laporan & Pembukuan',
                    'route' => route('reports.monthly'),
                    'active' => request()->routeIs('reports.*'),
                    'icon' => 'fa-book-open',
                    'show' => $isManager,
                ],
            ], fn (array $item): bool => $item['show'])),
        ],
        [
            'title' => 'Katalog & Inventori',
            'items' => array_values(array_filter([
                [
                    'label' => 'Katalog Produk',
                    'route' => route('products.index'),
                    'active' => request()->routeIs('products.*'),
                    'icon' => 'fa-box-open',
                    'show' => true,
                ],
                [
                    'label' => 'Stok FEFO & Opname',
                    'route' => route('inventory.index'),
                    'active' => request()->routeIs('inventory.*'),
                    'icon' => 'fa-boxes-stacked',
                    'show' => $isWarehouseOrManager,
                ],
                [
                    'label' => 'Belanja Kulakan',
                    'route' => route('purchases.index'),
                    'active' => request()->routeIs('purchases.*'),
                    'icon' => 'fa-truck-ramp-box',
                    'show' => $isWarehouseOrManager,
                ],
            ], fn (array $item): bool => $item['show'])),
        ],
        [
            'title' => 'Operasional',
            'items' => [
                [
                    'label' => 'Shift & Rekap Kas',
                    'route' => route('shifts.index'),
                    'active' => request()->routeIs('shifts.*'),
                    'icon' => 'fa-receipt',
                ],
                [
                    'label' => 'Presensi Tim',
                    'route' => route('attendance.index'),
                    'active' => request()->routeIs('attendance.*'),
                    'icon' => 'fa-user-check',
                ],
                [
                    'label' => 'Promo & Voucher',
                    'route' => route('promotions.index'),
                    'active' => request()->routeIs('promotions.*'),
                    'icon' => 'fa-tags',
                ],
            ],
        ],
    ];

    if ($isManager) {
        $navGroups[] = [
            'title' => 'Pengaturan',
            'items' => [
                [
                    'label' => 'Daftar Cabang Toko',
                    'route' => route('outlets.index'),
                    'active' => request()->routeIs('outlets.*'),
                    'icon' => 'fa-store',
                ],
                [
                    'label' => 'Kelola Akun Tim',
                    'route' => route('users.index'),
                    'active' => request()->routeIs('users.*'),
                    'icon' => 'fa-user-shield',
                ],
                [
                    'label' => 'Jejak Aktivitas',
                    'route' => route('audit-logs.index'),
                    'active' => request()->routeIs('audit-logs.*'),
                    'icon' => 'fa-clock-rotate-left',
                ],
            ],
        ];
    }
@endphp

<!-- DESKTOP SIDEBAR -->
<aside class="hidden lg:flex w-64 xl:w-[260px] bg-white border-r border-emerald-200/75 flex-col h-screen sticky top-0 shrink-0 z-30 select-none overflow-hidden">

    <!-- Top Emerald Green Trim -->
    <div class="h-[3px] w-full shrink-0 bg-gradient-to-r from-[#166534] via-[#15803D] to-[#16A34A]"></div>

    <div class="flex-1 min-h-0 flex flex-col px-3 pt-3 pb-2.5 justify-between gap-2">

        <!-- Brand Identity Header -->
        <div class="shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-2.5 rounded-xl bg-gradient-to-br from-[#166534] via-[#15803D] to-[#16A34A] text-white shadow-sm transition-all hover:brightness-105">
                <div class="w-9 h-9 rounded-lg bg-white p-0.5 shadow-xs shrink-0 overflow-hidden">
                    <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center rounded-[6px]">
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-white font-bold text-sm tracking-tight leading-tight">POSZYA</span>
                    <span class="text-[11px] font-medium text-emerald-50/95 truncate">Galeri Etham Nusantara</span>
                </div>
            </a>

            <!-- Highlighted POS Terminal Button (Cashier Only) -->
            @role('cashier')
                <div class="mt-2.5">
                    <a href="{{ route('pos.terminal') }}" class="w-full px-3 py-2.5 rounded-lg transition-all flex items-center justify-between {{ request()->routeIs('pos.*') ? 'bg-gradient-to-r from-[#166534] to-[#15803D] text-white font-semibold shadow-sm' : 'bg-emerald-50 hover:bg-emerald-100/80 text-[#166534] border border-emerald-200 font-semibold' }}">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <i class="fa-solid fa-cash-register text-xs shrink-0 {{ request()->routeIs('pos.*') ? 'text-emerald-100' : 'text-[#15803D]' }}"></i>
                            <div class="min-w-0">
                                <div class="text-xs leading-tight truncate">Terminal Kasir</div>
                                <div class="text-[10px] {{ request()->routeIs('pos.*') ? 'text-emerald-100' : 'text-emerald-700' }} font-medium truncate">Proses Transaksi</div>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right text-[10px] opacity-75 shrink-0"></i>
                    </a>
                </div>
            @endrole
        </div>

        <!-- Scrollable Navigation Menu -->
        <nav aria-label="Menu Navigasi Utama" class="flex-1 min-h-0 overflow-y-auto sidebar-scroll pr-1 space-y-2.5 py-1">
            @foreach ($navGroups as $group)
                <div>
                    <div class="px-2.5 mb-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700/70">
                            {{ $group['title'] }}
                        </span>
                    </div>

                    <div class="space-y-0.5">
                        @foreach ($group['items'] as $item)
                            <a
                                href="{{ $item['route'] }}"
                                class="group w-full flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg text-[12.5px] transition-all {{ $item['active'] ? 'bg-gradient-to-r from-[#166534] to-[#15803D] text-white font-semibold shadow-xs' : 'text-slate-600 hover:text-[#166534] hover:bg-emerald-50/80 font-medium' }}"
                            >
                                <i class="fa-solid {{ $item['icon'] }} w-4 text-center text-xs shrink-0 {{ $item['active'] ? 'text-emerald-100' : 'text-slate-400 group-hover:text-[#15803D]' }}"></i>
                                <span class="truncate">{!! $item['label'] !!}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        <!-- Bottom Section: User Profile & Quick Logout -->
        <div class="pt-2 border-t border-emerald-100 shrink-0">
            <div class="flex items-center justify-between gap-2 p-2 bg-emerald-50/60 rounded-xl border border-emerald-200/75">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#166534] to-[#15803D] text-white flex items-center justify-center font-bold text-xs shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-slate-900 truncate leading-tight">{{ $user->name }}</div>
                        <div class="text-[10px] font-medium text-emerald-700 truncate leading-tight">{{ $roleDisplay }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button
                        type="submit"
                        title="Keluar Akun"
                        class="w-7 h-7 rounded-lg bg-white hover:bg-rose-50 border border-emerald-200/80 hover:border-rose-200 text-slate-400 hover:text-rose-600 flex items-center justify-center transition"
                    >
                        <i class="fa-solid fa-arrow-right-from-bracket text-[11px]"></i>
                    </button>
                </form>
            </div>
        </div>

    </div>
</aside>


<!-- MOBILE SLIDE-OVER SIDEBAR -->
<div x-show="mobileSidebarOpen" x-cloak class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
    <div x-show="mobileSidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileSidebarOpen = false"
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs"></div>

    <div class="fixed inset-0 flex z-50">
        <div x-show="mobileSidebarOpen"
             x-transition:enter="transition ease-in-out duration-200 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-200 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative mr-14 flex w-full max-w-xs flex-1">

            <div class="w-full bg-white flex flex-col justify-between h-full shadow-xl overflow-hidden">
                <div class="h-[3px] w-full shrink-0 bg-gradient-to-r from-[#166534] via-[#15803D] to-[#16A34A]"></div>

                <div class="flex-1 min-h-0 flex flex-col p-4 justify-between gap-3">
                    <!-- Mobile Header -->
                    <div class="shrink-0">
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-gradient-to-br from-[#166534] via-[#15803D] to-[#16A34A] text-white shadow-sm">
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-lg bg-white p-0.5 shrink-0 overflow-hidden">
                                    <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center rounded-[6px]">
                                </div>
                                <div class="min-w-0">
                                    <span class="text-white font-bold text-sm block leading-tight">POSZYA</span>
                                    <p class="text-[10px] text-emerald-50 font-medium truncate">Galeri Etham Nusantara</p>
                                </div>
                            </div>
                            <button @click="mobileSidebarOpen = false" class="w-8 h-8 rounded-lg bg-white/15 hover:bg-white/25 text-white flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-xmark text-sm"></i>
                            </button>
                        </div>

                        @role('cashier')
                            <div class="mt-3">
                                <a href="{{ route('pos.terminal') }}" class="w-full px-3 py-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-[#166534] font-semibold text-xs flex items-center justify-between">
                                    <span class="flex items-center gap-2"><i class="fa-solid fa-cash-register"></i> Terminal Kasir</span>
                                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                </a>
                            </div>
                        @endrole
                    </div>

                    <!-- Mobile Navigation Links -->
                    <nav class="flex-1 min-h-0 overflow-y-auto sidebar-scroll pr-1 space-y-3 py-1">
                        @foreach ($navGroups as $group)
                            <div>
                                <div class="px-2.5 mb-1">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700/70">{{ $group['title'] }}</span>
                                </div>
                                <div class="space-y-0.5">
                                    @foreach ($group['items'] as $item)
                                        <a href="{{ $item['route'] }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs {{ $item['active'] ? 'bg-gradient-to-r from-[#166534] to-[#15803D] text-white font-semibold' : 'text-slate-700 hover:bg-emerald-50/80 hover:text-[#166534] font-medium' }}">
                                            <i class="fa-solid {{ $item['icon'] }} w-4 text-center {{ $item['active'] ? 'text-emerald-100' : 'text-slate-400' }}"></i>
                                            <span class="truncate">{!! $item['label'] !!}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </nav>

                    <!-- Mobile User Bottom -->
                    <div class="pt-3 border-t border-emerald-100 shrink-0">
                        <div class="flex items-center justify-between p-2 rounded-xl bg-emerald-50/60 border border-emerald-200/75 mb-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#166534] to-[#15803D] text-white flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-xs text-slate-900 truncate">{{ $user->name }}</div>
                                    <div class="text-[10px] text-emerald-700 font-medium">{{ $roleDisplay }}</div>
                                </div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold text-xs rounded-lg transition flex items-center justify-center gap-2">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar Akun
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
