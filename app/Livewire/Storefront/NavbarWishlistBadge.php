<?php

namespace App\Livewire\Storefront;

use App\Support\BuyerSectionBadgeTracker;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class NavbarWishlistBadge extends Component
{
    public int $wishlistCount = 0;

    public string $variant = 'desktop';

    /**
     * Initialize the wishlist badge counter on mount.
     */
    public function mount(string $variant = 'desktop', ?int $initialCount = null): void
    {
        $this->variant = $variant;

        if ($initialCount !== null) {
            $this->wishlistCount = $initialCount;

            return;
        }

        $this->refreshCount();
    }

    /**
     * Recalculate the unseen active favorite items in the authenticated buyer's wishlist.
     */
    #[On('wishlist-updated')]
    public function refreshCount(): void
    {
        $this->wishlistCount = Auth::check() && Auth::user()->isBuyer()
            ? BuyerSectionBadgeTracker::unreadWishlistCount((int) Auth::id())
            : 0;
    }

    /**
     * Render the navbar wishlist badge component.
     */
    public function render(): View
    {
        return view('livewire.storefront.navbar-wishlist-badge');
    }
}
