<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'POSZYA') }} - Aplikasi Kasir Sat-Set</title>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans antialiased text-slate-800 bg-gradient-to-br from-[#F3FAF4] via-white to-[#EAF6EC] h-screen overflow-hidden flex" x-data="{ mobileSidebarOpen: false }">

        <!-- PERMANENT DESKTOP & MOBILE SIDEBAR -->
        @include('layouts.navigation')

        <!-- MAIN CONTENT WORKSPACE -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">

            <!-- Mobile Top Bar (Only visible on screens < lg) -->
            <div class="lg:hidden shrink-0 z-20 shadow-xs bg-gradient-to-r from-white via-[#F7FCF8] to-[#ECF8EF] backdrop-blur-md border-b border-emerald-200/70">
                <div class="h-1 w-full bg-gradient-to-r from-[#14532D] via-[#16A34A] to-[#22C55E]"></div>
                <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                    <div class="flex items-center space-x-2.5 min-w-0">
                        <button @click="mobileSidebarOpen = true" class="w-9 h-9 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 text-emerald-800 flex items-center justify-center transition shadow-2xs shrink-0">
                            <i class="fa-solid fa-bars-staggered text-sm"></i>
                        </button>
                        <div class="flex items-center space-x-2 min-w-0">
                            <div class="w-8 h-8 rounded-full overflow-hidden ring-2 ring-emerald-500/35 bg-white shadow-xs shrink-0">
                                <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center scale-105">
                            </div>
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="font-black text-emerald-950 text-sm tracking-tight">POSZYA</span>
                                <span class="px-1.5 py-0.5 rounded-md text-[8px] font-black bg-emerald-100 text-emerald-800 border border-emerald-200">ETHAM</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2 shrink-0">
                        @if (Auth::user()->outlet)
                            <span class="cute-pill bg-white text-emerald-900 border border-emerald-200 text-[10px] max-w-[170px] truncate shadow-2xs">
                                <i class="fa-solid fa-location-dot mr-1 text-emerald-600"></i>
                                <span class="truncate">{{ Auth::user()->outlet->name }}</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Page Heading Bar (Desktop/Tablet) -->
            @isset($header)
                <header class="relative overflow-hidden bg-gradient-to-r from-white via-[#F7FCF8] to-[#EBF7EE] backdrop-blur-md border-b border-emerald-200/70 shadow-[0_4px_20px_-6px_rgba(22,101,52,0.08)] shrink-0">
                    <!-- Matching Continuous Top Green Gradient Strip (Desktop) -->
                    <div class="hidden lg:block h-1.5 w-full bg-gradient-to-r from-[#14532D] via-[#16A34A] to-[#22C55E]"></div>

                    <!-- Subtle Green-White Geometric Watermark -->
                    <svg class="hidden sm:block absolute right-6 -bottom-4 w-24 h-24 text-emerald-500/10 pointer-events-none" viewBox="0 0 80 80" fill="currentColor" aria-hidden="true">
                        <path d="M40 6L52 24L70 36L52 48L40 66L28 48L10 36L28 24Z" />
                        <path d="M40 18L47 29L58 36L47 43L40 54L33 43L22 36L33 29Z" fill="#14532D" opacity="0.25" />
                    </svg>

                    <div class="relative z-10 px-4 sm:px-6 lg:px-8 py-3.5">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Global Alert Messages -->
            @if (session('success') || session('error'))
                <div class="px-4 sm:px-6 lg:px-8 w-full mt-4 shrink-0">
                    @if (session('success'))
                        <div class="mb-4 bg-pastel-mint-50 border border-pastel-mint-200 text-pastel-mint-950 p-4 rounded-3xl shadow-cute flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-pastel-mint-200 text-pastel-mint-800 flex items-center justify-center text-sm font-bold">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <span class="font-bold text-sm">{{ session('success') }}</span>
                            </div>
                            <button onclick="this.parentElement.remove()" class="text-pastel-mint-600 hover:text-pastel-mint-800 w-7 h-7 rounded-full hover:bg-pastel-mint-100 flex items-center justify-center transition">
                                <i class="fa-solid fa-xmark text-sm"></i>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 bg-pastel-coral-50 border border-pastel-coral-200 text-pastel-coral-950 p-4 rounded-3xl shadow-cute flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-pastel-coral-200 text-pastel-coral-800 flex items-center justify-center text-sm font-bold">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </div>
                                <span class="font-bold text-sm">{{ session('error') }}</span>
                            </div>
                            <button onclick="this.parentElement.remove()" class="text-pastel-coral-600 hover:text-pastel-coral-800 w-7 h-7 rounded-full hover:bg-pastel-coral-100 flex items-center justify-center transition">
                                <i class="fa-solid fa-xmark text-sm"></i>
                            </button>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Page Content -->
            <main class="flex-1 flex flex-col min-h-0">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
