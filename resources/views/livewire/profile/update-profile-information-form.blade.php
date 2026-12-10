<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();

        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
        $this->address = $user->address ?? '';
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function sendVerification(): void
    {
        $this->resetErrorBag('verification');

        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $throttleKey = 'verify-email:'.$user->id;

        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            $this->addError('verification', "Terlalu banyak permintaan tautan verifikasi. Coba lagi dalam {$seconds} detik.");

            return;
        }

        RateLimiter::hit($throttleKey, 60);

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section>
    <header>
        <h2 class="font-display text-2xl font-normal text-[#1A362D]">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-[#5C6660]">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form wire:submit="updateProfileInformation" class="mt-6 space-y-6">
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input wire:model="name" id="name" name="name" type="text" class="mt-1 block w-full" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" name="email" type="email" class="mt-1 block w-full" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-[#1A362D]">
                        {{ __('Your email address is unverified.') }}

                        <button wire:click.prevent="sendVerification" class="underline text-sm font-medium text-[#C0451B] hover:text-[#1A362D] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1A362D]">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    <x-input-error class="mt-2" :messages="$errors->get('verification')" />

                    @if (session('status') === 'verification-link-sent')
                        <x-floating-notice
                            :message="__('A new verification link has been sent to your email address.')"
                            type="success"
                        />
                    @endif
                </div>
            @endif
        </div>

        <!-- Phone -->
        <div>
            <x-input-label for="phone" :value="__('Nomor HP')" />
            <x-text-input wire:model="phone" id="phone" name="phone" type="text" class="mt-1 block w-full" placeholder="Contoh: 081234567890" />
            <p class="mt-1 text-xs text-[#5C6660]">
                {{ __('Nomor HP ini akan terisi otomatis saat proses Checkout COD.') }}
            </p>
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <!-- Address -->
        <div>
            <x-input-label for="address" :value="__('Alamat Lengkap Pengiriman')" />
            <textarea wire:model="address" id="address" name="address" rows="3" class="mt-1 block w-full bg-[#FAF6F0] border-[#E6DFD3] text-[#1A362D] placeholder-[#5C6660] focus:border-[#1A362D] focus:ring-[#1A362D] rounded-md" placeholder="Contoh: Jl. Buah Segar No. 12, RT 03/RW 05, Kelurahan Menteng, Jakarta Pusat"></textarea>
            <p class="mt-1 text-xs text-[#5C6660]">
                {{ __('Alamat pengiriman ini akan terisi otomatis saat proses Checkout COD.') }}
            </p>
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            <x-action-message class="me-3" on="profile-updated">
                {{ __('Saved.') }}
            </x-action-message>
        </div>
    </form>
</section>
