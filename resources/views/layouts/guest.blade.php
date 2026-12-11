@props([
    'description' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-x-hidden">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @php
            $pageTitle = config('app.name', 'Fruitopia').' - Akun Fresh Market';
            $pageDescription = filled($description ?? null) ? $description : 'Fruitopia adalah pasar buah segar pilihan keluarga. Belanja buah lokal dan impor berkualitas dengan stok real-time, garansi segar harian, dan pembayaran COD aman.';
        @endphp
        <meta name="description" content="{{ $pageDescription }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ config('app.name', 'Fruitopia') }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('images/fruitopia-logo.png') }}">
        <link rel="icon" type="image/png" href="{{ asset('images/fruitopia-logo.png') }}">
        <link rel="icon" href="{{ asset('favicon.ico') }}">

        <title>{{ $pageTitle }}</title>

        <!-- Google Fonts (Non-render-blocking: Instrument Serif + Plus Jakarta Sans) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
        <noscript>
            <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
        </noscript>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#1A362D] antialiased bg-[#FAF6F0] overflow-x-hidden">
        <x-splash-screen />

        <main class="h-[100dvh] w-full flex flex-col justify-center items-center px-4 py-3 sm:px-6 sm:py-4 bg-[#FAF6F0] overflow-y-auto lg:overflow-hidden">
            <!-- Minimal Brand Header -->
            <div class="mb-3 sm:mb-4 md:mb-5 lg:mb-4 text-center shrink-0">
                <a href="{{ route('home') }}" wire:navigate.hover class="inline-flex items-center gap-2 md:gap-2.5 lg:gap-2 group">
                    <x-application-logo alt="Logo Fruitopia" class="w-7 h-7 md:w-9 md:h-9 lg:w-7 lg:h-7" />
                    <span class="font-display text-2xl sm:text-[1.75rem] md:text-[2.1rem] lg:text-[1.75rem] font-normal tracking-tight text-[#1A362D]">
                        Fruitopia
                    </span>
                </a>
            </div>

            <!-- Centered Compact Editorial Auth Surface -->
            <div class="w-full max-w-[380px] sm:max-w-[440px] md:max-w-[520px] lg:max-w-[460px] rounded-xl bg-white border border-[#E6DFD3] px-5 py-5 sm:px-7 sm:py-6 md:px-9 md:py-8 lg:px-7 lg:py-6 shrink-0">
                {{ $slot }}
            </div>

            <!-- Compact Bottom Navigation -->
            <div class="mt-3 sm:mt-4 md:mt-5 lg:mt-4 text-center shrink-0">
                <a href="{{ route('home') }}" wire:navigate.hover class="inline-flex items-center gap-1.5 text-xs md:text-sm lg:text-xs font-medium text-[#5C6660] hover:text-[#1A362D] transition">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                    <span>Kembali ke katalog buah</span>
                </a>
            </div>
        </main>

        <x-toast-notifications />
    </body>
</html>
