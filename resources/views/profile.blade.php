<x-storefront-layout title="Profil Saya">
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl sm:text-4xl font-normal text-[#1A362D] tracking-tight leading-tight">
                    {{ __('Profil & Alamat Pengiriman') }}
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-[#5C6660]">
                    Kelola informasi akun, nomor HP, dan alamat pengiriman pesanan COD Anda.
                </p>
            </div>

            @if (auth()->user()->isAdmin())
                <a
                    href="{{ route('admin.dashboard') }}"
                    wire:navigate
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#1A362D] px-4 py-2 text-xs font-medium text-[#FAF6F0] hover:bg-[#132922] transition"
                >
                    <span>Kembali ke Admin</span>
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 sm:p-8 bg-white border border-[#E6DFD3] rounded-xl">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white border border-[#E6DFD3] rounded-xl">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white border border-[#E6DFD3] rounded-xl">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-storefront-layout>
