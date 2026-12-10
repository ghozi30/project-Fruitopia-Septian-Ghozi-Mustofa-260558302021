@props([
    'header' => null,
    'title' => null,
    'description' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-x-clip">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @php
            $pageTitle = filled($title) ? $title.' - '.config('app.name', 'Fruitopia') : config('app.name', 'Fruitopia').' - Pasar Buah Segar Pilihan';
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
    <body class="font-sans antialiased bg-[#FAF7F2] text-[#16382B] min-h-screen flex flex-col overflow-x-clip">
        <x-splash-screen />

        <!-- Minimalist Sticky Storefront Navbar -->
        <livewire:layout.navigation />

        <!-- Optional Page Header -->
        @if (isset($header) && filled((string) $header))
            <div class="bg-[#E4EFE8] border-b border-[#D0E2D7]">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </div>
        @endif

        <!-- Main Content -->
        <main class="flex-1">
            {{ $slot }}
        </main>

        <!-- Editorial Organic Footer -->
        <footer class="bg-[#16382B] text-[#FAF7F2] border-t border-[#E6DFD5] mt-24 pt-16 pb-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Quiet Editorial CTA Band -->
                <div class="pb-14 mb-12 border-b border-[#FAF8F5]/15 flex flex-col lg:flex-row lg:items-end justify-between gap-8">
                    <div class="max-w-2xl space-y-3">
                        <h2 class="font-display text-3xl sm:text-5xl font-normal tracking-tight text-[#FAF8F5] leading-[1.2] sm:leading-[1.2]">
                            Panen Pagi, Diantar Segar ke <em class="italic text-[#E6E1D6]">Meja Anda.</em>
                        </h2>
                        <p class="text-sm text-[#FAF8F5]/75 leading-relaxed max-w-lg">
                            Disortir manual setiap hari dari kebun pilihan. Pembayaran tunai di tempat (COD) dengan stok diperbarui secara langsung.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                        <a
                            href="{{ route('home') }}#etalase-katalog"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-[#C0451B] hover:bg-[#C94B20] px-6 py-3 text-xs sm:text-sm font-semibold text-white transition"
                        >
                            <span>Lihat Katalog</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>

                        <button
                            type="button"
                            x-data
                            x-on:click="$dispatch('open-fruit-ai')"
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-[#FAF8F5]/30 hover:border-[#FAF8F5] px-5 py-3 text-xs sm:text-sm font-medium text-[#FAF8F5] transition"
                            title="Tanya rekomendasi buah"
                        >
                            <span>Tanya Buah</span>
                        </button>
                    </div>
                </div>

                <!-- 3 Clean Editorial Columns -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                    <!-- Column 1: Brand Info (4 cols on lg+) -->
                    <div class="sm:col-span-2 lg:col-span-4 space-y-4">
                        <a href="{{ route('home') }}" wire:navigate.hover class="inline-flex items-center gap-2.5 group">
                            <x-application-logo alt="Logo Fruitopia" class="h-9 w-9 shrink-0" />
                            <span class="font-display text-3xl font-normal tracking-tight text-[#FAF8F5]">
                                Fruitopia
                            </span>
                        </a>

                        <p class="text-sm text-[#FAF8F5]/75 leading-relaxed max-w-sm">
                            Pasar buah lokal dan impor pilihan. Menghadirkan hasil panen harian langsung ke rumah Anda dengan standar kesegaran yang terjaga.
                        </p>

                        <p class="text-xs text-[#FAF8F5]/70 tabular-nums">
                            Buka Setiap Hari &middot; <span class="text-[#FAF8F5] font-medium">07.00 – 21.00 WIB</span>
                        </p>
                    </div>

                    <!-- Column 2: Navigasi (3 cols on lg+) -->
                    <div class="lg:col-span-3 space-y-3">
                        <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#FAF8F5]/55">
                            Navigasi
                        </h3>
                        <ul class="space-y-0.5 text-sm text-[#FAF8F5]/90">
                            <li>
                                <a href="{{ route('home') }}" wire:navigate.hover class="inline-flex min-h-[36px] items-center hover:text-[#C0451B] transition-colors">
                                    Katalog Buah
                                </a>
                            </li>
                            @auth
                                @if (auth()->user()->isBuyer())
                                    <li>
                                        <a href="{{ route('wishlist.index') }}" wire:navigate.hover class="inline-flex min-h-[36px] items-center hover:text-[#C0451B] transition-colors">
                                            Wishlist
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('cart.index') }}" wire:navigate.hover class="inline-flex min-h-[36px] items-center hover:text-[#C0451B] transition-colors">
                                            Keranjang
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('orders.index') }}" wire:navigate.hover class="inline-flex min-h-[36px] items-center hover:text-[#C0451B] transition-colors">
                                            Riwayat Pesanan
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ route('admin.dashboard') }}" wire:navigate.hover class="inline-flex min-h-[36px] items-center hover:text-[#C0451B] transition-colors">
                                            Dashboard Admin
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.orders') }}" wire:navigate.hover class="inline-flex min-h-[36px] items-center hover:text-[#C0451B] transition-colors">
                                            Kelola Pesanan
                                        </a>
                                    </li>
                                @endif
                            @else
                                <li>
                                    <a href="{{ route('login') }}" wire:navigate.hover class="inline-flex min-h-[36px] items-center hover:text-[#C0451B] transition-colors">
                                        Masuk
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('register') }}" wire:navigate.hover class="inline-flex min-h-[36px] items-center hover:text-[#C0451B] transition-colors">
                                        Daftar Akun
                                    </a>
                                </li>
                            @endauth
                        </ul>
                    </div>

                    <!-- Column 3: Standar Layanan (5 cols on lg+) -->
                    <div class="lg:col-span-5 space-y-3">
                        <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#FAF8F5]/55">
                            Layanan
                        </h3>
                        <div class="divide-y divide-[#FAF8F5]/15 border-t border-b border-[#FAF8F5]/15">
                            <div class="py-3 flex items-baseline justify-between gap-4 text-sm">
                                <span class="shrink-0 font-medium text-[#FAF8F5]">Pembayaran COD</span>
                                <span class="text-xs text-[#FAF8F5]/70 text-right leading-snug">Bayar saat pesanan tiba</span>
                            </div>
                            <div class="py-3 flex items-baseline justify-between gap-4 text-sm">
                                <span class="shrink-0 font-medium text-[#FAF8F5]">Sortir Harian</span>
                                <span class="text-xs text-[#FAF8F5]/70 text-right leading-snug">Stok diperbarui langsung</span>
                            </div>
                            <div class="py-3 flex items-baseline justify-between gap-4 text-sm">
                                <span class="shrink-0 font-medium text-[#FAF8F5]">Pengiriman Hari Sama</span>
                                <span class="text-xs text-[#FAF8F5]/70 text-right leading-snug">Dikemas rapi &amp; higienis</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Bar -->
                <div class="mt-14 pt-6 border-t border-[#FAF8F5]/15 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-[#FAF8F5]/65 sm:pr-28 pb-16 sm:pb-0 text-center md:text-left">
                    <p>
                        &copy; {{ date('Y') }} <strong class="font-medium text-[#FAF8F5]">Fruitopia</strong>. Seluruh hak cipta dilindungi.
                    </p>
                    <p>
                        Pasar Buah Pilihan &middot; Pengiriman Segar Harian
                    </p>
                </div>
            </div>
        </footer>

        <livewire:storefront.fruit-ai-assistant />

        <x-toast-notifications />
    </body>
</html>
