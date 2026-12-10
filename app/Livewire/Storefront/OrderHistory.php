<?php

namespace App\Livewire\Storefront;

use App\Actions\Order\CancelOrder;
use App\Actions\Review\SubmitProductReview;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use App\Support\OrderStatusBadgeTracker;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.storefront', ['title' => 'Riwayat Pesanan Saya'])]
#[Title('Riwayat Pesanan Saya')]
class OrderHistory extends Component
{
    use WithPagination;

    /**
     * Filter tabs displayed on the buyer's order history page.
     *
     * @var array<string, string>
     */
    public const STATUS_TABS = [
        'all' => 'Semua',
        Order::STATUS_MENUNGGU => 'Menunggu',
        Order::STATUS_DIPROSES => 'Diproses',
        Order::STATUS_DIKIRIM => 'Dikirim',
        Order::STATUS_SELESAI => 'Selesai',
        Order::STATUS_DIBATALKAN => 'Dibatalkan',
    ];

    #[Url(as: 'status', except: 'all')]
    public string $statusFilter = 'all';

    #[Locked]
    public ?int $selectedOrderId = null;

    public bool $showReviewModal = false;

    public ?int $reviewOrderId = null;

    public ?int $reviewProductId = null;

    public string $reviewProductName = '';

    public string $reviewOrderNumber = '';

    public int $rating = 5;

    public string $comment = '';

    public bool $showCancelModal = false;

    #[Locked]
    public ?int $cancellingOrderId = null;

    public string $cancellingOrderNumber = '';

    public string $cancellingOrderTotal = '';

    public ?string $feedbackMessage = null;

    public string $feedbackType = 'success';

    /**
     * Ensure only authenticated buyers can access the buyer order history component.
     */
    public function boot(): void
    {
        $user = Auth::user();

        abort_unless($user?->isBuyer() && $user->is_active, 403, 'Akses ditolak. Halaman ini khusus untuk Pembeli.');
    }

    /**
     * Hydrate flash messages or pre-selected order detail while enforcing ownership.
     */
    public function mount(?Order $order = null): void
    {
        if ($order !== null && $order->exists) {
            abort_if($order->user_id !== Auth::id(), 403, 'Akses ditolak. Pesanan ini bukan milik Anda.');

            $this->selectedOrderId = $order->id;
        }

        if (session()->has('order_success')) {
            $this->feedbackMessage = (string) session('order_success');
            $this->feedbackType = 'success';
        }

        if ($this->statusFilter !== 'all' && Auth::check()) {
            OrderStatusBadgeTracker::markStatusSeen((int) Auth::id(), $this->statusFilter);
            $this->dispatch('orders-badge-updated');
        }
    }

    /**
     * Switch the active order status tab and clear unread notification badges for that status.
     */
    public function selectStatusTab(string $status): void
    {
        if (! array_key_exists($status, self::STATUS_TABS)) {
            return;
        }

        $this->statusFilter = $status;
        $this->resetPage();

        if ($status !== 'all' && Auth::check()) {
            OrderStatusBadgeTracker::markStatusSeen((int) Auth::id(), $status);
            $this->dispatch('orders-badge-updated');
        }
    }

    /**
     * Reset pagination whenever the status tab changes.
     */
    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    /**
     * Inspect a specific order's details after verifying ownership.
     */
    public function viewOrderDetail(int $orderId): void
    {
        $order = Order::query()->findOrFail($orderId);

        abort_if($order->user_id !== Auth::id(), 403, 'Akses ditolak. Pesanan ini bukan milik Anda.');

        $this->selectedOrderId = $order->id;
    }

    /**
     * Close the selected order detail modal.
     */
    public function closeOrderDetail(): void
    {
        $this->selectedOrderId = null;
    }

    /**
     * Open the star rating and review modal for a specific product inside a completed order.
     */
    public function openReviewModal(int $orderId, int $productId): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        $order = Order::query()
            ->with(['orderItems.product', 'reviews'])
            ->findOrFail($orderId);

        abort_if($order->user_id !== Auth::id(), 403, 'Akses ditolak. Anda tidak dapat mengulas pesanan milik orang lain.');

        if ($order->status !== Order::STATUS_SELESAI) {
            $message = 'Ulasan hanya dapat diberikan untuk pesanan yang sudah berstatus Selesai.';
            $this->addError('review', $message);
            $this->feedbackMessage = $message;
            $this->feedbackType = 'warning';
            $this->dispatch('notify', message: $message, type: 'warning');

            return;
        }

        $orderItem = $order->orderItems->firstWhere('product_id', $productId);

        if ($orderItem === null) {
            $message = 'Produk ini tidak ditemukan di dalam rincian pesanan tersebut.';
            $this->addError('review', $message);
            $this->feedbackMessage = $message;
            $this->feedbackType = 'warning';
            $this->dispatch('notify', message: $message, type: 'warning');

            return;
        }

        $alreadyReviewed = $order->reviews->contains(
            fn (Review $review): bool => (int) $review->product_id === $productId,
        );

        if ($alreadyReviewed) {
            $message = 'Anda sudah memberikan ulasan untuk produk ini pada pesanan tersebut.';
            $this->addError('review', $message);
            $this->feedbackMessage = $message;
            $this->feedbackType = 'warning';
            $this->dispatch('notify', message: $message, type: 'warning');

            return;
        }

