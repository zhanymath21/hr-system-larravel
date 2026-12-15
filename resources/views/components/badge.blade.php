@props(['color' => 'slate'])
@php
    $colors =
        [
            'slate' => 'bg-slate-100 text-slate-700 ring-slate-200',
            'indigo' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            'primary' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            'success' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'warning' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'danger' => 'bg-rose-50 text-rose-700 ring-rose-200',
            'info' => 'bg-sky-50 text-sky-700 ring-sky-200',
            'dark' => 'bg-slate-700 text-white ring-slate-700',
        ][$color] ?? 'bg-slate-100 text-slate-700 ring-slate-200';
@endphp
<span
    {{ $attributes->merge(['class' => "inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium ring-1 {$colors}"]) }}>
    {{ $slot }}
</span>
