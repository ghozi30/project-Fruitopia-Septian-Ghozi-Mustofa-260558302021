<?php

namespace App\Livewire\Storefront;

use App\Actions\Cart\AddProductToCart;
use App\Actions\Wishlist\ToggleWishlist;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use App\Support\BuyerSectionBadgeTracker;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.storefront', ['title' => 'Wishlist Buah Favorit'])]
#[Title('Wishlist Buah Favorit')]
class WishlistPage extends Component
{
    public ?string $feedbackMessage = null;

    public string $feedbackType = 'success';

    /**
     * Ensure only authenticated buyers can access the wishlist page.
     */
    public function boot(): void
    {
        $user = Auth::user();

        abort_unless($user?->isBuyer() && $user->is_active, 403, 'Akses ditolak. Halaman ini khusus untuk Pembeli.');
    }

    /**
     * Mark current wishlist items as seen when the buyer opens the wishlist page.
     */
    public function mount(): void
    {
        if (Auth::check()) {
            BuyerSectionBadgeTracker::markWishlistSeen((int) Auth::id());
            $this->dispatch('wishlist-updated');
        }
    }

    /**
     * Remove a product from the authenticated buyer's wishlist.
     */
    public function removeFromWishlist(int $productId): void
    {
        $this->resetErrorBag();

        $productName = Product::query()->whereKey($productId)->value('name') ?? 'Buah';

        $deleted = Wishlist::query()
            ->where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->delete();

        if ($deleted > 0) {
            $message = "{$productName} dihapus dari daftar favorit.";
            $this->feedbackMessage = $message;
            $this->feedbackType = 'success';

            BuyerSectionBadgeTracker::markWishlistSeen((int) Auth::id());
            $this->dispatch('wishlist-updated');
            $this->dispatch('notify', message: $message, type: 'success');
        }
    }

    /**
     * Toggle a product in the authenticated buyer's wishlist.
     */
    public function toggleWishlist(int $productId, ToggleWishlist $toggleWishlist): void
    {
        $this->resetErrorBag();

        /** @var User $buyer */
        $buyer = Auth::user();

        try {
            $result = $toggleWishlist->handle($buyer, $productId);
        } catch (ValidationException $exception) {
            $firstMessage = (string) collect($exception->errors())->flatten()->first();
            $this->feedbackMessage = $firstMessage;
            $this->feedbackType = 'warning';
            $this->dispatch('notify', message: $firstMessage, type: 'warning');

            return;
        }

        $message = $result['added']
            ? "{$result['product']->name} ditambahkan ke daftar favorit!"
            : "{$result['product']->name} dihapus dari daftar favorit.";

        $this->feedbackMessage = $message;
        $this->feedbackType = 'success';

        $this->dispatch('wishlist-updated');
        $this->dispatch('notify', message: $message, type: 'success');
    }

    /**
     * Add 1 unit of a wishlisted fruit directly to the buyer's shopping cart.
     */
    public function addToCart(int $productId, AddProductToCart $addProductToCart): void
    {
        $this->resetErrorBag();

        /** @var User $buyer */
        $buyer = Auth::user();

        try {
            $addProductToCart->handle($buyer, $productId, 1);
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }

            $firstMessage = (string) collect($exception->errors())->flatten()->first();
            $this->feedbackMessage = $firstMessage;
            $this->feedbackType = 'warning';
            $this->dispatch('notify', message: $firstMessage, type: 'warning');

            return;
        }

        $this->feedbackMessage = 'Berhasil ditambahkan ke keranjang!';
        $this->feedbackType = 'success';

        $this->dispatch('cart-updated');
        $this->dispatch('notify', message: 'Berhasil ditambahkan ke keranjang!', type: 'success');
    }

    /**
     * Dismiss the inline feedback banner.
     */
    public function dismissFeedback(): void
    {
        $this->feedbackMessage = null;
    }

    /**
     * Render the buyer's favorite fruits page with real-time stock updates.
     */
    public function render(): View
    {
        $wishlistItems = Wishlist::query()
            ->where('user_id', Auth::id())
            ->whereHas('product', fn (Builder $query) => $query->active())
            ->with([
                'product' => fn ($query) => $query
                    ->withAvg('reviews', 'rating')
                    ->withCount('reviews'),
            ])
            ->latest('id')
            ->get();

        return view('livewire.storefront.wishlist-page', [
            'wishlistItems' => $wishlistItems,
        ]);
    }
}
