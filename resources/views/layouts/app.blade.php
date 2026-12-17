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
        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans antialiased text-slate-800 bg-gradient-to-br from-[#F7FCF8] via-white to-[#ECF6EF] h-screen overflow-hidden flex" x-data="{ mobileSidebarOpen: false }">

        <!-- PERMANENT DESKTOP & MOBILE SIDEBAR -->
        @include('layouts.navigation')

        <!-- MAIN CONTENT WORKSPACE -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">

            <!-- Mobile Top Bar (Only visible on screens < lg) -->
            <div class="lg:hidden shrink-0 z-20 bg-gradient-to-r from-white via-[#FAFDFA] to-emerald-50/50 border-b border-emerald-200/80">
                <div class="h-[3px] w-full bg-gradient-to-r from-[#166534] via-[#15803D] to-[#16A34A]"></div>
                <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                    <div class="flex items-center space-x-2.5 min-w-0">
                        <button @click="mobileSidebarOpen = true" class="w-9 h-9 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-[#166534] flex items-center justify-center transition shrink-0">
                            <i class="fa-solid fa-bars text-sm"></i>
                        </button>
                        <div class="flex items-center space-x-2 min-w-0">
                            <div class="w-8 h-8 rounded-lg border border-emerald-200 bg-white overflow-hidden shrink-0">
                                <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center">
                            </div>
                            <span class="font-bold text-[#166534] text-sm tracking-tight">POSZYA</span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2 shrink-0">
                        @if (Auth::user()->outlet)
                            <span class="cute-pill bg-emerald-50 text-[#166534] border border-emerald-200 text-[11px] max-w-[180px] truncate">
                                <i class="fa-solid fa-location-dot text-[10px]"></i>
                                <span class="truncate">{{ Auth::user()->outlet->name }}</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Page Heading Bar (Desktop/Tablet) -->
            @isset($header)
                <header class="bg-gradient-to-r from-white via-[#FAFDFA] to-emerald-50/50 border-b border-emerald-200/80 shrink-0">
                    <div class="hidden lg:block h-[3px] w-full bg-gradient-to-r from-[#166534] via-[#15803D] to-[#16A34A]"></div>
                    <div class="px-4 sm:px-6 lg:px-8 py-4">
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
