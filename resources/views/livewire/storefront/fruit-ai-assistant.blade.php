<div
    x-data="{
        open: $wire.entangle('isOpen'),
        showQuickPrompts: true,
        draft: '',
        pendingUserMessage: null,
        pendingTime: '',
        sending: false,
        formatNow() {
            const now = new Date();
            return String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
        },
        scrollToBottom() {
            this.$nextTick(() => {
                if (this.$refs.chatScroll) {
                    this.$refs.chatScroll.scrollTop = this.$refs.chatScroll.scrollHeight;
                }
            });
        },
        handleWheel(e) {
            const scroller = this.$refs.chatScroll;
            if (!scroller || !scroller.contains(e.target)) {
                e.preventDefault();
                return;
            }
            const noScroll = scroller.scrollHeight <= scroller.clientHeight + 1;
            const atTop = scroller.scrollTop <= 0 && e.deltaY < 0;
            const atBottom = scroller.scrollTop + scroller.clientHeight >= scroller.scrollHeight - 1 && e.deltaY > 0;
            if (noScroll || atTop || atBottom) {
                e.preventDefault();
            }
        },
        submitChat() {
            if (this.sending) {
                return;
            }
            const text = this.draft.trim();
            this.pendingUserMessage = text !== '' ? text : null;
            this.pendingTime = this.formatNow();
            this.sending = true;
            this.draft = '';
            this.scrollToBottom();
            this.$wire.sendMessage(text).finally(() => {
                this.pendingUserMessage = null;
                this.sending = false;
                this.scrollToBottom();
            });
        },
        sendQuickPrompt(prompt) {
            if (this.sending) {
                return;
            }
            this.pendingUserMessage = prompt;
            this.pendingTime = this.formatNow();
            this.sending = true;
            this.scrollToBottom();
            this.$wire.askQuickPrompt(prompt).finally(() => {
                this.pendingUserMessage = null;
                this.sending = false;
                this.scrollToBottom();
            });
        }
    }"
    x-init="
        $watch('open', value => { if (value) scrollToBottom(); });
        $refs.chatDialog?.addEventListener('wheel', e => handleWheel(e), { passive: false });
    "
    x-on:open-fruit-ai.window="open = true; scrollToBottom()"
    x-on:fruit-ai-responded.window="scrollToBottom()"
    x-on:keydown.escape.window="if (open) open = false"
    class="fixed bottom-3 right-3 sm:bottom-5 sm:right-5 z-50 flex flex-col items-end max-w-[calc(100vw-1.5rem)]"
