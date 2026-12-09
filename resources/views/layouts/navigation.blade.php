@php
    $user = Auth::user();
    $role = $user?->role ?? 'staff';
    $isCashier = $role === 'cashier';
    $isManager = in_array($role, ['admin', 'supervisor'], true);
    $isWarehouseOrManager = in_array($role, ['admin', 'supervisor', 'warehouse'], true);

    $roleLabels = [
        'admin' => 'Admin Utama',
        'supervisor' => 'Supervisor',
        'cashier' => 'Kasir',
        'warehouse' => 'Staf Gudang',
    ];
    $roleDisplay = $roleLabels[$role] ?? ucfirst($role);

    $navGroups = [
        [
            'title' => 'Pantau Bisnis',
            'items' => array_values(array_filter([
                [
                    'label' => 'Cek Cuan & Omzet',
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
            'title' => 'Katalog & Gudang',
            'items' => array_values(array_filter([
                [
                    'label' => 'Katalog Menu Jualan',
                    'route' => route('products.index'),
                    'active' => request()->routeIs('products.*'),
                    'icon' => 'fa-utensils',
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
            'title' => 'Operasional Kasir',
            'items' => [
                [
                    'label' => 'Shift & Rekap Cuan',
                    'route' => route('shifts.index'),
                    'active' => request()->routeIs('shifts.*'),
                    'icon' => 'fa-receipt',
                ],
                [
                    'label' => 'Absen Selfie Tim',
                    'route' => route('attendance.index'),
                    'active' => request()->routeIs('attendance.*'),
                    'icon' => 'fa-camera',
                ],
                [
                    'label' => 'Voucher & Diskonan',
                    'route' => route('promotions.index'),
                    'active' => request()->routeIs('promotions.*'),
                    'icon' => 'fa-tags',
                ],
            ],
        ],
    ];

    if ($isManager) {
        $navGroups[] = [
            'title' => 'Pengaturan Toko',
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

<!-- DESKTOP SIDEBAR: TEMA HIJAU & PUTIH GALERI ETHAM NUSANTARA -->
<aside class="hidden lg:flex w-64 xl:w-[272px] bg-gradient-to-b from-white via-[#F9FDFA] to-[#EEF8F0] border-r border-emerald-200/70 flex-col h-screen sticky top-0 shrink-0 z-30 shadow-[6px_0_28px_rgba(22,101,52,0.06)] select-none overflow-hidden">

    <!-- Top Green Gradient Accent Strip -->
    <div class="h-1.5 w-full shrink-0 bg-gradient-to-r from-[#14532D] via-[#16A34A] to-[#22C55E]"></div>

    <div class="flex-1 min-h-0 flex flex-col px-3.5 pt-3.5 pb-3 justify-between gap-2.5">

        <!-- Brand Logo & Identity Card -->
        <div class="shrink-0">
            <a href="{{ route('dashboard') }}" class="relative overflow-hidden flex items-center gap-3 p-3 rounded-2xl bg-gradient-to-br from-[#14532D] via-[#166534] to-[#16A34A] border border-emerald-700/40 shadow-[0_10px_24px_-8px_rgba(22,101,52,0.45)] group transition-all hover:shadow-[0_14px_28px_-8px_rgba(22,101,52,0.55)]">
                <!-- Subtle White Geometric Watermark -->
                <svg class="absolute -right-3 -bottom-3 w-16 h-16 text-white/10 pointer-events-none" viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">
                    <path d="M32 4L42 18L56 28L42 38L32 52L22 38L8 28L22 18Z" />
                    <circle cx="32" cy="28" r="5" fill="#FFFFFF" opacity="0.3" />
                </svg>

                <div class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-white/60 bg-white shadow-sm group-hover:scale-105 transition-transform shrink-0">
                    <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center scale-105">
                </div>

                <div class="flex flex-col min-w-0 relative z-10">
                    <div class="flex items-center gap-1.5">
                        <span class="text-white font-black text-[15px] tracking-tight leading-none">POSZYA</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[9px] font-black tracking-wider bg-white/20 text-white border border-white/30">ETHAM</span>
                    </div>
                    <span class="text-[11px] font-bold text-emerald-50 truncate mt-0.5">Galeri Etham Nusantara</span>
                    <span class="text-[9px] font-semibold tracking-wide text-emerald-100/90 uppercase truncate">Oleh-Oleh Khas Kaltim</span>
                </div>
            </a>

            <!-- Highlighted Terminal POS Primary Button (Cashier Only) -->
            @role('cashier')
                <div class="mt-2.5">
                    <a href="{{ route('pos.terminal') }}" class="w-full p-2.5 rounded-2xl transition-all duration-200 flex items-center justify-between group active:scale-95 {{ request()->routeIs('pos.*') ? 'bg-gradient-to-r from-[#14532D] via-[#15803D] to-[#22C55E] text-white shadow-md shadow-emerald-700/25 ring-1 ring-emerald-400/40' : 'bg-gradient-to-r from-emerald-50 to-white hover:from-emerald-100/80 hover:to-emerald-50 text-emerald-950 border border-emerald-200/80' }}">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs transition-transform group-hover:scale-105 shrink-0 {{ request()->routeIs('pos.*') ? 'bg-white/20 text-white' : 'bg-white text-emerald-700 shadow-xs border border-emerald-200' }}">
                                <i class="fa-solid fa-cash-register"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="font-extrabold text-xs truncate">Meja Kasir Sat-Set</div>
                                <div class="text-[10px] {{ request()->routeIs('pos.*') ? 'text-emerald-100' : 'text-emerald-700' }} font-bold truncate">Gas Layani Order</div>
                            </div>
                        </div>
                        <span class="w-2 h-2 rounded-full shrink-0 {{ request()->routeIs('pos.*') ? 'bg-white' : 'bg-emerald-500' }} animate-pulse"></span>
                    </a>
                </div>
            @endrole
        </div>

        <!-- Scrollable Navigation Menu -->
        <nav aria-label="Menu Navigasi Utama" class="flex-1 min-h-0 overflow-y-auto sidebar-scroll pr-1 space-y-2.5 pb-1">
            @foreach ($navGroups as $group)
                <div>
                    <div class="flex items-center gap-1.5 px-2 mb-1">
                        <span class="w-1.5 h-1.5 rotate-45 bg-emerald-500 rounded-[1px] shrink-0"></span>
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.11em] text-emerald-800/80 truncate">
                            {{ $group['title'] }}
                        </span>
                        <span class="flex-1 h-px bg-gradient-to-r from-emerald-300/60 to-transparent"></span>
                    </div>

                    <div class="space-y-0.5">
                        @foreach ($group['items'] as $item)
                            <a
                                href="{{ $item['route'] }}"
                                class="group w-full flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-xl text-[12px] transition-all duration-150 active:scale-[0.98] {{ $item['active'] ? 'bg-gradient-to-r from-[#14532D] via-[#15803D] to-[#22C55E] text-white font-bold shadow-sm shadow-emerald-700/20' : 'text-slate-600 hover:text-emerald-950 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-white font-semibold' }}"
                            >
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-[26px] h-[26px] rounded-lg flex items-center justify-center text-[11px] transition-colors shrink-0 {{ $item['active'] ? 'bg-white/20 text-white' : 'bg-emerald-50/90 text-emerald-700 group-hover:bg-emerald-600 group-hover:text-white' }}">
                                        <i class="fa-solid {{ $item['icon'] }}"></i>
                                    </div>
                                    <span class="truncate">{!! $item['label'] !!}</span>
                                </div>
                                @if ($item['active'])
                                    <span class="w-1.5 h-1.5 rotate-45 bg-white rounded-[1px] shrink-0 mr-0.5"></span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        <!-- Bottom Section: User Profile & Quick Logout -->
        <div class="pt-2 border-t border-emerald-200/60 shrink-0">
            <div class="flex items-center justify-between gap-2 p-2 bg-gradient-to-r from-emerald-50/90 to-white rounded-2xl border border-emerald-200/70 shadow-2xs">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#14532D] to-[#22C55E] text-white ring-2 ring-emerald-200 flex items-center justify-center font-black text-xs shadow-xs shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-black text-emerald-950 truncate leading-tight">{{ $user->name }}</div>
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 leading-tight">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ $roleDisplay }}
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button
                        type="submit"
                        title="Keluar Akun"
                        class="w-8 h-8 rounded-xl bg-white hover:bg-rose-50 border border-emerald-200/80 hover:border-rose-200 text-emerald-600 hover:text-rose-600 flex items-center justify-center transition shadow-2xs"
                    >
                        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                    </button>
                </form>
            </div>
        </div>

    </div>
</aside>


<!-- MOBILE SLIDE-OVER SIDEBAR (Responsive Drawer) -->
<div x-show="mobileSidebarOpen" x-cloak class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
    <div x-show="mobileSidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileSidebarOpen = false"
         class="fixed inset-0 bg-emerald-950/30 backdrop-blur-xs"></div>

    <div class="fixed inset-0 flex z-50">
        <div x-show="mobileSidebarOpen"
             x-transition:enter="transition ease-in-out duration-200 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-200 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative mr-14 flex w-full max-w-xs flex-1">

            <div class="w-full bg-gradient-to-b from-white via-[#F9FDFA] to-[#EEF8F0] flex flex-col justify-between h-full shadow-cute-lg overflow-hidden">
                <div class="h-1.5 w-full shrink-0 bg-gradient-to-r from-[#14532D] via-[#16A34A] to-[#22C55E]"></div>

                <div class="flex-1 min-h-0 flex flex-col p-4 justify-between gap-3">
                    <!-- Mobile Logo & Close Button -->
                    <div class="shrink-0">
                        <div class="flex items-center justify-between p-2.5 rounded-2xl bg-gradient-to-br from-[#14532D] via-[#166534] to-[#16A34A] border border-emerald-700/40 shadow-sm">
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-full overflow-hidden ring-2 ring-white/50 bg-white shadow-xs shrink-0">
                                    <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center scale-105">
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-white font-black text-sm">POSZYA</span>
                                        <span class="px-1.5 py-0.5 rounded-md text-[8px] font-black bg-white/20 text-white border border-white/30">ETHAM</span>
                                    </div>
                                    <p class="text-[10px] text-emerald-50 font-bold truncate">Galeri Etham Nusantara · Kaltim</p>
                                </div>
                            </div>
                            <button @click="mobileSidebarOpen = false" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-xmark text-sm"></i>
                            </button>
                        </div>

                        <!-- Terminal Highlight Mobile (Cashier Only) -->
                        @role('cashier')
                            <div class="mt-3">
                                <a href="{{ route('pos.terminal') }}" class="w-full p-2.5 rounded-2xl bg-gradient-to-r from-[#14532D] to-[#22C55E] text-white font-extrabold text-xs shadow-sm flex items-center justify-between">
                                    <span class="flex items-center gap-2"><i class="fa-solid fa-cash-register text-emerald-100"></i> Meja Kasir Sat-Set</span>
                                    <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                                </a>
                            </div>
                        @endrole
                    </div>

                    <!-- Mobile Navigation Links -->
                    <nav class="flex-1 min-h-0 overflow-y-auto sidebar-scroll pr-1 space-y-3 py-1">
                        @foreach ($navGroups as $group)
                            <div>
                                <div class="flex items-center gap-1.5 px-2 mb-1">
                                    <span class="w-1.5 h-1.5 rotate-45 bg-emerald-500 rounded-[1px] shrink-0"></span>
                                    <span class="text-[10px] font-extrabold uppercase tracking-[0.11em] text-emerald-800/80">{{ $group['title'] }}</span>
                                    <span class="flex-1 h-px bg-gradient-to-r from-emerald-300/60 to-transparent"></span>
                                </div>
                                <div class="space-y-0.5">
                                    @foreach ($group['items'] as $item)
                                        <a href="{{ $item['route'] }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs {{ $item['active'] ? 'bg-gradient-to-r from-[#14532D] to-[#22C55E] text-white font-bold shadow-xs' : 'text-slate-700 hover:bg-emerald-50 font-semibold' }}">
                                            <i class="fa-solid {{ $item['icon'] }} w-4 text-center {{ $item['active'] ? 'text-white' : 'text-emerald-700' }}"></i>
                                            <span class="truncate">{!! $item['label'] !!}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </nav>

                    <!-- Mobile User Bottom -->
                    <div class="pt-3 border-t border-emerald-200/60 shrink-0">
                        <div class="flex items-center justify-between p-2 rounded-2xl bg-gradient-to-r from-emerald-50/90 to-white border border-emerald-200/70 mb-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#14532D] to-[#22C55E] text-white ring-2 ring-emerald-200 flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-black text-xs text-emerald-950 truncate">{{ $user->name }}</div>
                                    <div class="text-[10px] text-emerald-700 font-bold">{{ $roleDisplay }}</div>
                                </div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl transition flex items-center justify-center gap-2">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar Akun
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
