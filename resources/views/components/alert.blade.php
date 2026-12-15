@props(['type' => 'info'])
@php
    $map = [
        'success' => ['bg-emerald-50', 'text-emerald-800', 'border-emerald-200'],
        'error' => ['bg-rose-50', 'text-rose-800', 'border-rose-200'],
        'warning' => ['bg-amber-50', 'text-amber-800', 'border-amber-200'],
        'info' => ['bg-sky-50', 'text-sky-800', 'border-sky-200'],
    ][$type] ?? ['bg-slate-50', 'text-slate-800', 'border-slate-200'];
@endphp
<div {{ $attributes->merge(['class' => "rounded-lg border px-4 py-3 text-sm {$map[0]} {$map[1]} {$map[2]}"]) }}>
    {{ $slot }}
</div>
