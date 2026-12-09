<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'POSZYA') }} - Login</title>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 bg-gradient-to-br from-[#EAF7EC] via-white to-[#DCFCE7]/70 min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden selection:bg-emerald-200 selection:text-emerald-950">
        <!-- Continuous Top Green Gradient Accent Strip -->
        <div class="fixed top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#14532D] via-[#16A34A] to-[#22C55E] z-20"></div>

        <!-- Green & White Aura Background Orbs -->
        <div class="fixed -top-12 left-1/4 w-96 h-96 bg-emerald-300/25 rounded-full blur-3xl pointer-events-none -z-10 animate-pulse"></div>
        <div class="fixed bottom-0 right-1/4 w-96 h-96 bg-green-200/35 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="fixed top-1/2 right-10 w-72 h-72 bg-teal-200/25 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="w-full max-w-md py-6">
            {{ $slot }}
        </div>
    </body>
</html>
