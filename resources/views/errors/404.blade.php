<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full overflow-x-hidden">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

        <title>404 - Halaman Tidak Ditemukan &bull; {{ config('app.name', 'Fruitopia') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full font-sans text-slate-800 antialiased bg-slate-50 selection:bg-emerald-500 selection:text-white overflow-x-hidden">
        <div class="min-h-screen flex flex-col justify-between items-center relative overflow-hidden py-8 px-3 sm:px-6 lg:px-8 bg-gradient-to-br from-emerald-50/70 via-slate-50 to-amber-50/60">

            <!-- Ambient Glow & Radial Backgrounds -->
            <div class="pointer-events-none absolute -top-36 -left-36 h-96 w-96 rounded-full bg-emerald-300/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-36 -right-36 h-96 w-96 rounded-full bg-amber-300/25 blur-3xl"></div>
            <div class="pointer-events-none absolute top-1/3 -right-24 h-80 w-80 rounded-full bg-teal-200/20 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-1/3 -left-24 h-80 w-80 rounded-full bg-lime-200/20 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle, #059669 1.5px, transparent 1.5px); background-size: 26px 26px;"></div>

            <!-- Whimsical Floating Fruit Stickers (Backdrop) -->
            <span class="pointer-events-none absolute top-[14%] left-[10%] text-5xl sm:text-6xl animate-float drop-shadow-xl select-none hidden sm:block" aria-hidden="true">🍊</span>
            <span class="pointer-events-none absolute top-[18%] right-[12%] text-5xl sm:text-6xl animate-float-slow drop-shadow-xl select-none hidden sm:block" aria-hidden="true">🍓</span>
            <span class="pointer-events-none absolute bottom-[18%] left-[12%] text-5xl sm:text-6xl animate-float-slow drop-shadow-xl select-none hidden sm:block" aria-hidden="true">🍌</span>
            <span class="pointer-events-none absolute bottom-[20%] right-[10%] text-6xl sm:text-7xl animate-float drop-shadow-xl select-none hidden sm:block" aria-hidden="true">🍉</span>
            <span class="pointer-events-none absolute top-[48%] left-[6%] text-4xl sm:text-5xl animate-float-slow drop-shadow-xl select-none hidden md:block" aria-hidden="true">🍇</span>
            <span class="pointer-events-none absolute top-[45%] right-[7%] text-4xl sm:text-5xl animate-float drop-shadow-xl select-none hidden md:block" aria-hidden="true">🥝</span>

            <!-- Top Header Logo -->
            <header class="relative z-10 w-full max-w-5xl flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                    <x-application-logo alt="Logo Fruitopia" class="h-10 w-10 drop-shadow-sm group-hover:scale-105 transition-transform duration-200" />
                    <div class="text-left">
                        <span class="block text-xl font-black tracking-tight text-emerald-700 group-hover:text-emerald-800 transition-colors">
                            Fruitopia
                        </span>
                        <span class="block text-[10px] font-semibold text-slate-500 -mt-0.5">
                            Pasar Buah Segar Pilihan
                        </span>
                    </div>
                </a>

                <div class="inline-flex items-center gap-2 rounded-full bg-white/80 border border-slate-200/80 px-3.5 py-1.5 text-xs font-bold text-slate-600 shadow-sm backdrop-blur-md">
                    <span class="h-2 w-2 rounded-full bg-rose-500 animate-pulse"></span>
                    <span>Status 404</span>
                </div>
            </header>

            <!-- Main Content Container -->
            <main class="relative z-10 my-auto w-full max-w-xl text-center py-8">
                <!-- Card Container with Glassmorphism -->
                <div class="rounded-3xl bg-white/95 backdrop-blur-xl border border-white/80 shadow-2xl shadow-emerald-950/10 p-5 sm:p-12 ring-1 ring-slate-900/5 relative overflow-hidden">
                    <!-- Top Colorful Accent Gradient Line -->
                    <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-emerald-500 via-teal-400 to-amber-400" aria-hidden="true"></div>

                    <!-- Giant 4🥑4 Visual -->
                    <div class="flex items-center justify-center select-none font-black text-5xl sm:text-9xl tracking-tighter leading-none mb-3">
                        <span class="text-emerald-600 drop-shadow-sm">4</span>
                        <span class="mx-1 sm:mx-3 text-5xl sm:text-8xl animate-float inline-block drop-shadow-lg" aria-hidden="true">🥑</span>
                        <span class="text-amber-500 drop-shadow-sm">4</span>
                    </div>

                    <!-- Badge Pill -->
                    <div class="inline-flex items-center gap-2 rounded-full bg-rose-50 border border-rose-200/80 px-4 py-1 text-xs font-bold text-rose-700 shadow-sm mb-4">
                        <span>Waduh, buahnya belum dipetik!</span>
                    </div>

                    <!-- Heading -->
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">
                        Halaman Tidak Ditemukan
                    </h1>

                    <!-- Description -->
                    <p class="mt-3 text-sm sm:text-base text-slate-500 leading-relaxed max-w-md mx-auto">
                        Alamat yang Anda tuju mungkin salah ketik, produknya sudah tidak tersedia, atau halamannya telah dipindahkan ke kebun lain.
                    </p>

                    <!-- Action Buttons -->
                    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <a
                            href="{{ route('home') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-2xl bg-emerald-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/25 hover:bg-emerald-700 hover:scale-[1.02] active:scale-[0.98] transition"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                            </svg>
                            <span>Kembali ke Beranda</span>
                        </a>

                        <button
                            type="button"
                            onclick="window.history.back()"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-200 bg-slate-50 px-5 py-3.5 text-sm font-bold text-slate-700 hover:bg-slate-100 hover:border-slate-300 hover:scale-[1.02] active:scale-[0.98] transition"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                            </svg>
                            <span>Halaman Sebelumnya</span>
                        </button>
                    </div>

                    <!-- Helpful Suggestions -->
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <p class="text-xs text-slate-400 font-medium">
                            Butuh bantuan mencari buah segar?
                            <a href="{{ route('home') }}#etalase-katalog" class="font-bold text-emerald-600 hover:text-emerald-700 hover:underline ml-1">
                                Jelajahi Katalog Buah &rarr;
                            </a>
                        </p>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="relative z-10 text-center space-y-2">
                <div class="flex items-center justify-center gap-2 text-xs font-semibold text-slate-400">
                    <span>🌿 100% Segar</span>
                    <span>&bull;</span>
                    <span>🚚 Kirim Cepat</span>
                    <span>&bull;</span>
                    <span>💵 Bayar di Tempat (COD)</span>
                </div>
                <p class="text-[11px] text-slate-400">
                    &copy; {{ date('Y') }} Fruitopia Fresh Market. Seluruh hak cipta dilindungi.
                </p>
            </footer>
        </div>
    </body>
</html>

