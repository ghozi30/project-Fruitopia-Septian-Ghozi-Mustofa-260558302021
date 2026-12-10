<?php

namespace App\Livewire\Storefront;

use App\Models\Wishlist;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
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
    public function mount(string $variant = 'desktop'): void
    {
        $this->variant = $variant;
        $this->refreshCount();
    }

    /**
     * Recalculate the total active favorite items in the authenticated buyer's wishlist.
     */
    #[On('wishlist-updated')]
    public function refreshCount(): void
    {
        $this->wishlistCount = Auth::check() && Auth::user()->isBuyer()
            ? Wishlist::query()
                ->where('user_id', Auth::id())
                ->whereHas('product', fn (Builder $query) => $query->active())
                ->count()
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
