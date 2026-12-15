@props(['paginator' => null, 'emptyTitle' => 'No records', 'emptyMessage' => null])
<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden']) }}>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            {{ $slot }}
        </table>
    </div>

    @if ($paginator && $paginator->hasPages())
        <div class="px-5 py-3 border-t border-slate-100">{{ $paginator->links() }}</div>
    @elseif ($paginator && $paginator->total() === 0)
        <x-empty :title="$emptyTitle" :message="$emptyMessage" />
    @endif
</div>
