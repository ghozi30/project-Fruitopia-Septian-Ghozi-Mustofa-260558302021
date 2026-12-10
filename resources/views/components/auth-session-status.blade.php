@props(['status'])

@if ($status)
    <div
        wire:key="auth-status-{{ md5((string) $status) }}"
        data-message="{{ $status }}"
        x-data
        x-init="
            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    message: $el.dataset.message,
                    type: 'success',
                }
            }));
        "
        {{ $attributes->merge(['class' => 'sr-only']) }}
        role="status"
    >
        {{ $status }}
    </div>
@endif
