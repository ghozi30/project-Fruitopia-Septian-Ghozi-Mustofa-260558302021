<div wire:poll.30s.visible class="py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Page Heading -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#E6DFD3] pb-6">
            <div>
                <h1 class="font-display text-3xl sm:text-5xl font-normal text-[#1A362D] tracking-tight">
                    Riwayat &amp; Status <em class="italic">Pesanan</em>
                </h1>
                <p class="mt-1.5 text-sm text-[#5C6660]">
                    Pantau perkembangan pengiriman pesanan Anda secara langsung dan berikan ulasan setelah pesanan selesai.
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                <a
                    href="{{ route('cart.index') }}"
                    wire:navigate.hover
                    class="inline-flex items-center gap-2 rounded-full border border-[#E6DFD3] bg-white px-4 py-2 text-xs font-medium text-[#1A362D] hover:border-[#1A362D] transition"
                >
                    <span>Buka Keranjang</span>
                </a>
                <a
                    href="{{ route('home') }}"
                    wire:navigate.hover
                    class="inline-flex items-center gap-2 rounded-full bg-[#1A362D] px-5 py-2 text-xs font-medium text-[#FAF6F0] hover:bg-[#132922] transition"
                >
                    <span>Belanja Lagi</span>
                </a>
            </div>
        </div>

        <!-- Floating 5s Feedback Notification -->
        <x-floating-notice
            :message="$feedbackMessage ?? $errors->first('order') ?? $errors->first('review')"
            :type="$feedbackType === 'success' && ! $errors->has('order') && ! $errors->has('review') ? 'success' : 'warning'"
            :dismiss="$feedbackMessage ? 'dismissFeedback' : null"
        />

        <!-- Status Filter Tabs -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:flex md:flex-wrap md:items-center gap-2 rounded-xl bg-white border border-[#E6DFD3] p-2.5">
            @foreach (\App\Livewire\Storefront\OrderHistory::STATUS_TABS as $tabKey => $tabLabel)
                @php
                    $tabUnread = $tabKey !== 'all' ? (int) ($statusUnreadCounts[$tabKey] ?? 0) : 0;
                @endphp
                <button
                    wire:key="order-status-tab-{{ $tabKey }}"
                    type="button"
                    wire:click="selectStatusTab('{{ $tabKey }}')"
                    class="relative inline-flex min-h-[36px] items-center justify-center rounded-full px-4 py-1.5 text-xs sm:text-sm font-medium transition {{ $statusFilter === $tabKey ? 'bg-[#1A362D] text-[#FAF6F0]' : 'text-[#5C6660] hover:bg-[#E6EFE9] hover:text-[#1A362D]' }}"
                >
                    <span>{{ $tabLabel }}</span>
                    @if ($tabUnread > 0)
                        <span
                            class="absolute -top-1.5 -right-1 inline-flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-[#C0451B] px-1 text-[10px] font-bold leading-none text-white ring-2 ring-white tabular-nums"
                            aria-label="{{ $tabUnread }} pembaruan baru"
                        >
                            {{ $tabUnread }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <!-- Orders List -->
        @if ($orders->isEmpty())
            <div class="rounded-xl bg-white border border-[#E6DFD3] px-6 py-16 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#E6EFE9] border border-[#D2DFD6] text-[#1A362D]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                    </svg>
                </div>
                <h2 class="mt-4 font-display text-2xl sm:text-3xl font-normal text-[#1A362D]">Belum ada riwayat pesanan</h2>
                <p class="mt-1.5 text-sm text-[#5C6660] max-w-md mx-auto">
                    @if ($statusFilter !== 'all')
                        Tidak ada pesanan dengan status "{{ \App\Livewire\Storefront\OrderHistory::STATUS_TABS[$statusFilter] ?? $statusFilter }}".
                    @else
                        Anda belum memiliki pesanan. Mulai belanja buah segar dari katalog Fruitopia.
                    @endif
                </p>
                <div class="mt-6">
                    @if ($statusFilter !== 'all')
                        <button
                            type="button"
                            wire:click="$set('statusFilter', 'all')"
                            class="inline-flex items-center gap-2 rounded-full bg-[#1A362D] px-6 py-2.5 text-sm font-medium text-[#FAF6F0] hover:bg-[#132922] transition"
                        >
                            <span>Tampilkan Semua Pesanan</span>
                        </button>
                    @else
                        <a
                            href="{{ route('home') }}"
                            wire:navigate.hover
                            class="inline-flex items-center gap-2 rounded-full bg-[#1A362D] px-6 py-2.5 text-sm font-medium text-[#FAF6F0] hover:bg-[#132922] transition"
                        >
                            <span>Lihat Katalog Buah</span>
                        </a>
                    @endif
                </div>
            </div>
        @else
            <div class="space-y-6">
                @foreach ($orders as $order)
                    @php
                        $reviewsByProduct = $order->reviews->keyBy('product_id');
                        $isCompletedOrder = $order->status === \App\Models\Order::STATUS_SELESAI;
                    @endphp

                    <article
                        wire:key="buyer-order-{{ $order->id }}"
                        class="overflow-hidden rounded-xl bg-white border border-[#E6DFD3]"
                    >
                        <!-- Order Card Header -->
                        <div class="flex flex-wrap items-center justify-between gap-3 sm:gap-4 border-b border-[#D2DFD6] bg-[#E6EFE9] px-5 sm:px-6 py-4">
                            <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                                <div>
                                    <span class="block text-[10px] font-semibold uppercase tracking-[0.14em] text-[#5C6660]">No. Pesanan</span>
                                    <span class="font-mono text-xs sm:text-sm font-semibold text-[#1A362D]">{{ $order->order_number }}</span>
                                </div>

                                <div class="h-7 w-px bg-[#D2DFD6] hidden sm:block"></div>

                                <div>
                                    <span class="block text-[10px] font-semibold uppercase tracking-[0.14em] text-[#5C6660]">Tanggal Transaksi</span>
                                    <time class="text-xs font-medium text-[#1A362D] tabular-nums" datetime="{{ $order->created_at?->toIso8601String() }}">
                                        {{ $order->created_at?->format('d M Y, H:i') }}
                                    </time>
                                </div>

                                <span class="inline-flex items-center rounded-full bg-white border border-[#D2DFD6] px-2.5 py-0.5 text-[11px] font-medium text-[#1A362D]">
                                    {{ $order->payment_method }}
                                </span>
                            </div>

                            <x-order-status-badge :status="$order->status" />
                        </div>

                        <!-- Visual 4-Step Order Progress Tracker -->
                        @php
                            $progressSteps = [
                                \App\Models\Order::STATUS_MENUNGGU => 'Menunggu',
                                \App\Models\Order::STATUS_DIPROSES => 'Diproses',
                                \App\Models\Order::STATUS_DIKIRIM => 'Dikirim',
                                \App\Models\Order::STATUS_SELESAI => 'Selesai',
                            ];
                            $stepKeys = array_keys($progressSteps);
                            $currentStepIndex = array_search($order->status, $stepKeys, true);
                            $isCancelledOrder = $order->status === \App\Models\Order::STATUS_DIBATALKAN;
                        @endphp
                        @if (! $isCancelledOrder && $currentStepIndex !== false)
                            <div class="border-b border-[#E6DFD5] bg-[#FAF7F2]/60 px-5 sm:px-6 py-3.5" aria-label="Progres pesanan">
                                <ol class="grid grid-cols-4 gap-2">
                                    @foreach ($stepKeys as $stepIdx => $stepKey)
                                        @php
                                            $isDone = $stepIdx < $currentStepIndex;
                                            $isCurrent = $stepIdx === $currentStepIndex;
                                        @endphp
                                        <li class="flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-2">
                                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[11px] font-semibold tabular-nums {{ $isDone ? 'bg-[#16382B] text-white' : ($isCurrent ? 'bg-[#C0451B] text-white ring-2 ring-[#C0451B]/25' : 'bg-white border border-[#E6DFD5] text-[#55635C]') }}">
                                                @if ($isDone)
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                    </svg>
                                                @else
                                                    {{ $stepIdx + 1 }}
                                                @endif
                                            </span>
                                            <span class="text-[11px] sm:text-xs font-medium truncate {{ $isCurrent ? 'text-[#C0451B] font-semibold' : ($isDone ? 'text-[#16382B]' : 'text-[#55635C]') }}">
                                                {{ $progressSteps[$stepKey] }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        @endif

                        <!-- Order Items & Shipping Info -->
                        <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <!-- Itemized Fruit List -->
                            <div class="lg:col-span-7 space-y-3">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#5C6660]">
                                    Rincian Buah ({{ $order->orderItems->sum('quantity') }} unit)
                                </p>

                                <div class="divide-y divide-[#E6DFD3] rounded-lg border border-[#E6DFD3] bg-[#FAF6F0] px-4">
                                    @foreach ($order->orderItems as $item)
                                        @php
                                            $existingReview = $reviewsByProduct->get($item->product_id);
                                        @endphp

                                        <div wire:key="order-item-{{ $order->id }}-{{ $item->id }}" class="py-3.5 space-y-2.5">
                                            <div class="flex items-center justify-between gap-3">
                                                <div class="flex items-center gap-3 min-w-0">
                                                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg border border-[#E6DFD3] bg-white flex items-center justify-center">
                                                        @if ($item->product && $item->product->imageUrl)
                                                            <img src="{{ $item->product->imageUrl }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                                        @else
                                                            <x-application-logo class="h-6 w-6 opacity-80" />
                                                        @endif
                                                    </div>
                                                    <div class="min-w-0">
                                                        @if ($item->product && $item->product->is_active)
                                                            <a
                                                                href="{{ route('products.show', $item->product->slug) }}"
                                                                wire:navigate.hover
                                                                class="block truncate text-sm font-semibold text-[#1A362D] hover:text-[#C0451B] transition"
                                                            >
                                                                {{ $item->product->name }}
                                                            </a>
                                                        @else
                                                            <p class="truncate text-sm font-semibold text-[#1A362D]">
                                                                {{ $item->product?->name ?? 'Buah Fruitopia' }}
                                                            </p>
                                                        @endif
                                                        <p class="text-xs text-[#5C6660] tabular-nums">
                                                            {{ $item->quantity }} &times; {{ $item->formattedPrice }}
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="flex flex-col items-end gap-1.5 shrink-0">
                                                    <span class="whitespace-nowrap text-sm font-semibold text-[#1A362D] tabular-nums">
                                                        {{ $item->formattedSubtotal }}
                                                    </span>

                                                    @if ($isCompletedOrder)
                                                        @if ($existingReview)
                                                            <span class="inline-flex items-center gap-1 rounded-full bg-[#E6EFE9] border border-[#D2DFD6] px-2.5 py-0.5 text-[11px] font-medium text-[#1A362D]">
                                                                <svg class="h-3 w-3 text-[#1A362D]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                                </svg>
                                                                <span>Sudah Diulas</span>
                                                            </span>
                                                        @elseif ($item->product)
                                                            <button
                                                                type="button"
                                                                wire:click="openReviewModal({{ $order->id }}, {{ $item->product_id }})"
                                                                class="inline-flex items-center gap-1 rounded-full border border-[#C0451B] bg-white px-3 py-1 text-xs font-medium text-[#C0451B] hover:bg-[#C0451B] hover:text-white transition"
                                                            >
                                                                <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                                                </svg>
                                                                <span>Beri Ulasan</span>
                                                            </button>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Submitted Review Summary Box -->
                                            @if ($isCompletedOrder && $existingReview)
                                                <div class="rounded-lg bg-white border border-[#E6DFD3] px-3.5 py-2.5 space-y-1">
                                                    <div class="flex items-center justify-between gap-2">
                                                        <span class="text-[11px] font-medium text-[#5C6660]">Ulasan Anda:</span>
                                                        <div class="flex items-center gap-0.5" aria-label="Rating {{ $existingReview->rating }} dari 5 bintang">
                                                            @for ($star = 1; $star <= 5; $star++)
                                                                <svg
                                                                    class="h-3.5 w-3.5 {{ $star <= $existingReview->rating ? 'fill-[#C0451B] text-[#C0451B]' : 'fill-[#E6DFD3] text-[#E6DFD3]' }}"
                                                                    viewBox="0 0 20 20"
                                                                    aria-hidden="true"
                                                                >
                                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                                                </svg>
                                                            @endfor
                                                        </div>
                                                    </div>

                                                    @if (filled($existingReview->comment))
                                                        <p class="text-xs text-[#5C6660] leading-relaxed">
                                                            "{{ $existingReview->comment }}"
                                                        </p>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Shipping Details & Total Payment -->
                            <div class="lg:col-span-5 flex flex-col justify-between rounded-lg bg-[#FAF6F0] border border-[#E6DFD3] p-4 sm:p-5 space-y-4">
                                <div class="space-y-3 text-xs">
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#5C6660]">Informasi Pengiriman COD</p>
                                    <div>
                                        <span class="text-[#5C6660]">No. HP Penerima:</span>
                                        <p class="font-medium text-[#1A362D] mt-0.5 tabular-nums">{{ $order->shipping_phone }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[#5C6660]">Alamat Pengiriman:</span>
                                        <p class="font-medium text-[#1A362D] leading-relaxed mt-0.5 whitespace-pre-line">{{ $order->shipping_address }}</p>
                                    </div>
                                    <div class="flex items-center justify-between pt-1 border-t border-[#E6DFD3]">
                                        <span class="text-[#5C6660]">Ongkos Kirim:</span>
                                        <span class="font-semibold text-[#1A362D]">Gratis (Lokal)</span>
                                    </div>
                                </div>

                                <div class="pt-4 border-t border-[#E6DFD3] flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <span class="block text-xs text-[#5C6660]">Total Bayar (COD)</span>
                                        <span class="text-xl font-semibold text-[#1A362D] tabular-nums">{{ $order->formattedTotalPrice }}</span>
                                    </div>

                                    @if ($order->canBeCancelledByBuyer())
                                        <button
                                            type="button"
                                            wire:click="openCancelModal({{ $order->id }})"
                                            class="inline-flex items-center gap-1.5 rounded-full border border-[#C0451B] bg-white px-4 py-2 text-xs font-medium text-[#C0451B] hover:bg-[#C0451B] hover:text-white transition"
                                        >
                                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                            </svg>
                                            <span>Batalkan Pesanan</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach

                @if ($orders->hasPages())
                    <div class="pt-2">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>

    @include('livewire.storefront.partials.order-history-modals')
</div>
