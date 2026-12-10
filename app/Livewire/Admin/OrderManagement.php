<?php

namespace App\Livewire\Admin;

use App\Actions\Order\CancelOrder;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin', ['header' => 'Kelola Pesanan Pembeli'])]
#[Title('Kelola Pesanan Pembeli')]
class OrderManagement extends Component
{
    use WithPagination;

    /**
     * Filter tabs displayed on the admin order management page.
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

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'status', except: 'all')]
    public string $statusFilter = 'all';

    #[Locked]
    public ?int $selectedOrderId = null;

    public bool $showDetailModal = false;

    public ?string $feedbackMessage = null;

    public string $feedbackType = 'success';

    /**
     * Ensure only authenticated administrators can interact with order management.
     */
    public function boot(): void
    {
        $user = Auth::user();

        abort_unless($user?->isAdmin() && $user->is_active, 403, 'Akses ditolak.');
    }

    /**
     * Reset pagination whenever the search query updates.
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Reset pagination whenever the status tab updates.
     */
    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    /**
     * Clear active search and status filters.
     */
    public function resetFilters(): void
    {
        $this->reset(['search', 'statusFilter']);
        $this->resetPage();
    }

    /**
     * Open the detail modal for a given order.
     */
    public function viewDetail(int $orderId): void
    {
        $order = Order::query()->findOrFail($orderId);

        $this->selectedOrderId = $order->id;
        $this->showDetailModal = true;
    }

