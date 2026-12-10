@props([
    'header' => null,
    'title' => null,
    'description' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="{{ filled($description ?? null) ? $description : 'Fruitopia adalah pasar buah segar pilihan keluarga. Belanja buah lokal dan impor berkualitas dengan stok real-time, garansi segar harian, dan pembayaran COD aman.' }}">
        <link rel="icon" type="image/png" href="{{ asset('images/fruitopia-logo.png') }}">
        <link rel="icon" href="{{ asset('favicon.ico') }}">

        <title>{{ filled($title) ? $title.' - '.config('app.name', 'Fruitopia') : config('app.name', 'Fruitopia').' Admin' }}</title>

        <!-- Google Fonts (Non-render-blocking: Instrument Serif + Plus Jakarta Sans) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
        <noscript>
            <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
        </noscript>

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer data-navigate-once></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#FAF7F2] text-[#16382B] min-h-screen relative overflow-x-clip">
        <div
            x-data="{ sidebarOpen: false }"
            x-effect="
                const lock = sidebarOpen && window.innerWidth < 1024;
                document.documentElement.classList.toggle('overflow-hidden', lock);
                document.body.classList.toggle('overflow-hidden', lock);
            "
            x-on:resize.window="if (window.innerWidth >= 1024) { sidebarOpen = false }"
            x-on:livewire:navigating.window="
                sidebarOpen = false;
                document.documentElement.classList.remove('overflow-hidden');
                document.body.classList.remove('overflow-hidden');
            "
            x-on:keydown.escape.window="sidebarOpen = false"
            class="min-h-screen"
        >
            <!-- Mobile Sidebar Backdrop -->
            <div
                x-cloak
                x-show="sidebarOpen"
                x-transition:enter="transition-opacity ease-linear duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-on:click="sidebarOpen = false"
                x-on:wheel.prevent
                x-on:touchmove.prevent
                class="fixed inset-0 z-40 touch-none overscroll-contain bg-[#16382B]/45 backdrop-blur-[1px] lg:hidden"
                aria-hidden="true"
            ></div>

            <!-- Dark Forest Sidebar (30% Brand Structure) -->
            <aside
                aria-label="Menu Navigasi Admin"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                class="fixed inset-y-0 left-0 z-50 flex w-72 lg:w-64 lg:z-40 overscroll-contain flex-col bg-[#16382B] border-r border-[#1F4A39] transform transition-transform duration-200 ease-out"
            >
                <livewire:layout.admin-sidebar />
            </aside>

            <!-- Main Workspace Column (60% Warm Ivory Canvas) -->
            <div class="lg:pl-64 flex min-h-screen flex-col">
                <!-- Clean Top Bar -->
                <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-[#E6DFD5] bg-[#FAF7F2]/95 backdrop-blur-md px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3 min-w-0">
                        <button
                            type="button"
                            x-on:click="sidebarOpen = true"
                            :aria-expanded="sidebarOpen ? 'true' : 'false'"
                            class="lg:hidden -ml-1.5 inline-flex h-10 w-10 items-center justify-center rounded-md border border-[#E6DFD5] bg-white text-[#16382B] hover:border-[#16382B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16382B] transition"
                            aria-label="Buka menu navigasi"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>

                        <div class="min-w-0 flex items-center gap-3">
                            <span class="hidden sm:inline-block h-5 w-1 rounded-full bg-[#C0451B]" aria-hidden="true"></span>
                            <div class="min-w-0">
                                @if (isset($header) && filled((string) $header))
                                    @if ($header instanceof \Illuminate\View\ComponentSlot)
                                        {{ $header }}
                                    @else
                                        <h1 class="font-display truncate text-2xl sm:text-[1.75rem] font-normal text-[#16382B] tracking-tight leading-none">
                                            {{ $header }}
                                        </h1>
                                    @endif
                                @else
                                    <h1 class="font-display truncate text-2xl sm:text-[1.75rem] font-normal text-[#16382B] tracking-tight leading-none">
                                        {{ $title ?? 'Dashboard Admin' }}
                                    </h1>
                                @endif
                            </div>
                        </div>
                    </div>

                    @auth
                        <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                            <!-- Storefront Link (visible at xl+ where header is roomy; lg already has sidebar link) -->
                            <a
                                href="{{ route('home') }}"
                                wire:navigate.hover
                                title="Buka etalase toko pelanggan"
                                class="hidden xl:inline-flex min-h-[38px] items-center gap-2 rounded-full border border-[#E6DFD5] bg-white px-3.5 py-1.5 text-xs font-medium text-[#16382B] hover:border-[#16382B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16382B] transition-colors"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                </svg>
                                <span>Etalase Toko</span>
                            </a>

                            <!-- Real-Time Polling Status -->
                            <div
                                class="hidden sm:inline-flex items-center gap-2 rounded-full bg-[#E4EFE8] border border-[#D0E2D7] px-3 py-1.5 text-[11px] font-medium text-[#16382B]"
                                title="Data diperbarui otomatis setiap 30 detik saat tab aktif"
                            >
                                <span class="h-1.5 w-1.5 rounded-full bg-[#16382B]" aria-hidden="true"></span>
                                <span>Sinkron 30 dtk</span>
                            </div>

                            <!-- Admin Profile Control -->
                            <a
                                href="{{ route('profile') }}"
                                wire:navigate.hover
                                title="Kelola profil akun administrator"
                                aria-label="Profil {{ auth()->user()->name }}"
                                class="inline-flex min-h-[38px] items-center gap-2 rounded-full border border-[#E6DFD5] bg-white p-1 sm:px-2.5 sm:py-1 text-xs sm:text-sm font-medium text-[#16382B] hover:border-[#16382B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16382B] transition-colors"
                            >
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#16382B] text-xs font-semibold text-[#FAF7F2] uppercase">
                                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                                </span>
                                <span
                                    class="hidden sm:inline max-w-[160px] truncate font-medium text-[#16382B] pr-1.5"
                                    x-data="{ name: @js(auth()->user()->name) }"
                                    x-text="name"
                                    x-on:profile-updated.window="name = $event.detail.name"
                                >{{ auth()->user()->name }}</span>
                            </a>
                        </div>
                    @endauth
                </header>

                <!-- Page Content -->
                <main class="flex-1 py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        <x-toast-notifications />
    </body>
</html>
