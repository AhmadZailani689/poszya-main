<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Galeri Etham Nusantara') }} - Kasir & Manajemen Galeri</title>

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
    <body class="font-sans antialiased text-slate-800 bg-[#F4F7F4] h-screen overflow-hidden flex" x-data="{ mobileSidebarOpen: false }">
        
        <!-- CUTE PERMANENT DESKTOP & MOBILE SIDEBAR -->
        @include('layouts.navigation')

        <!-- MAIN CONTENT WORKSPACE -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
            
            <!-- Mobile Top Bar (Only visible on screens < lg) -->
            <div class="lg:hidden bg-white/90 backdrop-blur-md border-b border-slate-100 px-4 py-3 flex items-center justify-between shrink-0 shadow-xs z-20">
                <div class="flex items-center space-x-2.5">
                    <button @click="mobileSidebarOpen = true" class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition shadow-xs">
                        <i class="fa-solid fa-bars-staggered text-sm"></i>
                    </button>
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 rounded-full bg-[#3B683A] p-0.5 flex items-center justify-center shadow-xs shrink-0">
                            <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-contain">
                        </div>
                        <span class="font-black text-[#2F552E] text-sm tracking-tight">GALERI ETHAM</span>
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    @if (Auth::user()->outlet)
                        <span class="cute-pill bg-pastel-sky-50 text-pastel-sky-800 border border-pastel-sky-200 text-[10px]">
                            <i class="fa-solid fa-location-dot mr-1 text-pastel-sky-500"></i>
                            {{ Auth::user()->outlet->name }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Global Alert Messages -->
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

            <!-- Page Heading (Desktop/Tablet) -->
            @isset($header)
                <header class="bg-white/80 backdrop-blur-md border-b border-slate-100 shadow-xs shrink-0">
                    <div class="px-4 sm:px-6 lg:px-8 py-3.5">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1 flex flex-col min-h-0">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
