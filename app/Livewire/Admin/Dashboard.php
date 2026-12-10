<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin', ['header' => 'Dashboard Admin Fruitopia'])]
#[Title('Dashboard Admin Fruitopia')]
class Dashboard extends Component
{
    /**
     * Abbreviated Indonesian month labels from January to December.
     *
     * @var list<string>
     */
    public const MONTH_LABELS = [
        'Jan',
        'Feb',
        'Mar',
        'Apr',
        'Mei',
        'Jun',
        'Jul',
        'Agu',
        'Sep',
        'Okt',
        'Nov',
        'Des',
    ];

    /**
     * Ensure only authenticated administrators can access the admin summary dashboard.
     */
    public function boot(): void
    {
        $user = Auth::user();

        abort_unless($user?->isAdmin() && $user->is_active, 403, 'Akses ditolak.');
    }

    /**
     * Render real-time summary cards, low-stock warnings, and Chart.js sales analytics.
     */
    public function render(): View
    {
        $currentYear = (int) now()->year;
        $todayStart = today()->startOfDay();
        $todayEnd = today()->endOfDay();

        $orderStats = Order::query()
            ->selectRaw('SUM(CASE WHEN created_at >= ? AND created_at <= ? THEN 1 ELSE 0 END) as today_orders_count', [$todayStart, $todayEnd])
            ->selectRaw('SUM(CASE WHEN status = ? THEN total_price ELSE 0 END) as completed_revenue_total', [Order::STATUS_SELESAI])
            ->selectRaw('SUM(CASE WHEN status = ? AND created_at >= ? AND created_at <= ? THEN total_price ELSE 0 END) as today_completed_revenue', [Order::STATUS_SELESAI, $todayStart, $todayEnd])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as pending_orders_count', [Order::STATUS_MENUNGGU])
            ->first();

        $todayOrdersCount = (int) ($orderStats->today_orders_count ?? 0);
        $completedRevenueTotal = (int) ($orderStats->completed_revenue_total ?? 0);
        $todayCompletedRevenue = (int) ($orderStats->today_completed_revenue ?? 0);
        $pendingOrdersCount = (int) ($orderStats->pending_orders_count ?? 0);

        $lowStockBaseQuery = Product::query()
            ->active()
            ->where('stock', '<=', Product::LOW_STOCK_THRESHOLD);

        $lowStockCount = (clone $lowStockBaseQuery)->count();

        /** @var Collection<int, Product> $lowStockProducts */
        $lowStockProducts = $lowStockBaseQuery
            ->orderBy('stock')
            ->orderBy('name')
            ->limit(10)
            ->get();

        $monthlySalesChart = $this->buildMonthlySalesChart($currentYear);
        $topProductsChart = $this->buildTopSellingProductsChart();

        $this->dispatch(
            'dashboard-charts-synced',
            monthlyLabels: $monthlySalesChart['labels'],
            monthlyValues: $monthlySalesChart['values'],
            topLabels: $topProductsChart['labels'],
            topValues: $topProductsChart['values'],
        );

        return view('livewire.admin.dashboard', [
            'currentYear' => $currentYear,
            'todayOrdersCount' => $todayOrdersCount,
            'completedRevenueTotal' => $completedRevenueTotal,
            'formattedCompletedRevenue' => $this->formatRupiah($completedRevenueTotal),
            'todayCompletedRevenue' => $todayCompletedRevenue,
            'formattedTodayCompletedRevenue' => $this->formatRupiah($todayCompletedRevenue),
            'pendingOrdersCount' => $pendingOrdersCount,
            'lowStockCount' => $lowStockCount,
            'lowStockProducts' => $lowStockProducts,
            'monthlySalesChart' => $monthlySalesChart,
            'topProductsChart' => $topProductsChart,
        ]);
    }

    /**
     * Build monthly revenue dataset (January–December) strictly from completed ("selesai") orders.
     *
     * @return array{labels: list<string>, values: list<int>}
     */
    protected function buildMonthlySalesChart(int $year): array
    {
        $driver = DB::connection()->getDriverName();

        $monthExpression = match ($driver) {
            'sqlite' => "CAST(strftime('%m', created_at) AS INTEGER)",
            'pgsql' => 'EXTRACT(MONTH FROM created_at)',
            default => 'MONTH(created_at)',
        };

        $rawMonthlyTotals = Order::query()
            ->where('status', Order::STATUS_SELESAI)
            ->whereYear('created_at', $year)
            ->selectRaw("{$monthExpression} as month_number, COALESCE(SUM(total_price), 0) as monthly_revenue")
            ->groupByRaw($monthExpression)
            ->pluck('monthly_revenue', 'month_number');

        $values = [];

        for ($month = 1; $month <= 12; $month++) {
            $paddedKey = sprintf('%02d', $month);
            $values[] = (int) ($rawMonthlyTotals[$month] ?? $rawMonthlyTotals[$paddedKey] ?? 0);
        }

        return [
            'labels' => self::MONTH_LABELS,
            'values' => $values,
        ];
    }

    /**
     * Build Top 5 best-selling fruits dataset strictly from completed ("selesai") orders.
     *
     * @return array{
     *     labels: list<string>,
     *     values: list<int>,
     *     items: list<array{id: int, name: string, total_sold: int, total_revenue: int, formatted_revenue: string}>
     * }
     */
    protected function buildTopSellingProductsChart(): array
    {
        $rows = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.status', Order::STATUS_SELESAI)
            ->select([
                'products.id',
                'products.name',
            ])
            ->selectRaw('COALESCE(SUM(order_items.quantity), 0) as total_sold')
            ->selectRaw('COALESCE(SUM(order_items.quantity * order_items.price), 0) as total_revenue')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->orderBy('products.name')
            ->limit(5)
            ->get();

        $labels = [];
        $values = [];
        $items = [];

        foreach ($rows as $row) {
            $sold = (int) $row->total_sold;
            $revenue = (int) $row->total_revenue;

            $labels[] = (string) $row->name;
            $values[] = $sold;
            $items[] = [
                'id' => (int) $row->id,
                'name' => (string) $row->name,
                'total_sold' => $sold,
                'total_revenue' => $revenue,
                'formatted_revenue' => $this->formatRupiah($revenue),
            ];
        }

        return [
            'labels' => $labels,
            'values' => $values,
            'items' => $items,
        ];
    }

    /**
     * Format an integer amount as Indonesian Rupiah (e.g. "Rp 125.000").
     */
    protected function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
