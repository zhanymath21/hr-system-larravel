@props(['variant' => 'primary', 'type' => 'button', 'href' => null, 'icon' => null])
@php
    $variants =
        [
            'primary' => 'bg-indigo-600 text-white hover:bg-indigo-700 focus:ring-indigo-300',
            'secondary' => 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50 focus:ring-slate-200',
            'danger' => 'bg-rose-600 text-white hover:bg-rose-700 focus:ring-rose-300',
            'success' => 'bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-300',
            'ghost' => 'text-slate-600 hover:bg-slate-100',
        ][$variant] ?? 'bg-indigo-600 text-white hover:bg-indigo-700';

    $base =
        'inline-flex items-center gap-1.5 rounded-lg text-sm font-medium px-3.5 py-2 focus:outline-none focus:ring-2 transition';
    $classes = "{$base} {$variants}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-icon name="{{ $icon }}" class="h-4 w-4" />
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-icon name="{{ $icon }}" class="h-4 w-4" />
        @endif
        {{ $slot }}
    </button>
@endif
