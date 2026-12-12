<div class="space-y-6">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h2 class="font-display text-3xl font-normal text-[#16382B] tracking-tight">
                Kelola Pengguna &amp; Status Akun Pembeli
            </h2>
            <p class="mt-0.5 text-xs sm:text-sm text-[#55635C]">
                Pantau aktivitas transaksi pelanggan dan kelola hak akses akun pembeli secara langsung.
            </p>
        </div>
    </div>

    <!-- Floating 5s Feedback / Error Alert -->
    <x-floating-notice
        :message="$feedbackMessage ?? $errors->first('user')"
        :type="$feedbackType === 'success' && ! $errors->has('user') ? 'success' : 'warning'"
        :dismiss="$feedbackMessage ? 'dismissFeedback' : null"
    />

    <!-- Status Filter Tabs -->
    <div class="grid grid-cols-3 xl:flex xl:flex-wrap xl:items-center gap-1.5 rounded-xl bg-white border border-[#E6DFD5] p-2">
        @foreach (\App\Livewire\Admin\UserManagement::STATUS_TABS as $tabKey => $tabLabel)
            @php
                $isActiveTab = $statusFilter === $tabKey;
                $tabCount = $statusCounts[$tabKey] ?? 0;
            @endphp

            <button
                type="button"
                wire:click="$set('statusFilter', '{{ $tabKey }}')"
                class="inline-flex items-center justify-between xl:justify-center gap-1.5 sm:gap-2 rounded-full px-3 sm:px-3.5 py-2 xl:py-1.5 text-xs sm:text-sm font-medium transition-colors {{ $isActiveTab ? 'bg-[#16382B] text-[#FAF7F2]' : 'text-[#55635C] hover:bg-[#E4EFE8] hover:text-[#16382B]' }}"
            >
                <span>{{ $tabLabel }}</span>
                <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold tabular-nums {{ $isActiveTab ? 'bg-white/20 text-white' : 'bg-[#FAF7F2] text-[#16382B]' }}">
                    {{ $tabCount }}
                </span>
            </button>
        @endforeach
    </div>

    <!-- Search Bar -->
    <div class="rounded-xl bg-white border border-[#E6DFD5] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="relative flex-1 max-w-md">
            <label for="user-search" class="sr-only">Cari nama atau email pembeli</label>
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#55635C]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>
            <input
                id="user-search"
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari nama atau alamat email pembeli..."
                class="block w-full rounded-md border-[#E6DFD5] bg-[#FAF7F2] pl-10 pr-10 py-2 text-xs sm:text-sm text-[#16382B] placeholder-[#55635C] focus:border-[#16382B] focus:ring-[#16382B]"
            >
            @if ($search !== '')
                <button
                    type="button"
                    wire:click="$set('search', '')"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#55635C] hover:text-[#16382B] transition"
                    title="Hapus pencarian"
                    aria-label="Hapus pencarian"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            @endif
        </div>

        @if ($search !== '' || $statusFilter !== 'all')
            <button
                type="button"
                wire:click="resetFilters"
                class="inline-flex items-center justify-center gap-1.5 rounded-full border border-[#E6DFD5] bg-white px-4 py-2 text-xs font-medium text-[#C0451B] hover:border-[#C0451B] transition"
            >
                <span>Reset Filter</span>
            </button>
        @endif
    </div>

    <!-- Buyers List (Mobile/Tablet Cards + Desktop Table) -->
    <div wire:poll.30s.visible class="space-y-4">
        @if ($buyers->isEmpty())
            <div class="rounded-xl bg-white border border-[#E6DFD5] px-6 py-16 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#E4EFE8] border border-[#D0E2D7] text-[#16382B]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
                <h3 class="mt-4 font-display text-2xl font-normal text-[#16382B]">Tidak ada pembeli ditemukan</h3>
                <p class="mt-1 text-xs sm:text-sm text-[#55635C] max-w-sm mx-auto">
                    Belum ada akun pembeli yang sesuai dengan pencarian atau filter status saat ini.
                </p>
            </div>
        @else
            <!-- Mobile & Tablet Buyer Cards (< 1280px, 2 columns on tablet) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 xl:hidden">
                @foreach ($buyers as $buyer)
                    @php
                        $totalSpent = (int) ($buyer->total_spent ?? 0);
                        $formattedTotalSpent = 'Rp '.number_format($totalSpent, 0, ',', '.');
                        $cleanPhone = preg_replace('/[^0-9+]/', '', (string) ($buyer->phone ?? ''));
                    @endphp

                    <article
                        wire:key="admin-buyer-card-{{ $buyer->id }}"
                        class="flex flex-col justify-between overflow-hidden rounded-xl bg-white border border-[#E6DFD5]"
                    >
                        <!-- Card Header: Avatar, Name, Email & Account Status -->
                        <div class="flex items-start justify-between gap-3 border-b border-[#E6DFD5] bg-[#FAF7F2]/80 px-4 py-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-xs font-bold uppercase {{ $buyer->is_active ? 'bg-[#16382B] text-[#FAF7F2]' : 'bg-[#E6DFD5] text-[#55635C]' }}">
                                    {{ mb_substr($buyer->name, 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[#16382B]">
                                        {{ $buyer->name }}
                                    </p>
                                    <p class="truncate text-xs text-[#55635C]">
                                        {{ $buyer->email }}
                                    </p>
                                </div>
                            </div>

                            @if ($buyer->is_active)
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#E4EFE8] border border-[#D0E2D7] px-2.5 py-0.5 text-[11px] font-semibold text-[#16382B]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#16382B]"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-[#C0451B]/10 border border-[#C0451B]/25 px-2.5 py-0.5 text-[11px] font-semibold text-[#C0451B]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#C0451B]"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </div>

                        <!-- Card Body: Contact, Address & Order Stats -->
                        <div class="flex flex-1 flex-col justify-between p-4 gap-3">
                            <div class="space-y-2 text-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    @if ($cleanPhone !== '')
                                        <a
                                            href="tel:{{ $cleanPhone }}"
                                            class="font-semibold text-[#16382B] underline decoration-[#D0E2D7] underline-offset-2 hover:text-[#C0451B] tabular-nums"
                                        >
                                            {{ $buyer->phone }}
                                        </a>
                                    @else
                                        <span class="font-medium text-[#55635C]/75">No. HP belum diisi</span>
                                    @endif
                                    <span class="text-[11px] text-[#55635C] tabular-nums">
                                        Terdaftar {{ $buyer->created_at?->format('d M Y') }}
                                    </span>
                                </div>

                                <p class="text-xs text-[#55635C] leading-relaxed line-clamp-2" title="{{ $buyer->address }}">
                                    {{ filled($buyer->address) ? $buyer->address : 'Alamat belum dilengkapi' }}
                                </p>
                            </div>

                            <div class="space-y-3">
                                <!-- Order Count & Completed Spend Box -->
                                <div class="rounded-lg border border-[#E6DFD5] bg-[#FAF7F2] px-3 py-2.5 flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center rounded-full bg-white border border-[#E6DFD5] px-2.5 py-0.5 text-xs font-semibold text-[#16382B] tabular-nums">
                                        {{ $buyer->orders_count }} Pesanan
                                    </span>
                                    <div class="text-right">
                                        <span class="block text-[10px] font-semibold uppercase tracking-[0.12em] text-[#55635C]">Belanja Selesai</span>
                                        <span class="text-sm font-bold text-[#16382B] tabular-nums">{{ $formattedTotalSpent }}</span>
                                    </div>
                                </div>

                                <!-- Toggle Status Action -->
                                @if ($buyer->is_active)
                                    <button
                                        type="button"
                                        wire:click="toggleUserStatus({{ $buyer->id }})"
                                        wire:confirm="Nonaktifkan akun {{ $buyer->name }}? Pembeli ini tidak akan bisa login atau bertransaksi hingga diaktifkan kembali."
                                        wire:loading.attr="disabled"
                                        wire:target="toggleUserStatus({{ $buyer->id }})"
                                        class="w-full inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-full border border-[#C0451B]/30 bg-[#C0451B]/10 px-4 py-1.5 text-xs font-semibold text-[#C0451B] hover:bg-[#C0451B] hover:text-white disabled:opacity-50 transition"
                                    >
                                        <span wire:loading.remove wire:target="toggleUserStatus({{ $buyer->id }})">Nonaktifkan</span>
                                        <span wire:loading.inline-flex wire:target="toggleUserStatus({{ $buyer->id }})" class="items-center gap-1">
                                            <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                                            <span>Memproses...</span>
                                        </span>
                                    </button>
                                @else
                                    <div class="grid grid-cols-2 gap-2">
                                        <button
                                            type="button"
                                            wire:click="toggleUserStatus({{ $buyer->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="toggleUserStatus({{ $buyer->id }}), deleteUser({{ $buyer->id }})"
                                            class="inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-full bg-[#16382B] px-3 py-1.5 text-xs font-semibold text-[#FAF7F2] hover:bg-[#10291F] disabled:opacity-50 transition"
                                        >
                                            <span wire:loading.remove wire:target="toggleUserStatus({{ $buyer->id }})">Aktifkan Akun</span>
                                            <span wire:loading.inline-flex wire:target="toggleUserStatus({{ $buyer->id }})" class="items-center gap-1">
                                                <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                                                <span>Memproses...</span>
                                            </span>
                                        </button>

                                        <button
                                            type="button"
                                            wire:click="deleteUser({{ $buyer->id }})"
                                            wire:confirm="Hapus permanen akun {{ $buyer->name }} beserta seluruh riwayat pesanan, keranjang, ulasan, dan wishlist-nya? Stok dari pesanan yang belum selesai akan otomatis dikembalikan. Tindakan ini tidak dapat dibatalkan."
                                            wire:loading.attr="disabled"
                                            wire:target="deleteUser({{ $buyer->id }}), toggleUserStatus({{ $buyer->id }})"
                                            class="inline-flex min-h-[38px] items-center justify-center gap-1.5 rounded-full border border-[#C0451B]/40 bg-white px-3 py-1.5 text-xs font-semibold text-[#C0451B] hover:bg-[#C0451B] hover:text-white disabled:opacity-50 transition"
                                        >
                                            <span wire:loading.remove wire:target="deleteUser({{ $buyer->id }})">Hapus Permanen</span>
                                            <span wire:loading.inline-flex wire:target="deleteUser({{ $buyer->id }})" class="items-center gap-1">
                                                <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                                                <span>Menghapus...</span>
                                            </span>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Desktop Buyers Table (>= 1280px) -->
            <div class="hidden xl:block overflow-hidden rounded-xl bg-white border border-[#E6DFD5]">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E6DFD5] text-left text-sm">
                        <thead class="bg-[#FAF7F2] text-[11px] font-semibold uppercase tracking-[0.12em] text-[#55635C]">
                            <tr>
                                <th scope="col" class="px-6 py-4">Pembeli</th>
                                <th scope="col" class="px-5 py-4">Kontak &amp; Alamat</th>
                                <th scope="col" class="px-5 py-4">Jumlah Pesanan</th>
                                <th scope="col" class="px-5 py-4">Total Belanja (Selesai)</th>
                                <th scope="col" class="px-5 py-4">Status Akun</th>
                                <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E6DFD5] bg-white">
                            @foreach ($buyers as $buyer)
                                @php
                                    $totalSpent = (int) ($buyer->total_spent ?? 0);
                                    $formattedTotalSpent = 'Rp '.number_format($totalSpent, 0, ',', '.');
                                @endphp

                                <tr wire:key="admin-buyer-{{ $buyer->id }}" class="hover:bg-[#FAF7F2]/70 transition-colors group">
                                    <!-- Buyer Name, Email & Join Date -->
                                    <td class="px-6 py-4 align-top">
                                        <div class="flex items-center gap-3.5">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-xs font-bold uppercase {{ $buyer->is_active ? 'bg-[#16382B] text-[#FAF7F2]' : 'bg-[#E6DFD5] text-[#55635C]' }}">
                                                {{ mb_substr($buyer->name, 0, 1) }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-semibold text-sm text-[#16382B] group-hover:text-[#C0451B] transition-colors">
                                                    {{ $buyer->name }}
                                                </div>
                                                <div class="text-xs text-[#55635C] font-medium">
                                                    {{ $buyer->email }}
                                                </div>
                                                <div class="mt-0.5 text-[11px] text-[#55635C]/75 tabular-nums">
                                                    Terdaftar {{ $buyer->created_at?->format('d M Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Phone & Address -->
                                    <td class="px-5 py-4 align-top">
                                        <div class="text-xs font-semibold text-[#16382B] tabular-nums">
                                            {{ filled($buyer->phone) ? $buyer->phone : 'Belum diisi' }}
                                        </div>
                                        <div class="mt-1 max-w-xs truncate text-xs text-[#55635C] leading-relaxed" title="{{ $buyer->address }}">
                                            {{ filled($buyer->address) ? $buyer->address : 'Alamat belum dilengkapi' }}
                                        </div>
                                    </td>

                                    <!-- Orders Count -->
                                    <td class="px-5 py-4 align-top whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FAF7F2] px-3 py-1 text-xs font-semibold text-[#16382B] border border-[#E6DFD5] tabular-nums">
                                            {{ $buyer->orders_count }} Pesanan
                                        </span>
                                    </td>

                                    <!-- Completed Total Spent -->
                                    <td class="px-5 py-4 align-top whitespace-nowrap">
                                        <span class="text-base font-bold text-[#16382B] tabular-nums">
                                            {{ $formattedTotalSpent }}
                                        </span>
                                    </td>

                                    <!-- Account Status Badge -->
                                    <td class="px-5 py-4 align-top whitespace-nowrap">
                                        @if ($buyer->is_active)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E4EFE8] px-3 py-1 text-xs font-semibold text-[#16382B] border border-[#D0E2D7]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#16382B]"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#C0451B]/10 px-3 py-1 text-xs font-semibold text-[#C0451B] border border-[#C0451B]/25">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#C0451B]"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Toggle Active / Deactivate Button -->
                                    <td class="px-6 py-4 align-top text-right whitespace-nowrap">
                                        @if ($buyer->is_active)
                                            <button
                                                type="button"
                                                wire:click="toggleUserStatus({{ $buyer->id }})"
                                                wire:confirm="Nonaktifkan akun {{ $buyer->name }}? Pembeli ini tidak akan bisa login atau bertransaksi hingga diaktifkan kembali."
                                                wire:loading.attr="disabled"
                                                wire:target="toggleUserStatus({{ $buyer->id }})"
                                                class="inline-flex items-center gap-1.5 rounded-full border border-[#C0451B]/30 bg-[#C0451B]/10 px-3.5 py-2 text-xs font-semibold text-[#C0451B] hover:bg-[#C0451B] hover:text-white disabled:opacity-50 transition"
                                            >
                                                <span wire:loading.remove wire:target="toggleUserStatus({{ $buyer->id }})">Nonaktifkan</span>
                                                <span wire:loading.inline-flex wire:target="toggleUserStatus({{ $buyer->id }})" class="items-center gap-1">
                                                    <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                                                    <span>Memproses...</span>
                                                </span>
                                            </button>
                                        @else
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <button
                                                    type="button"
                                                    wire:click="toggleUserStatus({{ $buyer->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="toggleUserStatus({{ $buyer->id }}), deleteUser({{ $buyer->id }})"
                                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#16382B] px-3.5 py-2 text-xs font-semibold text-[#FAF7F2] hover:bg-[#10291F] disabled:opacity-50 transition"
                                                >
                                                    <span wire:loading.remove wire:target="toggleUserStatus({{ $buyer->id }})">Aktifkan Akun</span>
                                                    <span wire:loading.inline-flex wire:target="toggleUserStatus({{ $buyer->id }})" class="items-center gap-1">
                                                        <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                                                        <span>Memproses...</span>
                                                    </span>
                                                </button>

                                                <button
                                                    type="button"
                                                    wire:click="deleteUser({{ $buyer->id }})"
                                                    wire:confirm="Hapus permanen akun {{ $buyer->name }} beserta seluruh riwayat pesanan, keranjang, ulasan, dan wishlist-nya? Stok dari pesanan yang belum selesai akan otomatis dikembalikan. Tindakan ini tidak dapat dibatalkan."
                                                    wire:loading.attr="disabled"
                                                    wire:target="deleteUser({{ $buyer->id }}), toggleUserStatus({{ $buyer->id }})"
                                                    class="inline-flex items-center gap-1.5 rounded-full border border-[#C0451B]/40 bg-white px-3.5 py-2 text-xs font-semibold text-[#C0451B] hover:bg-[#C0451B] hover:text-white disabled:opacity-50 transition"
                                                >
                                                    <span wire:loading.remove wire:target="deleteUser({{ $buyer->id }})">Hapus Permanen</span>
                                                    <span wire:loading.inline-flex wire:target="deleteUser({{ $buyer->id }})" class="items-center gap-1">
                                                        <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                                                        <span>Menghapus...</span>
                                                    </span>
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($buyers->hasPages())
                <div class="rounded-xl border border-[#E6DFD5] bg-white px-4 sm:px-6 py-4">
                    {{ $buyers->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
