<x-admin-layout title="Dashboard Admin">
    <x-slot name="header">
        <h1 class="truncate text-lg sm:text-xl font-bold text-slate-900 tracking-tight">
            Dashboard Admin Fruitopia
        </h1>
    </x-slot>

    <div class="space-y-6">
        <div class="rounded-2xl bg-white border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-600/10 text-emerald-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">
                            Selamat datang kembali, {{ auth()->user()->name }}!
                        </h2>
                        <p class="mt-1 text-sm text-slate-600 leading-relaxed">
                            Kelola katalog buah segar, pantau indikator stok menipis secara real-time, dan jaga kualitas layanan Fruitopia dari satu panel terpadu.
                        </p>
                    </div>
                </div>

                <a
                    href="{{ route('admin.products') }}"
                    wire:navigate
                    class="inline-flex items-center justify-center gap-2 shrink-0 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                    <span>Kelola Produk &amp; Stok</span>
                </a>
            </div>

            <div class="mt-6 pt-6 border-t border-slate-100 flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('admin.orders') }}"
                    wire:navigate
                    class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition"
                >
                    <span>Kelola Pesanan Pembeli</span>
                </a>
                <a
                    href="{{ route('home') }}"
                    wire:navigate
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 hover:border-emerald-300 hover:text-emerald-700 transition"
                >
                    <span>Lihat Toko / Katalog</span>
                </a>
                <a
                    href="{{ route('profile') }}"
                    wire:navigate
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 hover:border-emerald-300 hover:text-emerald-700 transition"
                >
                    <span>Pengaturan Profil Admin</span>
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>