        $this->reviewOrderId = $order->id;
        $this->reviewProductId = $productId;
        $this->reviewProductName = $orderItem->product?->name ?? 'Buah Fruitopia';
        $this->reviewOrderNumber = $order->order_number;
        $this->rating = 5;
        $this->comment = '';
        $this->showReviewModal = true;
    }

    /**
     * Close the review modal and reset temporary form fields.
     */
    public function closeReviewModal(): void
    {
        $this->showReviewModal = false;
        $this->reviewOrderId = null;
        $this->reviewProductId = null;
        $this->reviewProductName = '';
        $this->reviewOrderNumber = '';
        $this->rating = 5;
        $this->comment = '';
        $this->resetErrorBag(['reviewOrderId', 'reviewProductId', 'rating', 'comment', 'review']);
    }

    /**
     * Select a 1-5 star rating inside the review modal.
     */
    public function setRating(int $stars): void
    {
        if ($stars >= 1 && $stars <= 5) {
            $this->rating = $stars;
        }
    }

    /**
     * Validate and persist a buyer's product review while enforcing completed-order and uniqueness rules.
     */
    public function submitReview(SubmitProductReview $submitProductReview): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        $validated = $this->validate(
            [
                'reviewOrderId' => ['required', 'integer'],
                'reviewProductId' => ['required', 'integer'],
                'rating' => ['required', 'integer', 'min:1', 'max:5'],
                'comment' => ['nullable', 'string', 'max:500'],
            ],
            [
                'reviewOrderId.required' => 'Pesanan yang akan diulas tidak valid.',
                'reviewProductId.required' => 'Produk yang akan diulas tidak valid.',
                'rating.required' => 'Silakan pilih rating bintang antara 1 sampai 5.',
                'rating.integer' => 'Rating bintang harus berupa angka bulat.',
                'rating.min' => 'Rating minimal adalah 1 bintang.',
                'rating.max' => 'Rating maksimal adalah 5 bintang.',
                'comment.max' => 'Komentar ulasan maksimal 500 karakter.',
            ],
        );

        /** @var User $buyer */
        $buyer = Auth::user();

        try {
            $submitProductReview->handle(
                $buyer,
                (int) $validated['reviewOrderId'],
                (int) $validated['reviewProductId'],
                (int) $validated['rating'],
                $validated['comment'] ?? null,
            );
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

        $this->closeReviewModal();

        $message = 'Terima kasih! Ulasan dan rating bintang Anda berhasil dikirim.';
        $this->feedbackMessage = $message;
        $this->feedbackType = 'success';

        $this->dispatch('notify', message: $message, type: 'success');
    }

    /**
     * Open the Fresh Market confirmation modal before cancelling a buyer's pending order.
     */
    public function openCancelModal(int $orderId): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        $order = Order::query()->findOrFail($orderId);

        abort_if($order->user_id !== Auth::id(), 403, 'Akses ditolak. Pesanan ini bukan milik Anda.');

        if (! $order->canBeCancelledByBuyer()) {
            $message = 'Pesanan ini sudah tidak dapat dibatalkan.';
            $this->addError('order', $message);
            $this->feedbackMessage = $message;
            $this->feedbackType = 'warning';
            $this->dispatch('notify', message: $message, type: 'warning');

            return;
        }

        $this->cancellingOrderId = $order->id;
        $this->cancellingOrderNumber = $order->order_number;
        $this->cancellingOrderTotal = $order->formattedTotalPrice;
        $this->showCancelModal = true;
    }

    /**
     * Close the cancel order confirmation modal and clear temporary state.
     */
    public function closeCancelModal(): void
    {
        $this->showCancelModal = false;
        $this->cancellingOrderId = null;
        $this->cancellingOrderNumber = '';
        $this->cancellingOrderTotal = '';
    }

    /**
     * Confirm and execute cancellation for the order currently selected in the confirmation modal.
     */
    public function confirmCancelOrder(CancelOrder $cancelOrder): void
    {
        if ($this->cancellingOrderId === null) {
            $this->closeCancelModal();

            return;
        }

        $this->cancelOrder($this->cancellingOrderId, $cancelOrder);
    }

    /**
     * Cancel a "menunggu" order belonging to the authenticated buyer and restore stock.
     */
    public function cancelOrder(int $orderId, CancelOrder $cancelOrder): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        /** @var User $buyer */
        $buyer = Auth::user();

        try {
            $cancelledOrder = $cancelOrder->cancelByBuyer($buyer, $orderId);
        } catch (ValidationException $exception) {
            $this->closeCancelModal();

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

        $this->closeCancelModal();

        $message = "Pesanan {$cancelledOrder->order_number} berhasil dibatalkan dan stok buah telah dikembalikan.";
        $this->feedbackMessage = $message;
        $this->feedbackType = 'success';

        $this->dispatch('notify', message: $message, type: 'success');
    }

    /**
     * Dismiss the inline feedback banner.
     */
    public function dismissFeedback(): void
    {
        $this->feedbackMessage = null;
    }

    /**
     * Render the buyer's real-time order history view.
     */
    public function render(): View
    {
        $selectedOrder = null;

        if ($this->selectedOrderId !== null) {
            $selectedOrder = Order::query()
                ->where('user_id', Auth::id())
                ->with(['orderItems.product', 'reviews'])
                ->find($this->selectedOrderId);
        }

        return view('livewire.storefront.order-history', [
            'orders' => $this->buyerOrders(),
            'selectedOrder' => $selectedOrder,
            'statusUnreadCounts' => OrderStatusBadgeTracker::unreadCounts((int) Auth::id()),
        ]);
    }

    /**
     * Query paginated orders strictly scoped to the currently authenticated buyer.
     *
     * @return LengthAwarePaginator<int, Order>
     */
    protected function buyerOrders(): LengthAwarePaginator
    {
        return Order::query()
            ->where('user_id', Auth::id())
            ->with(['orderItems.product', 'reviews'])
            ->when(
                $this->statusFilter !== 'all' && array_key_exists($this->statusFilter, Order::STATUS_LABELS),
                fn (Builder $query) => $query->where('status', $this->statusFilter),
            )
            ->latest('id')
            ->paginate(8);
    }
}
