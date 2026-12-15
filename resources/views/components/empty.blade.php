@props(['title' => 'No records found', 'message' => null])
<div class="text-center py-12">
    <div class="mx-auto h-12 w-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
        <x-icon name="search" class="h-5 w-5" />
    </div>
    <h3 class="mt-3 text-sm font-semibold text-slate-700">{{ $title }}</h3>
    @if ($message)
        <p class="mt-1 text-xs text-slate-500">{{ $message }}</p>
    @endif
    @isset($action)
        <div class="mt-4">{{ $action }}</div>
    @endisset
</div>
