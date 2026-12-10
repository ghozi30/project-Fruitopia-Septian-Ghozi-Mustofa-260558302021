<?php

namespace App\Livewire\Storefront;

use App\Actions\Cart\AddProductToCart;
use App\Actions\Wishlist\ToggleWishlist;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.storefront')]
class ProductDetail extends Component
{
    #[Locked]
    public int $productId;

    /**
     * @var array<int, int>
     */
    #[Locked]
    public array $relatedProductIds = [];

    public bool $showReviewsModal = false;

    public ?int $reviewRatingFilter = null;

    public int|string $quantity = 1;

    public ?string $feedbackMessage = null;

    public string $feedbackType = 'success';

    /**
     * Load the active product by slug or return 404 when missing/inactive.
     */
    public function mount(string $slug): void
    {
        $product = Product::query()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        $this->productId = $product->id;
        $this->quantity = 1;
        $this->relatedProductIds = Product::query()
            ->active()
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->pluck('id')
            ->all();
    }

    /**
     * Increase purchase quantity by 1 up to the available product stock.
     */
    public function incrementQuantity(): void
    {
        $this->resetErrorBag('quantity');

        $stock = (int) Product::query()
            ->active()
            ->whereKey($this->productId)
            ->value('stock');

        $current = max(1, (int) $this->quantity);

        if ($stock > 0 && $current < $stock) {
            $this->quantity = $current + 1;
        }
    }

    /**
     * Decrease purchase quantity by 1 down to a minimum of 1.
     */
    public function decrementQuantity(): void
    {
        $this->resetErrorBag('quantity');

        $current = (int) $this->quantity;

        if ($current > 1) {
            $this->quantity = $current - 1;
        } else {
            $this->quantity = 1;
        }
    }

    /**
     * Dismiss the inline alert feedback message.
     */
    public function dismissFeedback(): void
    {
        $this->feedbackMessage = null;
    }

    /**
     * Add the selected quantity of this fruit to the shopping cart.
     */
    public function addToCart(AddProductToCart $addProductToCart): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        if (! Auth::check()) {
            session()->flash('status', 'Silakan login terlebih dahulu untuk menambahkan buah ke keranjang.');

            $this->redirect(route('login', absolute: false), navigate: true);

            return;
        }

        /** @var User $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            $message = 'Akun Admin tidak digunakan untuk berbelanja.';
            $this->addError('cart', $message);
            $this->feedbackMessage = $message;
            $this->feedbackType = 'warning';
            $this->dispatch('notify', message: $message, type: 'warning');

            return;
        }

        $validated = $this->validate(
            [
                'quantity' => ['required', 'integer', 'min:1'],
            ],
            [
                'quantity.required' => 'Jumlah pembelian wajib diisi.',
                'quantity.integer' => 'Jumlah pembelian harus berupa angka bulat.',
                'quantity.min' => 'Jumlah pembelian minimal adalah 1 buah.',
            ],
        );

        try {
            $addProductToCart->handle($user, $this->productId, (int) $validated['quantity']);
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

        $this->quantity = 1;
        $this->feedbackMessage = 'Berhasil ditambahkan ke keranjang!';
        $this->feedbackType = 'success';

        $this->dispatch('cart-updated');
        $this->dispatch('notify', message: 'Berhasil ditambahkan ke keranjang!', type: 'success');
    }

    /**
     * Toggle this fruit in the authenticated buyer's wishlist or redirect guests to login.
     */
    public function toggleWishlist(ToggleWishlist $toggleWishlist): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        if (! Auth::check()) {
            session()->flash('status', 'Silakan login terlebih dahulu untuk menyimpan buah favorit.');

            $this->redirect(route('login', absolute: false), navigate: true);

            return;
        }

        /** @var User $user */
        $user = Auth::user();

        try {
            $result = $toggleWishlist->handle($user, $this->productId);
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

        $message = $result['added']
            ? "{$result['product']->name} ditambahkan ke daftar favorit!"
            : "{$result['product']->name} dihapus dari daftar favorit.";

        $this->feedbackMessage = $message;
        $this->feedbackType = 'success';

        $this->dispatch('wishlist-updated');
        $this->dispatch('notify', message: $message, type: 'success');
    }

    /**
     * Open the all-reviews modal, optionally filtered by a specific star rating.
     */
    public function openReviewsModal(?int $rating = null): void
    {
        $this->reviewRatingFilter = ($rating !== null && $rating >= 1 && $rating <= 5) ? $rating : null;
        $this->showReviewsModal = true;
    }

    /**
     * Close the all-reviews modal.
     */
    public function closeReviewsModal(): void
    {
        $this->showReviewsModal = false;
    }

    /**
     * Filter reviews displayed inside the modal by star rating (1-5) or null for all.
     */
    public function filterReviews(?int $rating = null): void
    {
        $this->reviewRatingFilter = ($rating !== null && $rating >= 1 && $rating <= 5) ? $rating : null;
    }

    /**
     * Render the product detail page with real-time stock and read-only buyer reviews.
     */
    public function render(): View
    {
        $product = Product::query()
            ->active()
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->findOrFail($this->productId);

        $reviews = $product->reviews()
            ->with('user:id,name')
            ->latest()
            ->limit(4)
            ->get();

        $ratingCounts = $product->reviews_count > 0
            ? $product->reviews()
                ->selectRaw('rating, COUNT(*) as aggregate')
                ->groupBy('rating')
                ->pluck('aggregate', 'rating')
                ->all()
            : [];

        $modalReviews = $this->showReviewsModal
            ? $product->reviews()
                ->with('user:id,name')
                ->when(
                    $this->reviewRatingFilter !== null,
                    fn ($query) => $query->where('rating', $this->reviewRatingFilter)
                )
                ->latest()
                ->limit(50)
                ->get()
            : collect();

        $existingCartQuantity = Auth::check() && Auth::user()->isBuyer()
            ? (int) Cart::query()
                ->where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->value('quantity')
            : 0;

        $isWishlisted = Auth::check() && Auth::user()->isBuyer()
            && Wishlist::query()
                ->where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->exists();

        $relatedOrder = array_flip($this->relatedProductIds);
        $relatedProducts = $this->relatedProductIds === []
            ? collect()
            : Product::query()
                ->active()
                ->whereIn('id', $this->relatedProductIds)
                ->withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->get()
                ->sortBy(static fn (Product $related): int => $relatedOrder[$related->id] ?? PHP_INT_MAX)
                ->values();

        return view('livewire.storefront.product-detail', [
            'product' => $product,
            'reviews' => $reviews,
            'modalReviews' => $modalReviews,
            'ratingCounts' => $ratingCounts,
            'existingCartQuantity' => $existingCartQuantity,
            'isWishlisted' => $isWishlisted,
            'relatedProducts' => $relatedProducts,
        ])->title($product->name);
    }
}
