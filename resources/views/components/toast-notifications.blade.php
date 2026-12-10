<div
    x-data="{
        toasts: [],
        recentKeys: {},
        add(detail) {
            if (! detail || ! detail.message) {
                return;
            }

            const isPersistent = Boolean(detail.persistent);
            const message = String(detail.message);
            const type = detail.type ?? 'success';

            if (! isPersistent) {
                const dedupeKey = message;
                const now = Date.now();
                if (this.recentKeys[dedupeKey] && (now - this.recentKeys[dedupeKey]) < 700) {
                    return;
                }
                this.recentKeys[dedupeKey] = now;
            }

            const id = detail.id ?? (Date.now() + Math.random());
            const existingIndex = this.toasts.findIndex((t) => t.id === id);

            const toastPayload = {
                id,
                title: detail.title ?? null,
                message,
                type,
                persistent: isPersistent,
                actionUrl: detail.actionUrl ?? null,
                actionLabel: detail.actionLabel ?? null,
                pendingCount: detail.pendingCount ?? null,
            };

            if (existingIndex !== -1) {
                this.toasts.splice(existingIndex, 1, toastPayload);
            } else {
                this.toasts.push(toastPayload);
            }

            if (! isPersistent) {
                setTimeout(() => this.remove(id), 5000);
            }
        },
        remove(id, acknowledgePending = false) {
            const target = this.toasts.find((t) => t.id === id);
            if (acknowledgePending && target && target.pendingCount !== null) {
                try {
                    sessionStorage.setItem('fruitopia:admin-ack-pending', String(target.pendingCount));
                } catch (e) {}
            }
            this.toasts = this.toasts.filter((toast) => toast.id !== id);
        },
        syncPendingOrders(detail) {
            const count = Number(detail?.count ?? 0);
            const actionUrl = detail?.actionUrl ?? '/admin/orders?status=menunggu';

            let ack = 0;
            try {
                ack = Number(sessionStorage.getItem('fruitopia:admin-ack-pending') ?? 0);
            } catch (e) {}

            if (count <= 0) {
                try {
                    sessionStorage.setItem('fruitopia:admin-ack-pending', '0');
                } catch (e) {}
                this.remove('admin-new-order-alert');
                return;
            }

            if (count < ack) {
                try {
                    sessionStorage.setItem('fruitopia:admin-ack-pending', String(count));
                } catch (e) {}
                const openAlert = this.toasts.find((t) => t.id === 'admin-new-order-alert');
                if (openAlert) {
                    this.add({
                        id: 'admin-new-order-alert',
                        title: 'Pesanan Baru Masuk',
                        message: 'Ada ' + count + ' pesanan menunggu konfirmasi pengiriman COD.',
                        type: 'order',
                        persistent: true,
                        actionUrl,
                        actionLabel: 'Proses Pesanan',
                        pendingCount: count,
                    });
                }
                return;
            }

            if (count > ack) {
                this.add({
                    id: 'admin-new-order-alert',
                    title: 'Pesanan Baru Masuk',
                    message: 'Ada ' + count + ' pesanan baru menunggu konfirmasi pengiriman COD.',
                    type: 'order',
                    persistent: true,
                    actionUrl,
                    actionLabel: 'Proses Pesanan',
                    pendingCount: count,
                });
            }
        }
    }"
    x-on:notify.window="add($event.detail)"
    x-on:admin-pending-orders-sync.window="syncPendingOrders($event.detail)"
    class="fixed top-4 right-4 z-[80] flex flex-col gap-2.5 w-[calc(100vw-2rem)] max-w-sm pointer-events-none"
    aria-live="polite"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            :class="toast.persistent
                ? 'bg-[#FFFBEB] border-amber-400 ring-1 ring-amber-300/70 shadow-xl shadow-amber-950/10'
                : 'bg-white border-slate-200/90 shadow-xl shadow-slate-900/10'"
            class="pointer-events-auto relative overflow-hidden rounded-2xl border p-4"
        >
            <div class="flex items-start gap-3">
                <div
                    class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-xl"
                    :class="{
                        'bg-emerald-100 text-emerald-700': toast.type === 'success',
                        'bg-amber-100 text-amber-800': toast.type === 'warning',
                        'bg-amber-400 text-slate-950': toast.type === 'order',
                        'bg-rose-100 text-rose-700': toast.type === 'error',
                        'bg-sky-100 text-sky-700': toast.type === 'info'
                    }"
                >
                    <template x-if="toast.type === 'success'">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </template>
                    <template x-if="toast.type === 'warning'">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                    </template>
                    <template x-if="toast.type === 'order'">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                    </template>
                    <template x-if="toast.type === 'error'">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </template>
                    <template x-if="toast.type === 'info'">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                    </template>
                </div>

                <div class="min-w-0 flex-1">
                    <template x-if="toast.title">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-amber-900 mb-0.5" x-text="toast.title"></p>
                    </template>
                    <p class="text-xs sm:text-sm font-semibold text-slate-800 leading-snug" x-text="toast.message"></p>

                    <template x-if="toast.actionUrl && toast.actionLabel">
                        <div class="mt-2.5 flex items-center gap-2">
                            <a
                                :href="toast.actionUrl"
                                wire:navigate
                                x-on:click="remove(toast.id, true)"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 px-3 py-1.5 text-xs font-bold text-white transition-colors"
                            >
                                <span x-text="toast.actionLabel"></span>
                            </a>
                            <span class="text-[11px] font-medium text-amber-800">Tetap tampil hingga diproses</span>
                        </div>
                    </template>
                </div>

                <button
                    type="button"
                    x-on:click="remove(toast.id, toast.persistent)"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 transition"
                    aria-label="Tutup notifikasi"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- 5-Second Auto-Dismiss Progress Indicator for Non-Persistent Toasts -->
            <template x-if="! toast.persistent">
                <div
                    x-data="{ shrink: false }"
                    x-init="requestAnimationFrame(() => { shrink = true; })"
                    class="absolute inset-x-0 bottom-0 h-1 bg-slate-100"
                >
                    <div
                        :class="{
                            'bg-emerald-600': toast.type === 'success',
                            'bg-amber-500': toast.type === 'warning',
                            'bg-rose-600': toast.type === 'error',
                            'bg-sky-600': toast.type === 'info',
                            'scale-x-0': shrink,
                            'scale-x-100': ! shrink
                        }"
                        class="h-full w-full origin-left transition-transform ease-linear"
                        style="transition-duration: 5000ms;"
                    ></div>
                </div>
            </template>
        </div>
    </template>
</div>
