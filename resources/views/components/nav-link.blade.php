@props(['name', 'title' => null, 'maxWidth' => 'lg'])
@php
    $width =
        [
            'sm' => 'max-w-sm',
            'md' => 'max-w-md',
            'lg' => 'max-w-2xl',
            'xl' => 'max-w-4xl',
        ][$maxWidth] ?? 'max-w-2xl';
@endphp

<div x-data="{ open: false }" x-on:open-modal-{{ $name }}.window="open = true"
    x-on:close-modal-{{ $name }}.window="open = false" x-show="open" x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4">

    <div class="absolute inset-0 bg-slate-900/60" @click="open=false"></div>

    <div class="relative bg-white rounded-xl shadow-xl w-full {{ $width }} max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between px-5 py-3 border-b border-slate-100">
            <h3 class="text-sm font-semibold text-slate-800">{{ $title }}</h3>
            <button class="text-slate-400 hover:text-slate-700" @click="open=false">&times;</button>
        </div>
        <div class="p-5">{{ $slot }}</div>
    </div>
</div>
