    <!-- Editorial Organic Hero Section (Soft Sage Framed Band) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-10 sm:pt-10 sm:pb-14">
        <div class="rounded-xl bg-[#E4EFE8] border border-[#D0E2D7] p-6 sm:p-8 lg:p-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 lg:gap-12 items-center">
                <!-- Left Editorial Copy -->
                <div class="{{ count($topSlides) > 0 ? 'md:col-span-6' : 'md:col-span-12 max-w-3xl' }} space-y-5 lg:space-y-7">
                    <div class="space-y-3 sm:space-y-4">
                        <h1 class="font-display text-3xl sm:text-4xl md:text-[2.5rem] lg:text-[4.25rem] font-normal tracking-tight leading-[1.22] sm:leading-[1.22] md:leading-[1.2] lg:leading-[1.18] text-[#16382B]">
                            Buah Segar Pilihan, <em class="italic font-normal text-[#C0451B]">Panen Setiap Pagi.</em>
                        </h1>

                        <p class="text-sm sm:text-base text-[#55635C] leading-relaxed max-w-md">
                            Pilihan buah lokal dan impor yang disortir langsung setiap hari. Stok diperbarui secara langsung dengan pembayaran tunai saat pesanan tiba.
                        </p>
                    </div>

                    <!-- Primary (10% Accent) & Secondary Actions -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a
                            href="#etalase-katalog"
                            class="inline-flex whitespace-nowrap items-center justify-center gap-2 rounded-full bg-[#C0451B] hover:bg-[#A63914] px-6 lg:px-7 py-3 text-sm font-semibold text-white transition"
                        >
                            <span>Lihat Katalog</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </a>

                        <button
                            type="button"
                            x-data
                            x-on:click="$dispatch('open-fruit-ai')"
                            class="inline-flex whitespace-nowrap items-center justify-center gap-2 rounded-full bg-white hover:border-[#16382B] border border-[#D0E2D7] px-5 lg:px-6 py-3 text-sm font-medium text-[#16382B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16382B] transition"
                        >
                            <svg class="h-4 w-4 text-[#C0451B]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                            </svg>
                            <span>Tanya Buah</span>
                        </button>
                    </div>

                    <!-- Quiet Hairline Facts -->
                    <div class="pt-4 lg:pt-5 border-t border-[#D2DFD6] grid grid-cols-3 gap-3 lg:gap-4 max-w-lg">
                        <div>
                            <p class="text-xs sm:text-sm font-semibold text-[#1A362D]">Sortir Harian</p>
                            <p class="mt-0.5 text-[11px] sm:text-xs text-[#5C6660]">Dipilih setiap pagi</p>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-semibold text-[#1A362D]">Bayar COD</p>
                            <p class="mt-0.5 text-[11px] sm:text-xs text-[#5C6660]">Tunai saat tiba</p>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-semibold text-[#1A362D]">Kirim Hari Sama</p>
                            <p class="mt-0.5 text-[11px] sm:text-xs text-[#5C6660]">Stok langsung</p>
                        </div>
                    </div>
                </div>

                <!-- Right Editorial Showcase: Top 3 Monthly Best-Sellers Auto-Slide Right -->
                @if (count($topSlides) > 0)
                    <div class="md:col-span-6">
                        <div
                            wire:key="monthly-top-slider"
                            x-data="{
                                active: 0,
                            leaving: null,
                            direction: 'right',
                            total: {{ count($topSlides) }},
                            paused: false,
                            timer: null,
                            leaveTimer: null,
                            controlsVisible: false,
                            controlsTimer: null,
                            dragging: false,
                            dragStartX: null,
                            dragOffset: 0,
                            releaseOffset: 0,
                            wasDragged: false,
                            revealControls() {
                                this.controlsVisible = true;
                                if (this.controlsTimer) {
                                    clearTimeout(this.controlsTimer);
                                }
                                this.controlsTimer = setTimeout(() => {
                                    this.controlsVisible = false;
                                }, 3000);
                            },
                            hideControls() {
                                if (this.controlsTimer) {
                                    clearTimeout(this.controlsTimer);
                                    this.controlsTimer = null;
                                }
                                this.controlsVisible = false;
                            },
                            switchTo(index, dir = 'right', fromOffset = 0) {
                                if (this.total <= 1 || index === this.active) return;
                                this.releaseOffset = fromOffset;
                                this.leaving = this.active;
                                this.active = index;
                                this.direction = dir;
                                if (this.leaveTimer) {
                                    clearTimeout(this.leaveTimer);
                                }
                                this.leaveTimer = setTimeout(() => {
                                    this.leaving = null;
                                    this.releaseOffset = 0;
                                }, 530);
                            },
                            start() {
                                if (this.total <= 1) return;
                                this.stop();
                                this.timer = setInterval(() => {
                                    if (! this.paused && ! this.dragging) {
                                        const nextIndex = (this.active + 1) % this.total;
                                        this.switchTo(nextIndex, 'right');
                                    }
                                }, 4000);
                            },
                            destroy() {
                                this.stop();
                                if (this.leaveTimer) {
                                    clearTimeout(this.leaveTimer);
                                    this.leaveTimer = null;
                                }
                                if (this.controlsTimer) {
                                    clearTimeout(this.controlsTimer);
                                    this.controlsTimer = null;
                                }
                            },
                            stop() {
                                if (this.timer) {
                                    clearInterval(this.timer);
                                    this.timer = null;
                                }
                            },
                            prev(dir = 'left', fromOffset = 0) {
                                if (this.total <= 1) return;
                                const prevIndex = (this.active - 1 + this.total) % this.total;
                                this.switchTo(prevIndex, dir, fromOffset);
                                this.start();
                                this.revealControls();
                            },
                            next(dir = 'right', fromOffset = 0) {
                                if (this.total <= 1) return;
                                const nextIndex = (this.active + 1) % this.total;
                                this.switchTo(nextIndex, dir, fromOffset);
                                this.start();
                                this.revealControls();
                            },
                            goTo(index) {
                                const dir = index >= this.active ? 'right' : 'left';
                                this.switchTo(index, dir, 0);
                                this.start();
                                this.revealControls();
                            },
                            startDrag(e) {
                                this.revealControls();
                                if (this.total <= 1 || (e.pointerType === 'mouse' && e.button !== 0)) return;
                                this.leaving = null;
                                this.releaseOffset = 0;
                                this.dragging = true;
                                this.paused = true;
                                this.dragStartX = e.clientX;
                                this.dragOffset = 0;
                                this.wasDragged = false;
                            },
                            moveDrag(e) {
                                if (! this.dragging || this.dragStartX === null) return;
                                const diff = e.clientX - this.dragStartX;
                                this.dragOffset = diff;
                                if (Math.abs(diff) > 8) {
                                    this.wasDragged = true;
                                }
                            },
                            endDrag(e) {
                                if (! this.dragging || this.dragStartX === null) return;
                                const currentOffset = this.dragOffset;
                                const diff = (e.clientX ?? this.dragStartX) - this.dragStartX;
                                const usedOffset = Math.abs(currentOffset) > Math.abs(diff) ? currentOffset : diff;
                                this.dragging = false;
                                this.dragStartX = null;
                                this.dragOffset = 0;
                                this.paused = false;

                                if (Math.abs(usedOffset) >= 35) {
                                    this.wasDragged = true;
                                    if (usedOffset > 0) {
                                        this.prev('right', usedOffset);
                                    } else {
                                        this.next('left', usedOffset);
                                    }
                                    setTimeout(() => { this.wasDragged = false; }, 120);
                                } else {
                                    this.wasDragged = false;
                                }
                            }
                        }"
                        x-init="start()"
                        x-on:livewire:navigating.window="destroy()"
                        x-on:mouseenter="paused = true"
                        x-on:mouseleave="paused = false; if (dragging) endDrag($event); hideControls()"
                        x-on:focusin="paused = true; revealControls()"
                        x-on:focusout="paused = false; hideControls()"
                        x-on:keydown.left.prevent="prev('left')"
                        x-on:keydown.right.prevent="next('right')"
                        tabindex="0"
                        class="overflow-hidden rounded-xl bg-white border border-[#E6DFD5] max-w-lg lg:ml-auto focus:outline-none focus:ring-2 focus:ring-[#16382B]"
                        role="region"
                        aria-roledescription="carousel"
                        aria-label="3 Buah Paling Laris Bulan Ini"
                    >
                        <!-- Interactive Swipe & Arrow Image Stage -->
                        <div
                            x-on:mouseenter="revealControls()"
                            x-on:mousemove="revealControls()"
                            x-on:mouseleave="hideControls()"
                            x-on:touchstart.passive="revealControls()"
                            x-on:pointerdown="startDrag($event)"
                            x-on:pointermove="moveDrag($event)"
                            x-on:pointerup="endDrag($event)"
                            x-on:pointercancel="endDrag($event)"
                            class="relative aspect-[16/10] w-full overflow-hidden bg-[#FAF7F2] select-none touch-pan-y cursor-grab active:cursor-grabbing"
                        >
                            <div class="relative h-full w-full overflow-hidden">
                                @foreach ($topSlides as $index => $slide)
                                    @php
                                        $slideIdx = (int) $index;
                                    @endphp
                                    <div
                                        :class="{
                                            'z-20 opacity-100 pointer-events-auto': active === {{ $slideIdx }},
                                            'z-20 opacity-100 pointer-events-none': (dragging && ((dragOffset > 0 && ((active - 1 + total) % total) === {{ $slideIdx }}) || (dragOffset < 0 && ((active + 1) % total) === {{ $slideIdx }}))),
                                            'z-10 opacity-100 pointer-events-none': leaving === {{ $slideIdx }},
                                            'z-0 opacity-0 pointer-events-none': active !== {{ $slideIdx }} && leaving !== {{ $slideIdx }} && !(dragging && ((dragOffset > 0 && ((active - 1 + total) % total) === {{ $slideIdx }}) || (dragOffset < 0 && ((active + 1) % total) === {{ $slideIdx }}))),
                                            'transition-transform duration-300 ease-out': !dragging && leaving === null && active === {{ $slideIdx }},
                                            'animate-slide-in-right': active === {{ $slideIdx }} && leaving !== null && direction === 'right',
                                            'animate-slide-in-left': active === {{ $slideIdx }} && leaving !== null && direction === 'left',
                                            'animate-slide-out-right': leaving === {{ $slideIdx }} && direction === 'right',
                                            'animate-slide-out-left': leaving === {{ $slideIdx }} && direction === 'left'
                                        }"
                                        :style="dragging
                                            ? (active === {{ $slideIdx }}
                                                ? `transform: translate3d(${dragOffset}px, 0, 0)`
                                                : (dragOffset > 0 && ((active - 1 + total) % total) === {{ $slideIdx }}
                                                    ? `transform: translate3d(calc(-100% + ${dragOffset}px), 0, 0)`
                                                    : (dragOffset < 0 && ((active + 1) % total) === {{ $slideIdx }}
                                                        ? `transform: translate3d(calc(100% + ${dragOffset}px), 0, 0)`
                                                        : '')))
                                            : (leaving !== null
                                                ? (active === {{ $slideIdx }}
                                                    ? `--slide-from: calc(${direction === 'right' ? '-100%' : '100%'} + ${releaseOffset}px)`
                                                    : (leaving === {{ $slideIdx }}
                                                        ? `--slide-drag: ${releaseOffset}px`
                                                        : ''))
                                                : '')"
                                        class="absolute inset-0 h-full w-full {{ $slideIdx === 0 ? 'z-20 opacity-100' : 'z-0 opacity-0 pointer-events-none' }}"
                                    >
                                        <a
                                            href="{{ route('products.show', $slide['slug']) }}"
                                            wire:navigate.hover
                                            draggable="false"
                                            x-on:dragstart.prevent
                                            x-on:click="if (wasDragged) { $event.preventDefault(); wasDragged = false; }"
                                            class="group block h-full w-full"
                                        >
                                            <picture class="block h-full w-full pointer-events-none">
                                                @if ($slide['webp_url'])
                                                    <source srcset="{{ $slide['webp_url'] }}" type="image/webp">
                                                @endif
                                                <img
                                                    src="{{ $slide['image_url'] }}"
                                                    alt="{{ $slide['name'] }}"
                                                    width="640"
                                                    height="400"
                                                    draggable="false"
                                                    @if ($index === 0) fetchpriority="high" loading="eager" @else loading="lazy" @endif
                                                    class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                                >
                                            </picture>
                                        </a>
                                    </div>
                                @endforeach
                            </div>

                            @if (count($topSlides) > 1)
                                <!-- Center-Left Prev Button (Immediately transparent when cursor leaves or idle 3s) -->
                                <button
                                    type="button"
                                    x-on:pointerdown.stop="revealControls()"
                                    x-on:pointerenter="revealControls()"
                                    x-on:touchstart.stop.passive="revealControls()"
                                    x-on:click.stop.prevent="prev('left')"
                                    :class="controlsVisible ? 'opacity-100 bg-white border-[#16382B] text-[#16382B] shadow-sm' : 'opacity-15 bg-transparent border-transparent text-[#16382B]'"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 z-30 inline-flex h-10 w-10 items-center justify-center rounded-full border focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16382B] transition-all duration-200"
                                    aria-label="Buah terlaris sebelumnya"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                    </svg>
                                </button>

                                <!-- Center-Right Next Button (Immediately transparent when cursor leaves or idle 3s) -->
                                <button
                                    type="button"
                                    x-on:pointerdown.stop="revealControls()"
                                    x-on:pointerenter="revealControls()"
                                    x-on:touchstart.stop.passive="revealControls()"
                                    x-on:click.stop.prevent="next('right')"
                                    :class="controlsVisible ? 'opacity-100 bg-white border-[#16382B] text-[#16382B] shadow-sm' : 'opacity-15 bg-transparent border-transparent text-[#16382B]'"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 z-30 inline-flex h-10 w-10 items-center justify-center rounded-full border focus:outline-none focus-visible:ring-2 focus-visible:ring-[#16382B] transition-all duration-200"
                                    aria-label="Buah terlaris berikutnya"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                </button>
                            @endif
                        </div>

                        <!-- Structured Editorial Caption Bar Below Image -->
                        <div class="border-t border-[#E6DFD5] bg-white px-5 py-4">
                            <div class="flex items-center justify-between gap-4 mb-3">
                                <span class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#C0451B]">
                                    Buah Terlaris
                                </span>

                                @if (count($topSlides) > 1)
                                    <div class="flex items-center">
                                        @foreach ($topSlides as $index => $slide)
                                            <button
                                                type="button"
                                                x-on:click="goTo({{ $index }})"
                                                class="inline-flex min-h-[36px] min-w-[32px] items-center justify-center"
                                                aria-label="Tampilkan buah terlaris nomor {{ $index + 1 }}"
                                            >
                                                <span
                                                    :class="active === {{ $index }} ? 'w-5 bg-[#16382B]' : 'w-1.5 bg-[#E6DFD5] hover:bg-[#55635C]'"
                                                    class="h-1.5 rounded-full transition-all duration-300"
                                                ></span>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="relative min-h-[3.25rem]">
                                @foreach ($topSlides as $index => $slide)
                                    <div
                                        x-show="active === {{ $index }}"
                                        @if ($index > 0) x-cloak @endif
                                        class="flex items-end justify-between gap-4"
                                    >
                                        <div class="min-w-0">
                                            <a
                                                href="{{ route('products.show', $slide['slug']) }}"
                                                wire:navigate.hover
                                                class="font-display block truncate text-2xl font-normal tracking-tight text-[#1A362D] hover:text-[#C0451B] transition-colors"
                                            >
                                                #{{ $slide['rank'] }} {{ $slide['name'] }}
                                            </a>
                                            <p class="mt-0.5 text-xs text-[#5C6660] tabular-nums">
                                                @if ($slide['is_monthly'])
                                                    Terjual {{ $slide['total_sold'] }} {{ $slide['unit'] ?? 'unit' }} bulan ini
                                                @else
                                                    Terjual {{ $slide['total_sold'] }} {{ $slide['unit'] ?? 'unit' }}
                                                @endif
                                            </p>
                                        </div>

                                        <div class="text-right shrink-0">
                                            <p class="text-base font-semibold text-[#1A362D] tabular-nums">
                                                {{ $slide['formatted_price'] }}
                                                <span class="text-xs font-normal text-[#5C6660]">/ {{ $slide['unit'] ?? 'unit' }}</span>
                                            </p>
                                            <a
                                                href="{{ route('products.show', $slide['slug']) }}"
                                                wire:navigate.hover
                                                class="inline-flex min-h-[36px] items-center gap-1 text-xs font-medium text-[#5C6660] hover:text-[#1A362D] transition-colors"
                                            >
                                                <span>Detail</span>
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
