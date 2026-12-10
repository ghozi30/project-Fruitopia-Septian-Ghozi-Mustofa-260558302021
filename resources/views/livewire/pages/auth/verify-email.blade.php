<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        $this->resetErrorBag('verification');

        $user = Auth::user();

        if (! $user) {
            $this->redirect(route('login', absolute: false), navigate: true);

            return;
        }

        if ($user->hasVerifiedEmail()) {
            $defaultRedirect = $user->isAdmin()
                ? route('admin.dashboard', absolute: false)
                : route('home', absolute: false);

            $this->redirectIntended(default: $defaultRedirect, navigate: true);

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

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div>
    <div class="mb-6 text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#E6EFE9] text-[#1A362D] border border-[#D2DFD6]" aria-hidden="true">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
            </svg>
        </span>
        <h1 class="font-display mt-3 text-3xl sm:text-4xl font-normal tracking-tight text-[#1A362D]">Verifikasi Email</h1>
        <p class="mt-2 text-xs sm:text-sm text-[#5C6660]">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </p>
    </div>

    <x-input-error :messages="$errors->get('verification')" class="mb-4" />

    @if (session('status') == 'verification-link-sent')
        <x-floating-notice
            :message="__('A new verification link has been sent to the email address you provided during registration.')"
            type="success"
        />
    @endif

    <div class="mt-5 flex flex-col sm:flex-row items-center justify-between gap-3">
        <x-primary-button wire:click="sendVerification" class="w-full sm:w-auto justify-center">
            {{ __('Resend Verification Email') }}
        </x-primary-button>

        <button wire:click="logout" type="button" class="underline text-sm font-medium text-[#5C6660] hover:text-[#1A362D] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1A362D]">
            {{ __('Log Out') }}
        </button>
    </div>
</div>
