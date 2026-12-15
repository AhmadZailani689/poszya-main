<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'POSZYA') }} — Galeri Etham Nusantara</title>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 bg-[#F3F6F4] min-h-screen flex items-center justify-center p-4 sm:p-6 selection:bg-emerald-100 selection:text-emerald-950">
        <div class="w-full max-w-4xl bg-white rounded-2xl border border-slate-200/90 shadow-[0_18px_45px_-18px_rgba(15,23,42,0.14)] overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- Left Brand & Identity Panel (Desktop) -->
            <div class="hidden lg:flex lg:col-span-5 bg-gradient-to-b from-[#133A22] via-[#174A2B] to-[#1D5B35] text-white p-9 flex-col justify-between relative overflow-hidden">
                <div
                    class="absolute inset-0 opacity-[0.07] pointer-events-none"
                    style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 28px 28px;"
                ></div>

                <div class="relative z-10 space-y-6">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-xl bg-white p-0.5 shadow-sm shrink-0 overflow-hidden">
                            <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center rounded-[10px]">
                        </div>
                        <div class="min-w-0">
                            <div class="text-base font-extrabold tracking-tight text-white leading-tight">POSZYA</div>
                            <div class="text-xs font-medium text-emerald-100/90 truncate">Galeri Etham Nusantara</div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-white/15 space-y-2.5">
                        <p class="text-[11px] font-semibold uppercase tracking-widest text-emerald-200/80">
                            Oleh-Oleh Khas Kalimantan Timur
                        </p>
                        <h2 class="text-xl font-bold leading-snug text-white">
                            Sistem Kasir & Manajemen Operasional Toko
                        </h2>
                        <p class="text-xs leading-relaxed text-emerald-100/80">
                            Kelola transaksi penjualan kasir, pemantauan stok batch FEFO, pengadaan supplier, hingga pembukuan bulanan cabang secara terstruktur.
                        </p>
                    </div>
                </div>

                <div class="relative z-10 space-y-4 pt-6 border-t border-white/15">
                    <ul class="space-y-2.5 text-xs text-emerald-50/90">
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-check text-[10px] text-emerald-300 w-3.5"></i>
                            <span>Transaksi Kasir & Rekap Shift Terukur</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-check text-[10px] text-emerald-300 w-3.5"></i>
                            <span>Kontrol Stok FEFO & Purchase Order</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fa-solid fa-check text-[10px] text-emerald-300 w-3.5"></i>
                            <span>Pembukuan & Laporan Keuangan Bulanan</span>
                        </li>
                    </ul>

                    <div class="text-[11px] text-emerald-200/60 pt-2">
                        &copy; {{ date('Y') }} Galeri Etham Nusantara
                    </div>
                </div>
            </div>

            <!-- Right Form Workspace -->
            <div class="lg:col-span-7 bg-white p-7 sm:p-10 flex flex-col justify-center">
                <!-- Mobile Brand Header -->
                <div class="flex lg:hidden items-center gap-3 pb-6 mb-6 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-xl border border-slate-200 overflow-hidden shrink-0">
                        <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center">
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-900">POSZYA · Galeri Etham Nusantara</div>
                        <div class="text-[11px] text-slate-500">Sistem Kasir & Manajemen Toko</div>
                    </div>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
