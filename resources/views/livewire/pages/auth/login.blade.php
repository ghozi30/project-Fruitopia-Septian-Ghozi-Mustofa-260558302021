<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->form->validate();

        $this->form->authenticate();

        Session::regenerate();

        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $redirectUrl = ($user && $user->isAdmin())
            ? route('admin.dashboard', absolute: false)
            : route('home', absolute: false);

        $this->redirectIntended(default: $redirectUrl, navigate: true);
    }
}; ?>

<div>
    {{-- Header --}}
    <div class="mb-4 sm:mb-5 md:mb-6 lg:mb-5 text-center">
        <h1 class="font-display text-2xl sm:text-3xl md:text-[2.125rem] lg:text-3xl font-normal tracking-tight text-[#1A362D]">Selamat datang kembali</h1>
        <p class="mt-1 text-xs md:text-sm lg:text-xs text-[#5C6660]">Masuk untuk lanjut belanja buah segar pilihan Anda.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-3 rounded-lg bg-[#E6EFE9] border border-[#D2DFD6] px-3.5 py-2 text-xs text-[#1A362D]" :status="session('status')" />

    <form wire:submit="login" class="space-y-3.5 md:space-y-4 lg:space-y-3.5">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <div class="relative mt-1">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#5C6660]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                </span>
                <x-text-input wire:model="form.email" id="email" class="block w-full py-2 md:py-2.5 lg:py-2 pl-9 text-sm md:text-base lg:text-sm" type="email" name="email" placeholder="nama@email.com" required autofocus autocomplete="username" />
            </div>
            <x-input-error :messages="$errors->get('form.email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div x-data="{ show: false }">
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-[#C0451B] hover:text-[#1A362D] hover:underline rounded focus:outline-none focus:ring-2 focus:ring-[#1A362D]" href="{{ route('password.request') }}" wire:navigate.hover>
                        Lupa password?
                    </a>
                @endif
            </div>
            <x-password-input wire:model="form.password" id="password" class="py-2 md:py-2.5 lg:py-2 pl-9 text-sm md:text-base lg:text-sm"
                            name="password"
                            placeholder="••••••••"
                            required autocomplete="current-password">
                <x-slot:leading>
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#5C6660]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    </span>
                </x-slot:leading>
            </x-password-input>
            <x-input-error :messages="$errors->get('form.password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <label for="remember" class="inline-flex items-center cursor-pointer select-none">
            <input wire:model="form.remember" id="remember" type="checkbox" class="h-4 w-4 rounded border-[#E6DFD3] text-[#1A362D] focus:ring-[#1A362D]" name="remember">
            <span class="ms-2 text-xs sm:text-sm text-[#5C6660]">Ingat saya</span>
        </label>

        <x-primary-button class="w-full py-2.5 md:py-3 lg:py-2.5 text-sm md:text-base lg:text-sm" wire:loading.attr="disabled" wire:target="login">
            <span wire:loading.remove wire:target="login">Masuk Sekarang</span>
            <span wire:loading wire:target="login">Memproses...</span>
            <svg wire:loading.remove wire:target="login" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </x-primary-button>
    </form>

    {{-- Compact Register Footer --}}
    <div class="mt-4 pt-4 border-t border-[#E6DFD3] text-center text-xs sm:text-sm text-[#5C6660]">
        Pembeli baru?
        <a href="{{ route('register') }}" wire:navigate.hover class="font-medium text-[#1A362D] hover:text-[#C0451B] hover:underline ml-1">
            Buat akun gratis
        </a>
    </div>
</div>
