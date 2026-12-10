<x-storefront-layout title="Katalog Buah Segar">
    <section class="relative overflow-hidden py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200/80 shadow-sm p-8 sm:p-14 text-center">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20 mb-5">
                    <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                    Fresh Market Pilihan Keluarga
                </span>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight max-w-3xl mx-auto">
                    Kesegaran Buah Terbaik di <span class="text-emerald-600">Fruitopia</span>
                </h1>

                <p class="mt-4 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                    Selamat datang di Fruitopia! Nikmati buah-buahan segar berkualitas premium langsung dari kebun pilihan dengan jaminan mutu harian dan kemudahan pembayaran COD.
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-3.5">
                    @auth
                        <a
                            href="{{ route('profile') }}"
                            wire:navigate
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-sm transition"
                        >
                            <span>Kelola Profil Pengiriman</span>
                        </a>

                        @if (auth()->user()->isAdmin())
                            <a
                                href="{{ route('admin.dashboard') }}"
                                wire:navigate
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-amber-500 text-white text-sm font-semibold hover:bg-amber-600 shadow-sm transition"
                            >
                                <span>Buka Dashboard Admin</span>
                            </a>
                        @endif
                    @else
                        <a
                            href="{{ route('register') }}"
                            wire:navigate
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-sm transition"
                        >
                            <span>Daftar Akun Pembeli</span>
                        </a>
                        <a
                            href="{{ route('login') }}"
                            wire:navigate
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 text-sm font-semibold hover:bg-slate-100 hover:text-emerald-700 transition"
                        >
                            <span>Masuk ke Akun</span>
                        </a>
                    @endauth
                </div>

                <div class="mt-12 pt-8 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-6 text-left">
                    <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-slate-50/80 border border-slate-100">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-800">Panen Segar Harian</h2>
                            <p class="mt-1 text-xs text-slate-500 leading-relaxed">Disortir ketat setiap pagi untuk menjaga rasa manis dan kesegaran alami buah.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-slate-50/80 border border-slate-100">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-800">Bayar di Tempat (COD)</h2>
                            <p class="mt-1 text-xs text-slate-500 leading-relaxed">Belanja tenang tanpa ribet, cukup bayar tunai saat pesanan tiba di rumah Anda.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-slate-50/80 border border-slate-100">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-800">Stok Terpantau Real-Time</h2>
                            <p class="mt-1 text-xs text-slate-500 leading-relaxed">Ketersediaan stok buah selalu diperbarui otomatis agar pesanan Anda terjamin.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-storefront-layout>
