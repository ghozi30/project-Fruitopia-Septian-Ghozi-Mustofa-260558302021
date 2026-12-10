@props(['on'])

@php
    $toastText = trim((string) ($slot->isEmpty() ? __('Saved.') : $slot));
@endphp

<div
    data-message="{{ $toastText }}"
    x-data="{ shown: false, timeout: null }"
    x-init="
        @this.on('{{ $on }}', () => {
            clearTimeout(timeout);
            shown = true;
            window.dispatchEvent(new CustomEvent('notify', {
                detail: {
                    message: $el.dataset.message || 'Perubahan berhasil disimpan.',
                    type: 'success',
                }
            }));
            timeout = setTimeout(() => { shown = false; }, 5000);
        })
    "
    x-show="shown"
    style="display: none;"
    {{ $attributes->merge(['class' => 'sr-only']) }}
    role="status"
>
    {{ $toastText }}
</div>