    /**
     * Close the order detail modal.
     */
    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->selectedOrderId = null;
    }

    /**
     * Advance an order sequentially by exactly one step forward (menunggu -> diproses -> dikirim -> selesai).
     */
    public function advanceStatus(int $orderId): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        try {
            $updatedOrder = DB::transaction(function () use ($orderId): Order {
                $order = Order::query()->lockForUpdate()->findOrFail($orderId);

                if ($order->isLocked()) {
                    throw ValidationException::withMessages([
                        'order' => "Pesanan {$order->order_number} sudah terkunci ({$order->statusLabel}) dan statusnya tidak dapat diubah lagi.",
                    ]);
                }

                $nextStatus = $order->nextSequentialStatus();

                if ($nextStatus === null) {
                    throw ValidationException::withMessages([
                        'order' => "Pesanan {$order->order_number} tidak memiliki tahapan status berikutnya.",
                    ]);
                }

                $order->update([
                    'status' => $nextStatus,
                ]);

                return $order;
            });
        } catch (ValidationException $exception) {
            $this->handleValidationException($exception);

            return;
        }

        $this->succeed("Status pesanan {$updatedOrder->order_number} berhasil diperbarui menjadi {$updatedOrder->statusLabel}.");
    }

    /**
     * Update an order to a specific status while enforcing strict sequential progression and terminal state locking.
     */
    public function updateStatus(int $orderId, string $newStatus, CancelOrder $cancelOrder): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        if (! array_key_exists($newStatus, Order::STATUS_LABELS)) {
            $message = 'Status pesanan tujuan tidak valid.';
            $this->addError('order', $message);
            $this->warn($message);

            return;
        }

        if ($newStatus === Order::STATUS_DIBATALKAN) {
            $this->cancelOrder($orderId, $cancelOrder);

            return;
        }

        try {
            $updatedOrder = DB::transaction(function () use ($orderId, $newStatus): Order {
                $order = Order::query()->lockForUpdate()->findOrFail($orderId);

                if ($order->isLocked()) {
                    throw ValidationException::withMessages([
                        'order' => "Pesanan {$order->order_number} sudah terkunci ({$order->statusLabel}) dan statusnya tidak dapat diubah lagi.",
                    ]);
                }

                $expectedNextStatus = $order->nextSequentialStatus();

                if ($expectedNextStatus !== $newStatus) {
                    $expectedLabel = $expectedNextStatus !== null ? Order::STATUS_LABELS[$expectedNextStatus] : '-';

                    throw ValidationException::withMessages([
                        'order' => "Perubahan status pesanan {$order->order_number} wajib berurutan satu tahap ke depan (tahap berikutnya: {$expectedLabel}).",
                    ]);
                }

                $order->update([
                    'status' => $newStatus,
                ]);

                return $order;
            });
        } catch (ValidationException $exception) {
            $this->handleValidationException($exception);

            return;
        }

        $this->succeed("Status pesanan {$updatedOrder->order_number} berhasil diperbarui menjadi {$updatedOrder->statusLabel}.");
    }

    /**
     * Cancel an order in "menunggu" or "diproses" status and automatically restore product stock.
     */
    public function cancelOrder(int $orderId, CancelOrder $cancelOrder): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        /** @var User $admin */
        $admin = Auth::user();

        try {
            $cancelledOrder = $cancelOrder->cancelByAdmin($admin, $orderId);
        } catch (ValidationException $exception) {
            $this->handleValidationException($exception);

            return;
        }

        $this->succeed("Pesanan {$cancelledOrder->order_number} telah dibatalkan dan stok produk berhasil dikembalikan secara otomatis.");
    }

    /**
     * Dismiss the inline feedback banner.
     */
    public function dismissFeedback(): void
    {
        $this->feedbackMessage = null;
    }

    /**
     * Render the real-time admin order management dashboard.
     */
    public function render(): View
    {
        $groupedCounts = Order::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $statusCounts = [
            'all' => (int) $groupedCounts->sum(),
            Order::STATUS_MENUNGGU => (int) ($groupedCounts[Order::STATUS_MENUNGGU] ?? 0),
            Order::STATUS_DIPROSES => (int) ($groupedCounts[Order::STATUS_DIPROSES] ?? 0),
            Order::STATUS_DIKIRIM => (int) ($groupedCounts[Order::STATUS_DIKIRIM] ?? 0),
            Order::STATUS_SELESAI => (int) ($groupedCounts[Order::STATUS_SELESAI] ?? 0),
            Order::STATUS_DIBATALKAN => (int) ($groupedCounts[Order::STATUS_DIBATALKAN] ?? 0),
        ];

        $selectedOrder = null;

        if ($this->showDetailModal && $this->selectedOrderId !== null) {
            $selectedOrder = Order::query()
                ->with(['user:id,name,email,phone', 'orderItems.product'])
                ->find($this->selectedOrderId);
        }

        return view('livewire.admin.order-management', [
            'orders' => $this->filteredOrders(),
            'statusCounts' => $statusCounts,
            'selectedOrder' => $selectedOrder,
        ]);
    }

    /**
     * Query paginated orders filtered by status tab and search keyword.
     *
     * @return LengthAwarePaginator<int, Order>
     */
    protected function filteredOrders(): LengthAwarePaginator
    {
        $keyword = trim($this->search);

        return Order::query()
            ->with(['user:id,name,email,phone', 'orderItems.product'])
            ->when(
                $this->statusFilter !== 'all' && array_key_exists($this->statusFilter, Order::STATUS_LABELS),
                fn (Builder $query) => $query->where('status', $this->statusFilter),
            )
            ->when($keyword !== '', function (Builder $query) use ($keyword): void {
                $escaped = addcslashes($keyword, '%_\\');

                $query->where(function (Builder $subQuery) use ($escaped): void {
                    $subQuery
                        ->whereLike('order_number', "%{$escaped}%")
                        ->orWhereHas('user', function (Builder $userQuery) use ($escaped): void {
                            $userQuery->whereLike('name', "%{$escaped}%");
                        });
                });
            })
            ->latest('id')
            ->paginate(10);
    }

    /**
     * Populate Livewire validation errors and surface a warning banner.
     */
    protected function handleValidationException(ValidationException $exception): void
    {
        foreach ($exception->errors() as $field => $messages) {
            foreach ($messages as $message) {
                $this->addError($field, $message);
            }
        }

        $firstMessage = (string) collect($exception->errors())->flatten()->first();
        $this->warn($firstMessage);
    }

    /**
     * Display a success notification banner and toast.
     */
    protected function succeed(string $message): void
    {
        $this->feedbackMessage = $message;
        $this->feedbackType = 'success';

        $this->dispatch('notify', message: $message, type: 'success');
    }

    /**
     * Display a warning notification banner and toast.
     */
    protected function warn(string $message): void
    {
        $this->feedbackMessage = $message;
        $this->feedbackType = 'warning';

        $this->dispatch('notify', message: $message, type: 'warning');
    }
}
