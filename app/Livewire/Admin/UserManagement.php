<?php

namespace App\Livewire\Admin;

use App\Actions\User\DeleteBuyerAccount;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin', ['header' => 'Kelola Pengguna'])]
#[Title('Kelola Pengguna')]
class UserManagement extends Component
{
    use WithPagination;

    /**
     * Filter tabs displayed on the admin buyer management page.
     *
     * @var array<string, string>
     */
    public const STATUS_TABS = [
        'all' => 'Semua',
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
    ];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'status', except: 'all')]
    public string $statusFilter = 'all';

    public ?string $feedbackMessage = null;

    public string $feedbackType = 'success';

    /**
     * Ensure only authenticated administrators can interact with user management.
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
     * Reset pagination whenever the status filter updates.
     */
    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    /**
     * Clear active search and account status filters.
     */
    public function resetFilters(): void
    {
        $this->reset(['search', 'statusFilter']);
        $this->resetPage();
    }

    /**
     * Toggle a buyer account's active status while strictly protecting administrator accounts.
     */
    public function toggleUserStatus(int $userId): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        $targetUser = User::query()->findOrFail($userId);

        if ($targetUser->id === Auth::id() || $targetUser->isAdmin()) {
            $message = 'Akun Administrator tidak dapat dinonaktifkan.';
            $this->addError('user', $message);
            $this->feedbackMessage = $message;
            $this->feedbackType = 'warning';
            $this->dispatch('notify', message: $message, type: 'warning');

            return;
        }

        $newActiveState = ! $targetUser->is_active;

        $targetUser->forceFill([
            'is_active' => $newActiveState,
        ])->save();

        $statusLabel = $newActiveState ? 'diaktifkan kembali' : 'dinonaktifkan';
        $message = "Akun pembeli {$targetUser->name} berhasil {$statusLabel}.";

        $this->feedbackMessage = $message;
        $this->feedbackType = 'success';

        $this->dispatch('notify', message: $message, type: 'success');
    }

    /**
     * Permanently delete an inactive buyer account and all of its activity records.
     */
    public function deleteUser(int $userId, DeleteBuyerAccount $deleteBuyerAccount): void
    {
        $this->resetErrorBag();
        $this->feedbackMessage = null;

        /** @var User $admin */
        $admin = Auth::user();

        try {
            $deletedName = $deleteBuyerAccount->handle($admin, $userId);
        } catch (ValidationException $exception) {
            $message = (string) collect($exception->errors())->flatten()->first();
            $this->addError('user', $message);
            $this->feedbackMessage = $message;
            $this->feedbackType = 'warning';
            $this->dispatch('notify', message: $message, type: 'warning');

            return;
        }

        $message = "Akun pembeli {$deletedName} beserta seluruh data aktivitasnya berhasil dihapus permanen.";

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
     * Render the admin buyer management table and summary counters.
     */
    public function render(): View
    {
        $groupedCounts = User::query()
            ->where('role', 'buyer')
            ->selectRaw('is_active, COUNT(*) as aggregate')
            ->groupBy('is_active')
            ->pluck('aggregate', 'is_active');

        $activeCount = (int) ($groupedCounts[1] ?? 0);
        $inactiveCount = (int) ($groupedCounts[0] ?? 0);

        $statusCounts = [
            'all' => $activeCount + $inactiveCount,
            'active' => $activeCount,
            'inactive' => $inactiveCount,
        ];

        return view('livewire.admin.user-management', [
            'buyers' => $this->filteredBuyers(),
            'statusCounts' => $statusCounts,
        ]);
    }

    /**
     * Query paginated buyer accounts with order counts and completed spending totals.
     *
     * @return LengthAwarePaginator<int, User>
     */
    protected function filteredBuyers(): LengthAwarePaginator
    {
        $keyword = trim($this->search);

        return User::query()
            ->where('role', 'buyer')
            ->withCount('orders')
            ->withSum([
                'orders as total_spent' => fn (Builder $query) => $query->where('status', Order::STATUS_SELESAI),
            ], 'total_price')
            ->when($this->statusFilter === 'active', fn (Builder $query) => $query->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn (Builder $query) => $query->where('is_active', false))
            ->when($keyword !== '', function (Builder $query) use ($keyword): void {
                $escaped = addcslashes($keyword, '%_\\');

                $query->where(function (Builder $subQuery) use ($escaped): void {
                    $subQuery
                        ->whereLike('name', "%{$escaped}%")
                        ->orWhereLike('email', "%{$escaped}%");
                });
            })
            ->latest('id')
            ->paginate(10);
    }
}
