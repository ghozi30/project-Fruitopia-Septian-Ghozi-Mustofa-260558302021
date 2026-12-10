@props(['status'])

@php
    $config = match ($status) {
        'menunggu' => [
            'label' => 'Menunggu',
            'classes' => 'bg-amber-100 text-amber-800 ring-amber-600/25',
            'dot' => 'bg-amber-500',
        ],
        'diproses' => [
            'label' => 'Diproses',
            'classes' => 'bg-sky-100 text-sky-800 ring-sky-600/25',
            'dot' => 'bg-sky-500',
        ],
        'dikirim' => [
            'label' => 'Dikirim',
            'classes' => 'bg-indigo-100 text-indigo-800 ring-indigo-600/25',
            'dot' => 'bg-indigo-500',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'classes' => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20',
            'dot' => 'bg-emerald-600',
        ],
        'dibatalkan' => [
            'label' => 'Dibatalkan',
            'classes' => 'bg-rose-100 text-rose-700 ring-rose-600/20',
            'dot' => 'bg-rose-600',
        ],
        default => [
            'label' => ucfirst((string) $status),
            'classes' => 'bg-slate-100 text-slate-700 ring-slate-500/20',
            'dot' => 'bg-slate-500',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold ring-1 ring-inset '.$config['classes']]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $config['dot'] }}"></span>
    <span>{{ $config['label'] }}</span>
</span>

