@props([
    'href' => null,
    'variant' => 'primary',
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center rounded-full px-6 py-3 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-purple-500/20';

    $styles = match ($variant) {
        'secondary' => 'bg-white border border-slate-300 text-slate-900 hover:bg-slate-100',
        'danger' => 'bg-rose-600 text-white hover:bg-rose-700',
        default => 'bg-purple-600 text-white hover:bg-purple-700',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$base $styles"] ) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "$base $styles"] ) }}>
        {{ $slot }}
    </button>
@endif
