<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = new User;
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->role = 'buyer';
        $user->is_active = true;
        $user->save();

        event(new Registered($user));

        Auth::login($user);

        $this->redirect(route('home', absolute: false), navigate: true);
    }
}; ?>

<div>
    {{-- Header --}}
    <div class="mb-4 sm:mb-5 md:mb-6 lg:mb-5 text-center">
        <h1 class="font-display text-2xl sm:text-3xl md:text-[2.125rem] lg:text-3xl font-normal tracking-tight text-[#1A362D]">Buat Akun Pembeli</h1>
        <p class="mt-1 text-xs md:text-sm lg:text-xs text-[#5C6660]">Simpan buah favorit, isi keranjang, dan checkout COD.</p>
    </div>

    <form wire:submit="register" class="space-y-3 md:space-y-4 lg:space-y-3">
        <!-- Name -->
        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <div class="relative mt-1">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#5C6660]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.12a7.5 7.5 0 0115 0A17.93 17.93 0 0112 21.75c-2.68 0-5.22-.58-7.5-1.63z"/></svg>
                </span>
                <x-text-input wire:model="name" id="name" class="block w-full py-2 md:py-2.5 lg:py-2 pl-9 text-sm md:text-base lg:text-sm" type="text" name="name" placeholder="Nama lengkap Anda" required autofocus autocomplete="name" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <div class="relative mt-1">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#5C6660]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                </span>
                <x-text-input wire:model="email" id="email" class="block w-full py-2 md:py-2.5 lg:py-2 pl-9 text-sm md:text-base lg:text-sm" type="email" name="email" placeholder="nama@email.com" required autocomplete="username" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password & Confirm Password (2 Columns on sm+ so Register fits 1 viewport) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-password-input wire:model="password" id="password" class="py-2 md:py-2.5 lg:py-2 pl-3 text-sm md:text-base lg:text-sm" button-padding="pr-2.5"
                                name="password"
                                placeholder="Min. 8 karakter"
                                required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi" />
                <x-password-input wire:model="password_confirmation" id="password_confirmation" class="py-2 md:py-2.5 lg:py-2 pl-3 text-sm md:text-base lg:text-sm" button-padding="pr-2.5"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>
        </div>

        <x-primary-button class="!mt-4 w-full py-2.5 md:py-3 lg:py-2.5 text-sm md:text-base lg:text-sm" wire:loading.attr="disabled" wire:target="register">
            <span wire:loading.remove wire:target="register">Daftar Sekarang</span>
            <span wire:loading wire:target="register">Membuat akun...</span>
            <svg wire:loading.remove wire:target="register" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </x-primary-button>
    </form>

    <div class="mt-4 pt-4 border-t border-[#E6DFD3] text-center text-xs sm:text-sm text-[#5C6660]">
        Sudah punya akun?
        <a href="{{ route('login') }}" wire:navigate.hover class="font-medium text-[#1A362D] hover:text-[#C0451B] hover:underline ml-1">Masuk di sini</a>
    </div>
</div>
