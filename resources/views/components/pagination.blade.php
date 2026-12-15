@props(['paginator'])

@if ($paginator->hasPages())
    <div class="px-5 py-3 border-t border-slate-100">
        {{ $paginator->onEachSide(1)->links() }}
    </div>
@endif
