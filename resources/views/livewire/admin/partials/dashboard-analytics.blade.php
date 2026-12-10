        <!-- Analytics Workbench: Monthly Sales Chart (7 cols) + Top 5 Best-Selling Fruits (5 cols) -->
        <div
            x-data="(() => {
                let monthlyChart = null;
                let topDoughnutChart = null;
                const palette = ['#16382B', '#C0451B', '#2D6A4F', '#D97706', '#55635C'];
                const toPlainArray = (val) => Array.isArray(val) ? Array.from(val) : [];

                return {
                    chartMode: 'bar',
                    monthlyLabels: @js($monthlySalesChart['labels']),
                    monthlyValues: @js($monthlySalesChart['values']),
                    topLabels: @js($topProductsChart['labels']),
                    topValues: @js($topProductsChart['values']),
                    init() {
                        this.bootCharts();
                    },
                    destroyCharts() {
                        if (monthlyChart) {
                            monthlyChart.destroy();
                            monthlyChart = null;
                        }
                        if (topDoughnutChart) {
                            topDoughnutChart.destroy();
                            topDoughnutChart = null;
                        }
                    },
                    bootCharts() {
                        if (typeof window.Chart === 'undefined') {
                            setTimeout(() => this.bootCharts(), 120);
                            return;
                        }

                        this.renderMonthlyChart();
                        this.renderTopDoughnutChart();
                    },
                    setChartMode(mode) {
                        if (this.chartMode === mode) {
                            return;
                        }

                        this.chartMode = mode;
                        this.renderMonthlyChart();
                    },
                    renderMonthlyChart() {
                        const canvas = this.$refs.monthlySalesCanvas;
                        if (! canvas || typeof window.Chart === 'undefined') {
                            return;
                        }

                        if (monthlyChart) {
                            monthlyChart.destroy();
                            monthlyChart = null;
                        }

                        const isLine = this.chartMode === 'line';

                        monthlyChart = new window.Chart(canvas, {
                            type: isLine ? 'line' : 'bar',
                            data: {
                                labels: toPlainArray(this.monthlyLabels),
                                datasets: [{
                                    label: 'Pendapatan Selesai (Rp)',
                                    data: toPlainArray(this.monthlyValues),
                                    backgroundColor: isLine ? 'rgba(22, 56, 43, 0.12)' : '#16382B',
                                    hoverBackgroundColor: '#C0451B',
                                    borderColor: '#16382B',
                                    borderWidth: isLine ? 2.5 : 0,
                                    borderRadius: isLine ? 0 : 7,
                                    maxBarThickness: 30,
                                    fill: isLine,
                                    tension: 0.32,
                                    pointRadius: isLine ? 4 : 0,
                                    pointHoverRadius: isLine ? 6 : 0,
                                    pointBackgroundColor: '#FFFDF8',
                                    pointBorderColor: '#047857',
                                    pointBorderWidth: 2,
                                }],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: '#064e3b',
                                        titleColor: '#ffffff',
                                        bodyColor: '#fde68a',
                                        padding: 12,
                                        cornerRadius: 10,
                                        callbacks: {
                                            label: (ctx) => 'Rp ' + Number(ctx.parsed.y || 0).toLocaleString('id-ID'),
                                        },
                                    },
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        border: { display: false },
                                        ticks: {
                                            callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID'),
                                            font: { size: 11, weight: '600' },
                                            color: '#334155',
                                        },
                                        grid: { color: '#DCECE2' },
                                    },
                                    x: {
                                        border: { display: false },
                                        grid: { display: false },
                                        ticks: { font: { size: 11, weight: '700' }, color: '#064e3b' },
                                    },
                                },
                            },
                        });
                    },
                    renderTopDoughnutChart() {
                        const canvas = this.$refs.topDoughnutCanvas;
                        const values = toPlainArray(this.topValues);

                        if (! canvas || values.length === 0 || typeof window.Chart === 'undefined') {
                            if (topDoughnutChart) {
                                topDoughnutChart.destroy();
                                topDoughnutChart = null;
                            }
                            return;
                        }

                        if (topDoughnutChart) {
                            topDoughnutChart.destroy();
                            topDoughnutChart = null;
                        }

                        topDoughnutChart = new window.Chart(canvas, {
                            type: 'doughnut',
                            data: {
                                labels: toPlainArray(this.topLabels),
                                datasets: [{
                                    data: values,
                                    backgroundColor: palette,
                                    borderWidth: 2.5,
                                    borderColor: '#F9FCF9',
                                    hoverOffset: 5,
                                }],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                cutout: '70%',
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: '#064e3b',
                                        titleColor: '#ffffff',
                                        bodyColor: '#fde68a',
                                        padding: 10,
                                        cornerRadius: 10,
                                        callbacks: {
                                            label: (ctx) => ' ' + ctx.label + ': ' + Number(ctx.parsed || 0) + ' buah terjual',
                                        },
                                    },
                                },
                            },
                        });
                    },
                    syncFromLivewire(detail) {
                        this.monthlyLabels = toPlainArray(detail.monthlyLabels ?? this.monthlyLabels);
                        this.monthlyValues = toPlainArray(detail.monthlyValues ?? this.monthlyValues);
                        this.topLabels = toPlainArray(detail.topLabels ?? []);
                        this.topValues = toPlainArray(detail.topValues ?? []);

                        if (monthlyChart) {
                            monthlyChart.data.labels = toPlainArray(this.monthlyLabels);
                            monthlyChart.data.datasets[0].data = toPlainArray(this.monthlyValues);
                            monthlyChart.update('none');
                        } else {
                            this.$nextTick(() => this.renderMonthlyChart());
                        }

                        if (this.topValues.length === 0) {
                            if (topDoughnutChart) {
                                topDoughnutChart.destroy();
                                topDoughnutChart = null;
                            }
                            return;
                        }

                        if (topDoughnutChart) {
                            topDoughnutChart.data.labels = toPlainArray(this.topLabels);
                            topDoughnutChart.data.datasets[0].data = toPlainArray(this.topValues);
                            topDoughnutChart.update('none');
                        } else {
                            this.$nextTick(() => this.renderTopDoughnutChart());
                        }
                    }
                };
            })()"
            x-on:dashboard-charts-synced.window="syncFromLivewire($event.detail)"
            x-on:livewire:navigating.window="destroyCharts()"
            class="grid grid-cols-1 lg:grid-cols-12 gap-5"
        >
            <!-- Chart 1: Monthly Sales Revenue (7 cols) -->
            <section class="lg:col-span-7 rounded-xl bg-white border border-[#E6DFD5] p-5 sm:p-6 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-[#E6DFD5]">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-display text-2xl font-normal text-[#16382B] tracking-tight">
                                    Grafik Penjualan Bulanan ({{ $currentYear }})
                                </h3>
                                <span class="rounded-full bg-[#E4EFE8] border border-[#D0E2D7] px-2.5 py-0.5 text-[11px] font-medium text-[#16382B]">
                                    Selesai
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs text-[#55635C]">
                                Realisasi omzet bulanan khusus dari pesanan berstatus <strong>Selesai</strong>.
                            </p>
                        </div>

                        <!-- Functional Chart Mode Switcher -->
                        <div class="inline-flex items-center rounded-lg bg-[#FAF7F2] p-1 border border-[#E6DFD5]" role="group" aria-label="Tampilan grafik penjualan">
                            <button
                                type="button"
                                x-on:click="setChartMode('bar')"
                                :aria-pressed="chartMode === 'bar' ? 'true' : 'false'"
                                :class="chartMode === 'bar' ? 'bg-[#16382B] text-white' : 'text-[#55635C] hover:text-[#16382B]'"
                                class="rounded-md px-2.5 py-1 text-xs font-medium transition-colors"
                            >
                                Batang
                            </button>
                            <button
                                type="button"
                                x-on:click="setChartMode('line')"
                                :aria-pressed="chartMode === 'line' ? 'true' : 'false'"
                                :class="chartMode === 'line' ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-950 hover:bg-emerald-800/10'"
                                class="rounded-lg px-2.5 py-1 text-xs font-bold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700"
                            >
                                Tren
                            </button>
                        </div>
                    </div>

                    <!-- Real Monthly Insight Strip -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 my-3.5 rounded-xl bg-[#EAF6EE] border border-[#CDE6D7] p-3 text-xs">
                        <div>
                            <span class="block text-[11px] font-semibold text-emerald-900/75">Puncak Bulanan</span>
                            <strong class="mt-0.5 block font-extrabold text-emerald-950 tabular-nums">
                                @if ($peakMonthLabel !== null)
                                    {{ $peakMonthLabel }} ({{ $formattedPeakMonthRevenue }})
                                @else
                                    Belum tercatat
                                @endif
                            </strong>
                        </div>
                        <div>
                            <span class="block text-[11px] font-semibold text-emerald-900/75">Bulan Aktif</span>
                            <strong class="mt-0.5 block font-extrabold text-emerald-950 tabular-nums">
                                {{ $activeSalesMonthsCount }} dari 12 bulan
                            </strong>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <span class="block text-[11px] font-semibold text-emerald-900/75">Akumulasi Selesai</span>
                            <strong class="mt-0.5 block font-extrabold text-emerald-800 tabular-nums">
                                {{ $formattedCompletedRevenue }}
                            </strong>
                        </div>
                    </div>

                    <div wire:ignore class="relative h-64 sm:h-72 w-full pt-2">
                        <canvas x-ref="monthlySalesCanvas" role="img" aria-label="Grafik Penjualan Bulanan"></canvas>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-[#D5EBDD] flex items-center justify-between text-xs text-slate-600">
                    <span>Pesanan berstatus menunggu, diproses, dikirim, atau dibatalkan tidak dihitung</span>
                    <span class="font-extrabold text-emerald-950 tabular-nums">Tahun {{ $currentYear }}</span>
                </div>
            </section>

            <!-- Chart 2: 5 Buah Terlaris (5 cols) -->
            <section class="lg:col-span-5 rounded-xl bg-white border border-[#E6DFD5] p-5 sm:p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2 pb-4 border-b border-[#E6DFD5]">
                        <div>
                            <h3 class="font-display text-2xl font-normal text-[#16382B] tracking-tight">
                                5 Buah Terlaris
                            </h3>
                            <p class="mt-0.5 text-xs text-[#55635C]">
                                Peringkat volume unit terjual dari transaksi <strong>Selesai</strong>.
                            </p>
                        </div>
                        <span class="rounded-full bg-[#C0451B]/12 border border-[#C0451B]/30 px-2.5 py-0.5 text-[11px] font-semibold text-[#C0451B] shrink-0">
                            Top 5 Unit
                        </span>
                    </div>

                    @if (empty($topProductsChart['items']))
                        <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-[#B9DFCA] bg-[#EDF7F0] px-6 py-12 text-center my-4">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#FFFDF8] border border-[#C6E3D2] text-emerald-800">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                                </svg>
                            </div>
                            <h4 class="mt-3 text-sm font-extrabold text-emerald-950">
                                Belum ada data penjualan selesai
                            </h4>
                            <p class="mt-1 text-xs text-slate-600 max-w-xs leading-relaxed">
                                Peringkat buah terisi otomatis segera setelah pesanan dikonfirmasi selesai.
                            </p>
                            <a
                                href="{{ route('admin.orders') }}"
                                wire:navigate.hover
                                class="mt-4 inline-flex min-h-[38px] items-center gap-1.5 rounded-xl bg-emerald-700 px-3.5 py-2 text-xs font-bold text-white hover:bg-emerald-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 transition"
                            >
                                <span>Periksa Pesanan Masuk</span>
                            </a>
                        </div>
                    @else
                        @php
                            $totalTopUnits = max(1, array_sum($topProductsChart['values']));
                            $maxSold = max(1, max(array_column($topProductsChart['items'], 'total_sold')));
                            $leaderItem = $topProductsChart['items'][0];
                            $leaderShare = round(($leaderItem['total_sold'] / $totalTopUnits) * 100);
                            $swatchClasses = [
                                'bg-emerald-800 text-white',
                                'bg-emerald-700 text-white',
                                'bg-amber-300 text-slate-950',
                                'bg-teal-700 text-white',
                                'bg-slate-700 text-white',
                            ];
                            $barClasses = [
                                'bg-emerald-700',
                                'bg-emerald-500',
                                'bg-amber-500',
                                'bg-teal-600',
                                'bg-slate-500',
                            ];
                        @endphp

                        <!-- Compact Donut + Warm Highlight Leader Box -->
                        <div class="flex items-center gap-4 my-3.5 rounded-xl bg-gradient-to-r from-[#FEF6E2] to-[#EAF6EE] border border-amber-200/80 p-3.5">
                            <div wire:ignore class="relative h-28 w-28 shrink-0">
                                <canvas x-ref="topDoughnutCanvas" role="img" aria-label="Grafik Komposisi Buah Terlaris"></canvas>
                                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
                                    <span class="text-[10px] uppercase font-bold text-slate-600">Total</span>
                                    <span class="text-base font-extrabold text-emerald-950 leading-tight tabular-nums">
                                        {{ array_sum($topProductsChart['values']) }}
                                    </span>
                                    <span class="text-[10px] font-semibold text-emerald-800">unit</span>
                                </div>
                            </div>

                            <div class="min-w-0 flex-1 space-y-1">
                                <span class="inline-flex items-center rounded-md bg-amber-300/80 px-2 py-0.5 text-[10px] font-extrabold text-amber-950">
                                    Peringkat #1
                                </span>
                                <p class="truncate text-sm sm:text-base font-extrabold text-emerald-950">
                                    {{ $leaderItem['name'] }}
                                </p>
                                <p class="text-xs text-slate-700 tabular-nums">
                                    Menyumbang <strong class="text-emerald-950">{{ $leaderShare }}%</strong> unit Top 5 ({{ $leaderItem['formatted_revenue'] }})
                                </p>
                            </div>
                        </div>

                        <!-- Ranked Ledger Rows -->
                        <div class="mt-3 space-y-2.5">
                            @foreach ($topProductsChart['items'] as $index => $topItem)
                                @php
                                    $percentage = round(($topItem['total_sold'] / $maxSold) * 100);
                                    $swatch = $swatchClasses[$index % count($swatchClasses)];
                                    $barColor = $barClasses[$index % count($barClasses)];
                                @endphp
                                <div class="rounded-xl bg-[#EEF7F1] border border-[#D4EBD9] px-3 py-2 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md text-[10px] font-extrabold tabular-nums {{ $swatch }}">
                                                {{ $index + 1 }}
                                            </span>
                                            <span class="truncate font-bold text-emerald-950">{{ $topItem['name'] }}</span>
                                        </div>
                                        <div class="shrink-0 text-right text-xs tabular-nums">
                                            <span class="font-extrabold text-emerald-900">{{ $topItem['total_sold'] }} unit</span>
                                            <span class="text-slate-600">({{ $topItem['formatted_revenue'] }})</span>
                                        </div>
                                    </div>
                                    <div class="h-1.5 w-full bg-[#D7ECE0] rounded-full overflow-hidden">
                                        <div class="h-full {{ $barColor }} rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        </div>
