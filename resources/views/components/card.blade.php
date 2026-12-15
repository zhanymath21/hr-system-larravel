@props(['title' => null, 'subtitle' => null, 'padding' => 'p-5'])
<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-slate-200 shadow-sm']) }}>
    @if ($title || isset($actions))
        <div class="flex items-center justify-between px-5 pt-4 pb-2 border-b border-slate-100">
            <div>
                <h2 class="text-sm font-semibold text-slate-800">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="text-xs text-slate-500 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div>{{ $actions }}</div>
            @endisset
        </div>
    @endif
    <div class="{{ $padding }}">{{ $slot }}</div>
</div>
