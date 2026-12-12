<?php

namespace App\Livewire\Storefront;

use App\Actions\Order\CheckoutCodOrder;
use App\Models\Cart;
use App\Models\User;
use App\Support\BuyerSectionBadgeTracker;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.storefront', ['title' => 'Keranjang Belanja & Checkout COD'])]
#[Title('Keranjang Belanja & Checkout COD')]
class CartPage extends Component
{
    public string $shipping_phone = '';

    public string $shipping_address = '';

    public ?string $feedbackMessage = null;

    public string $feedbackType = 'success';

    /**
     * Ensure only authenticated buyers can interact with the shopping cart page.
     */
    public function boot(): void
    {
        $user = Auth::user();

        abort_unless($user?->isBuyer() && $user->is_active, 403, 'Akses ditolak. Halaman keranjang khusus untuk Pembeli.');
    }

    /**
     * Auto-fill recipient phone and shipping address from the authenticated buyer's profile.
     */
    public function mount(): void
    {
        $user = Auth::user();

        $this->shipping_phone = $user?->phone ?? '';
        $this->shipping_address = $user?->address ?? '';

        if ($user !== null) {
            BuyerSectionBadgeTracker::markCartSeen($user->id);
            $this->dispatch('cart-updated');
        }
    }

    /**
     * Increment a cart item's quantity by 1 without exceeding available product stock.
     */
    public function incrementQuantity(int $cartItemId): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        $cartItem = $this->findOwnedCartItem($cartItemId);
        $product = $cartItem->product;

        if ($product === null || ! $product->is_active) {
            $this->warn('Buah ini sedang tidak aktif. Silakan hapus item dari keranjang.');

            return;
        }

        if ($cartItem->quantity + 1 > $product->stock) {
            $unit = $product->unitLabel();
            $message = "Jumlah {$product->name} tidak boleh melebihi sisa stok tersedia ({$product->stock} {$unit}).";
            $this->addError('cart', $message);
            $this->warn($message);

            return;
        }

        $cartItem->increment('quantity');

        BuyerSectionBadgeTracker::markCartSeen((int) Auth::id());
        $this->dispatch('cart-updated');
    }

    /**
     * Decrement a cart item's quantity by 1 down to a minimum of 1.
     */
    public function decrementQuantity(int $cartItemId): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        $cartItem = $this->findOwnedCartItem($cartItemId);

        if ($cartItem->quantity > 1) {
            $cartItem->decrement('quantity');

            BuyerSectionBadgeTracker::markCartSeen((int) Auth::id());
            $this->dispatch('cart-updated');
        }
    }

    /**
     * Directly update a cart item's quantity while enforcing [1 .. product->stock].
     */
    public function updateQuantity(int $cartItemId, int $quantity): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        $cartItem = $this->findOwnedCartItem($cartItemId);
        $product = $cartItem->product;

        if ($quantity < 1) {
            $message = 'Jumlah item di keranjang minimal 1 buah.';
            $this->addError('cart', $message);
            $this->warn($message);

            return;
        }

        if ($product === null || ! $product->is_active) {
            $message = 'Buah ini sedang tidak tersedia.';
            $this->addError('cart', $message);
            $this->warn($message);

            return;
        }

        if ($quantity > $product->stock) {
            $unit = $product->unitLabel();
            $message = "Jumlah {$product->name} melebihi sisa stok tersedia ({$product->stock} {$unit}).";
            $this->addError('cart', $message);
            $this->warn($message);

            return;
        }

        $cartItem->update(['quantity' => $quantity]);

        BuyerSectionBadgeTracker::markCartSeen((int) Auth::id());
        $this->dispatch('cart-updated');
    }

    /**
     * Remove a single item from the buyer's shopping cart.
     */
    public function removeItem(int $cartItemId): void
    {
        $this->resetErrorBag();

        $cartItem = $this->findOwnedCartItem($cartItemId);
        $productName = $cartItem->product?->name ?? 'Item';

        $cartItem->delete();

        BuyerSectionBadgeTracker::markCartSeen((int) Auth::id());
        $this->feedbackMessage = "{$productName} dihapus dari keranjang.";
        $this->feedbackType = 'success';

        $this->dispatch('cart-updated');
    }

    /**
     * Dismiss the inline feedback banner.
     */
    public function dismissFeedback(): void
    {
        $this->feedbackMessage = null;
    }

    /**
     * Validate shipping details and execute atomic COD checkout.
     */
    public function checkout(CheckoutCodOrder $checkoutCodOrder): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        $validated = $this->validate(
            [
                'shipping_phone' => ['required', 'string', 'max:20'],
                'shipping_address' => ['required', 'string', 'max:500'],
            ],
            [
                'shipping_phone.required' => 'Nomor HP penerima wajib diisi.',
                'shipping_phone.max' => 'Nomor HP penerima maksimal 20 karakter.',
                'shipping_address.required' => 'Alamat lengkap pengiriman wajib diisi.',
                'shipping_address.max' => 'Alamat pengiriman maksimal 500 karakter.',
            ],
        );

        /** @var User $buyer */
        $buyer = Auth::user();

        try {
            $order = $checkoutCodOrder->handle(
                $buyer,
                $validated['shipping_phone'],
                $validated['shipping_address'],
            );
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }

            $firstMessage = (string) collect($exception->errors())->flatten()->first();
            $this->warn($firstMessage);

            return;
        }

        session()->flash(
            'order_success',
            "Pesanan {$order->order_number} berhasil dibuat dengan pembayaran COD! Terima kasih telah berbelanja di Fruitopia.",
        );

        $this->dispatch('cart-updated');

        $this->redirect(route('orders.index', absolute: false), navigate: true);
    }

    /**
     * Render the shopping cart and COD checkout page.
     */
    public function render(): View
    {
        $cartItems = Cart::query()
            ->where('user_id', Auth::id())
            ->with('product')
            ->oldest('id')
            ->get();

        $totalPrice = $cartItems->sum(
            fn (Cart $item): int => $item->product ? ((int) $item->product->price * (int) $item->quantity) : 0,
        );

        $totalUnits = (int) $cartItems->sum('quantity');

        return view('livewire.storefront.cart-page', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
            'formattedTotalPrice' => 'Rp '.number_format($totalPrice, 0, ',', '.'),
            'totalUnits' => $totalUnits,
        ]);
    }

    /**
     * Load a cart item and enforce strict buyer ownership.
     */
    protected function findOwnedCartItem(int $cartItemId): Cart
    {
        $cartItem = Cart::query()->with('product')->findOrFail($cartItemId);

        abort_if($cartItem->user_id !== Auth::id(), 403, 'Akses ditolak.');

        return $cartItem;
    }

    /**
     * Display a warning alert banner and browser toast.
     */
    protected function warn(string $message): void
    {
        $this->feedbackMessage = $message;
        $this->feedbackType = 'warning';

        $this->dispatch('notify', message: $message, type: 'warning');
    }
}
