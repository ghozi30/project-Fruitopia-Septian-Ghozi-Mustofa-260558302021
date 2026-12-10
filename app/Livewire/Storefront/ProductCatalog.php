<?php

namespace App\Livewire\Storefront;

use App\Actions\Cart\AddProductToCart;
use App\Actions\Wishlist\ToggleWishlist;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.storefront', ['title' => 'Katalog Buah Segar'])]
#[Title('Katalog Buah Segar')]
class ProductCatalog extends Component
{
    use WithPagination;

    /**
     * Supported catalog sorting options keyed by query parameter value.
     *
     * @var array<string, string>
     */
    public const SORT_OPTIONS = [
        'latest' => 'Terbaru',
        'price_asc' => 'Harga: Rendah ke Tinggi',
        'price_desc' => 'Harga: Tinggi ke Rendah',
        'name_asc' => 'Nama: A-Z',
    ];

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'sort', except: 'latest')]
    public string $sortBy = 'latest';

    #[Url(as: 'available', except: false)]
    public bool $onlyAvailable = false;

    public ?string $feedbackMessage = null;

    public string $feedbackType = 'success';

    /**
     * Reset pagination whenever search, sort order, or stock filter changes.
     */
    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'sortBy', 'onlyAvailable'], true)) {
            $this->resetPage();
        }
    }

    /**
     * Clear all active search and filter controls and return to page 1.
     */
    public function resetFilters(): void
    {
        $this->reset(['search', 'sortBy', 'onlyAvailable']);
        $this->resetPage();
        $this->dispatch('navbar-search-synced', search: '');
    }

    /**
     * Synchronize the live search term typed in the storefront navbar.
     */
    #[On('catalog-search-updated')]
    public function setSearchFromNavbar(string $search = ''): void
    {
        $this->search = $search;
        $this->resetPage();
    }

    /**
     * Set quick category keyword filter and return to page 1.
     */
    public function selectCategory(string $term): void
    {
        $this->search = $term;
        $this->resetPage();
        $this->dispatch('navbar-search-synced', search: $term);
    }

    /**
     * Dismiss the inline feedback banner.
     */
    public function dismissFeedback(): void
    {
        $this->feedbackMessage = null;
    }

    /**
     * Quickly add 1 unit of a product directly from its catalog card.
     */
    public function addToCart(int $productId, AddProductToCart $addProductToCart): void
    {
        $this->resetErrorBag();

        if (! Auth::check()) {
            session()->flash('status', 'Silakan login terlebih dahulu untuk menambahkan buah ke keranjang.');

            $this->redirect(route('login', absolute: false), navigate: true);

            return;
        }

        /** @var User $user */
        $user = Auth::user();

        try {
            $addProductToCart->handle($user, $productId, 1);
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
     * Toggle a product in the authenticated buyer's wishlist or redirect guests to login.
     */
    public function toggleWishlist(int $productId, ToggleWishlist $toggleWishlist): void
    {
        $this->resetErrorBag();

        if (! Auth::check()) {
            session()->flash('status', 'Silakan login terlebih dahulu untuk menyimpan buah favorit.');

            $this->redirect(route('login', absolute: false), navigate: true);

            return;
        }

        /** @var User $user */
        $user = Auth::user();

        try {
            $result = $toggleWishlist->handle($user, $productId);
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
     * Render the public fruit catalog view.
     */
    public function render(): View
    {
        $wishlistedProductIds = Auth::check() && Auth::user()->isBuyer()
            ? Wishlist::query()
                ->where('user_id', Auth::id())
                ->pluck('product_id')
                ->map(fn (mixed $id): int => (int) $id)
                ->all()
            : [];

        return view('livewire.storefront.product-catalog', [
            'products' => $this->catalogProducts(),
            'monthlyTopProducts' => $this->monthlyTopProducts(),
            'wishlistedProductIds' => $wishlistedProductIds,
            'hasActiveFilters' => trim($this->search) !== ''
                || $this->sortBy !== 'latest'
                || $this->onlyAvailable,
        ]);
    }

    /**
     * Build the top 3 active best-selling fruits aligned with the Admin Dashboard ranking
     * from completed ("selesai") orders so storefront and admin metrics always match.
     *
     * @return list<array{id: int, rank: int, name: string, slug: string, formatted_price: string, image_url: string, webp_url: ?string, total_sold: int, is_monthly: bool}>
     */
    protected function monthlyTopProducts(): array
    {
        $topRows = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.status', Order::STATUS_SELESAI)
            ->where('products.is_active', true)
            ->groupBy('products.id', 'products.name')
            ->select('products.id', DB::raw('COALESCE(SUM(order_items.quantity), 0) as total_sold'))
            ->orderByDesc('total_sold')
            ->orderBy('products.name')
            ->limit(3)
            ->get();

        $rankedEntries = [];
        $selectedIds = [];

        foreach ($topRows as $row) {
            $productId = (int) $row->id;
            $totalSold = (int) $row->total_sold;

            if ($totalSold <= 0) {
                continue;
            }

            $selectedIds[] = $productId;
            $rankedEntries[] = [
                'id' => $productId,
                'total_sold' => $totalSold,
                'is_monthly' => false,
            ];
        }

        if ($selectedIds === []) {
            return [];
        }

        $productsById = Product::query()
            ->active()
            ->whereIn('id', $selectedIds)
            ->get()
            ->keyBy('id');

        $slides = [];

        foreach ($rankedEntries as $entry) {
            $product = $productsById->get($entry['id']);

            if ($product === null) {
                continue;
            }

            $slides[] = [
                'id' => $product->id,
                'rank' => count($slides) + 1,
                'name' => $product->name,
                'slug' => $product->slug,
                'formatted_price' => $product->formattedPrice,
                'image_url' => $product->imageUrl ?? asset('storage/products/default-fruit.jpg'),
                'webp_url' => $product->webpUrl,
                'total_sold' => $entry['total_sold'],
                'is_monthly' => $entry['is_monthly'],
            ];
        }

        return $slides;
    }

    /**
     * Query active storefront products filtered, sorted, and paginated.
     *
     * @return LengthAwarePaginator<int, Product>
     */
    protected function catalogProducts(): LengthAwarePaginator
    {
        $keyword = trim($this->search);
        $escapedKeyword = addcslashes($keyword, '%_\\');

        $query = Product::query()
            ->active()
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($keyword !== '', fn (Builder $builder) => $builder->whereLike('name', "%{$escapedKeyword}%"))
            ->when($this->onlyAvailable, fn (Builder $builder) => $builder->available());

        match ($this->sortBy) {
            'price_asc' => $query->orderBy('price', 'asc')->orderBy('id', 'desc'),
            'price_desc' => $query->orderBy('price', 'desc')->orderBy('id', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest('id'),
        };

        return $query->paginate(12);
    }
}
