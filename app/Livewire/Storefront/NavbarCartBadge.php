<?php

namespace App\Livewire\Storefront;

use App\Models\Cart;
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
    public function mount(string $variant = 'desktop'): void
    {
        $this->variant = $variant;
        $this->refreshCount();
    }

    /**
     * Recalculate the total item quantity in the authenticated user's cart.
     */
    #[On('cart-updated')]
    public function refreshCount(): void
    {
        $this->cartCount = Auth::check() && Auth::user()->isBuyer()
            ? (int) Cart::query()->where('user_id', Auth::id())->sum('quantity')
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
