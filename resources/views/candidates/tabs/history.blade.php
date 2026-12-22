<x-card title="Status History">
    @if ($candidate->statusHistories->count() > 0)
        <ol class="relative border-l border-slate-200 ml-3">
            @foreach ($candidate->statusHistories->sortByDesc('created_at') as $h)
                <li class="mb-4 ml-4">
                    <div class="absolute -left-1.5 mt-1.5 h-3 w-3 rounded-full bg-indigo-500"></div>
                    <div class="text-sm font-medium text-slate-800">
                        {{ $h->from_status ? ucfirst(str_replace('_', ' ', $h->from_status)) . ' → ' : '' }}
                        {{ ucfirst(str_replace('_', ' ', $h->to_status)) }}
                    </div>
                    <div class="text-xs text-slate-500">
                        {{ $h->created_at->format('d M Y H:i') }}
                        @if ($h->changedBy)
                            · by {{ $h->changedBy->name }}
                        @endif
                    </div>
                    @if ($h->notes)
                        <div class="text-xs text-slate-600 mt-1">{{ $h->notes }}</div>
                    @endif
                </li>
            @endforeach
        </ol>
    @else
        <x-empty title="No status changes recorded" />
    @endif
</x-card>