>
    <!-- Floating Chat Window -->
    <div
        x-cloak
        x-show="open"
        x-ref="chatDialog"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="mb-2 sm:mb-3 w-[calc(100vw-1.5rem)] sm:w-[400px] h-[520px] max-h-[85vh] flex flex-col overflow-hidden overscroll-contain rounded-xl bg-[#FAF8F5] border border-[#E6E1D6]"
        role="dialog"
        aria-label="Asisten Tanya Buah Fruitopia"
    >
        <!-- Header -->
        <div class="shrink-0 touch-none flex items-center justify-between gap-3 bg-[#1A362D] px-5 py-3.5 text-[#FAF8F5]">
            <div class="flex items-center gap-3 min-w-0">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-[#FAF8F5]/20 bg-[#FAF8F5]/10">
                    <svg class="h-4 w-4 text-[#FAF8F5]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="font-display truncate text-lg font-normal tracking-tight text-[#FAF7F2] leading-tight">
                        Tanya Buah AI
                    </h3>
                    <p class="truncate text-[11px] text-[#FAF8F5]/70">
                        Panduan Nutrisi &amp; Stok Harian
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-1">
                <button
                    type="button"
                    wire:click="clearChat"
                    class="rounded-md px-2.5 py-1.5 text-[11px] font-medium text-[#FAF8F5]/80 hover:bg-[#FAF8F5]/10 hover:text-[#FAF8F5] transition"
                    title="Bersihkan riwayat chat"
                >
                    Bersihkan
                </button>
                <button
                    type="button"
                    x-on:click="open = false"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-md text-[#FAF8F5]/80 hover:bg-[#FAF8F5]/10 hover:text-[#FAF8F5] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FAF8F5] transition"
                    aria-label="Tutup jendela Tanya Buah"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Messages Area -->
        <div
            x-ref="chatScroll"
            class="flex-1 min-h-0 overflow-y-auto overscroll-contain touch-pan-y bg-[#FAF8F5] px-4 py-4 space-y-3"
        >
            @foreach ($messages as $index => $msg)
                @php
                    $isUser = ($msg['role'] ?? 'assistant') === 'user';
                @endphp

                <div
                    wire:key="ai-msg-{{ $index }}"
                    class="flex {{ $isUser ? 'justify-end' : 'justify-start' }}"
                >
                    <div class="max-w-[85%] rounded-xl px-3.5 py-2.5 text-xs sm:text-sm leading-relaxed {{ $isUser ? 'bg-[#1A362D] text-[#FAF8F5] rounded-br-sm' : 'bg-white border border-[#E6E1D6] text-[#1A362D] rounded-bl-sm' }}">
                        @if ($isUser)
                            <p class="whitespace-pre-line">{{ $msg['content'] }}</p>
                        @else
                            <p class="whitespace-pre-line">{!! preg_replace('/\*\*(.+?)\*\*/s', '<strong class="font-semibold text-[#1A362D]">$1</strong>', e((string) $msg['content'])) !!}</p>
                        @endif
                        @if (! empty($msg['time']))
                            <span class="mt-1 block text-[10px] tabular-nums {{ $isUser ? 'text-[#FAF8F5]/65 text-right' : 'text-[#5C6660]' }}">
                                {{ $msg['time'] }}
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach

            <!-- Optimistic User Bubble (Shown Immediately Like WhatsApp/SMS) -->
            <template x-if="pendingUserMessage !== null">
                <div class="flex justify-end">
                    <div class="max-w-[85%] rounded-xl rounded-br-sm bg-[#1A362D] px-3.5 py-2.5 text-xs sm:text-sm leading-relaxed text-[#FAF8F5]">
                        <p class="whitespace-pre-line" x-text="pendingUserMessage"></p>
                        <span class="mt-1 block text-right text-[10px] tabular-nums text-[#FAF8F5]/65" x-text="pendingTime"></span>
                    </div>
                </div>
            </template>

            <!-- AI Thinking Indicator -->
            <div
                x-cloak
                x-show="sending"
                class="flex justify-start"
            >
                <div class="inline-flex items-center gap-2 rounded-xl rounded-bl-sm bg-white border border-[#E6E1D6] px-3.5 py-2.5 text-xs font-medium text-[#5C6660]">
                    <span class="flex gap-1">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#1A362D] animate-bounce"></span>
                        <span class="h-1.5 w-1.5 rounded-full bg-[#C0451B] animate-bounce [animation-delay:150ms]"></span>
                        <span class="h-1.5 w-1.5 rounded-full bg-[#1A362D] animate-bounce [animation-delay:300ms]"></span>
                    </span>
                    <span>Sedang menyiapkan jawaban...</span>
                </div>
            </div>
        </div>

        <!-- Quick Prompts Section with Collapse / Expand Toggle -->
        <div class="shrink-0 touch-none border-t border-[#E6E1D6] bg-white px-4 pt-2.5 pb-2.5 transition-all">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-semibold uppercase tracking-[0.14em] text-[#5C6660]">
                    Pertanyaan Cepat:
                </span>
                <button
                    type="button"
                    x-on:click="showQuickPrompts = ! showQuickPrompts; scrollToBottom()"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-md text-[#5C6660] hover:text-[#1A362D] hover:bg-[#FAF8F5] transition"
                    :aria-expanded="showQuickPrompts ? 'true' : 'false'"
                    :title="showQuickPrompts ? 'Sembunyikan pertanyaan cepat' : 'Tampilkan pertanyaan cepat'"
                    aria-label="Toggle pertanyaan cepat"
                >
                    <svg
                        class="h-4 w-4 transform transition-transform duration-200"
                        :class="showQuickPrompts ? 'rotate-180' : ''"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
            </div>

            <div
                x-show="showQuickPrompts"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1"
                class="flex flex-wrap gap-1.5 pt-1.5"
            >
                @foreach (\App\Livewire\Storefront\FruitAiAssistant::QUICK_PROMPTS as $quickPrompt)
                    <button
                        type="button"
                        x-on:click="sendQuickPrompt({{ \Illuminate\Support\Js::from($quickPrompt) }})"
                        x-bind:disabled="sending"
                        class="rounded-md border border-[#E6E1D6] bg-[#FAF8F5] px-2.5 py-1 text-[11px] font-medium text-[#1A362D] hover:border-[#1A362D] disabled:opacity-50 transition text-left"
                    >
                        {{ $quickPrompt }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Input Form -->
        <form x-on:submit.prevent="submitChat()" class="shrink-0 touch-none border-t border-[#E6E1D6] bg-white p-3">
            <div class="flex items-center gap-2">
                <label for="fruit-ai-input" class="sr-only">Tulis pertanyaan seputar buah</label>
                <input
                    id="fruit-ai-input"
                    type="text"
                    x-model="draft"
                    placeholder="Tanya manfaat atau stok buah hari ini..."
                    maxlength="500"
                    class="block flex-1 rounded-full border-[#E6E1D6] bg-[#FAF8F5] py-2 px-4 text-xs sm:text-sm text-[#1A362D] placeholder-[#5C6660] focus:border-[#1A362D] focus:ring-[#1A362D]"
                >
                <button
                    type="submit"
                    x-bind:disabled="sending"
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#1A362D] text-[#FAF8F5] hover:bg-[#132922] disabled:opacity-50 transition"
                    aria-label="Kirim pertanyaan"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                    </svg>
                </button>
            </div>
            @error('question')
                <p class="mt-1.5 text-[11px] font-medium text-[#C0451B]">{{ $message }}</p>
            @enderror
        </form>
    </div>

    <!-- Floating Trigger Button (Bottom-Right Corner) -->
    <button
        type="button"
        x-on:click="open = ! open"
        :aria-expanded="open ? 'true' : 'false'"
        :aria-label="open ? 'Tutup Asisten Tanya Buah' : 'Buka Asisten Tanya Buah'"
        class="group inline-flex items-center gap-2 rounded-full bg-[#1A362D] px-4 py-2.5 text-xs sm:text-sm font-medium text-[#FAF8F5] border border-[#1A362D] hover:bg-[#132922] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1A362D] focus-visible:ring-offset-2 focus-visible:ring-offset-[#FAF8F5] transition"
    >
        <svg class="h-4 w-4 text-[#FAF8F5] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
        </svg>
        <span>Tanya Buah</span>
    </button>
</div>
