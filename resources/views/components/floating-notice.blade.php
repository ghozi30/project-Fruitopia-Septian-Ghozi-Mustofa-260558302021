@props([
    'message' => null,
    'type' => 'success',
    'dismiss' => null,
])

@if (filled($message))
    <div
        wire:key="floating-notice-{{ md5((string) $message) }}"
        data-message="{{ $message }}"
        data-type="{{ $type }}"
        x-data
        x-init="
            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    message: $el.dataset.message,
                    type: $el.dataset.type || 'success',
                }
            }));
            @if ($dismiss)
                setTimeout(() => {
                    if (typeof $wire !== 'undefined' && $wire && typeof $wire.{{ $dismiss }} === 'function') {
                        $wire.{{ $dismiss }}();
                    }
                }, 5000);
            @endif
        "
        class="sr-only"
        role="status"
    >{{ $message }}</div>
@endif
