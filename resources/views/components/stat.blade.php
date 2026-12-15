@props([
    'label' => '',
    'value' => '',
    'icon' => null,
    'color' => 'indigo',
])

@php
    $colors = [
        'indigo' => 'bg-indigo-50 text-indigo-600',
        'green' => 'bg-green-50 text-green-600',
        'red' => 'bg-red-50 text-red-600',
        'yellow' => 'bg-yellow-50 text-yellow-600',
        'blue' => 'bg-blue-50 text-blue-600',
        'gray' => 'bg-gray-50 text-gray-600',
    ];
    $tone = $colors[$color] ?? $colors['indigo'];
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm p-5 flex items-center gap-4']) }}>
    @if ($icon)
        <div class="w-12 h-12 rounded-lg flex items-center justify-center {{ $tone }}">
            <i class="{{ $icon }} text-xl"></i>
        </div>
    @endif
    <div>
        <p class="text-sm text-gray-500">{{ $label }}</p>
        <p class="text-2xl font-semibold text-gray-900">{{ $value }}</p>
    </div>
</div>
