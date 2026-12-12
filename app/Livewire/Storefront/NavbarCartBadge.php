<?php

namespace App\Livewire\Storefront;

use App\Support\BuyerSectionBadgeTracker;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class NavbarCartBadge extends Component
{
    public int $cartCount = 0;

    public string $variant = 'desktop';

    /**
     * Initialize the cart badge counter on mount.
     */
    public function mount(string $variant = 'desktop', ?int $initialCount = null): void
    {
        $this->variant = $variant;

        if ($initialCount !== null) {
            $this->cartCount = $initialCount;

            return;
        }

        $this->refreshCount();
    }

    /**
     * Recalculate the unseen cart item quantity for the authenticated buyer.
     */
    #[On('cart-updated')]
    public function refreshCount(): void
    {
        $this->cartCount = Auth::check() && Auth::user()->isBuyer()
            ? BuyerSectionBadgeTracker::unreadCartCount((int) Auth::id())
            : 0;
    }

    /**
     * Render the navbar cart badge component.
     */
    public function render(): View
    {
        return view('livewire.storefront.navbar-cart-badge');
    }
}
