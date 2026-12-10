<?php

namespace App\Livewire\Storefront;

use App\Support\OrderStatusBadgeTracker;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class NavbarOrdersBadge extends Component
{
    public int $unreadCount = 0;

    public string $variant = 'desktop';

    /**
     * Initialize the unread order status counter on mount.
     */
    public function mount(string $variant = 'desktop', ?int $initialCount = null): void
    {
        $this->variant = $variant;

        if ($initialCount !== null) {
            $this->unreadCount = $initialCount;

            return;
        }

        $this->refreshCount();
    }

    /**
     * Refresh the unread order status count for the authenticated buyer.
     */
    #[On('orders-badge-updated')]
    #[On('cart-updated')]
    public function refreshCount(): void
    {
        $this->unreadCount = Auth::check() && Auth::user()->isBuyer()
            ? OrderStatusBadgeTracker::totalUnread((int) Auth::id())
            : 0;
    }

    /**
     * Render the buyer orders navigation link with unread badge.
     */
    public function render(): View
    {
        return view('livewire.storefront.navbar-orders-badge');
    }
}
