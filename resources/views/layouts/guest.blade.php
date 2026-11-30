<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Galeri Etham Nusantara') }} - Login</title>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 bg-[#F4F7F4] min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden selection:bg-[#115824]/20 selection:text-[#115824]">
        <!-- Nusantara Forest Green Ambient Background Blobs -->
        <div class="fixed -top-16 left-1/4 w-96 h-96 bg-[#115824]/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="fixed -bottom-16 right-1/4 w-96 h-96 bg-emerald-300/25 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="fixed top-1/2 right-12 w-72 h-72 bg-amber-100/50 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="w-full max-w-md py-6">
            {{ $slot }}
        </div>
    </body>
</html>
