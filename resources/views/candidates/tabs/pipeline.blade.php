@extends('layouts.app')

@section('title', 'Recruitment Pipeline')

@section('content')
    @php $breadcrumbs = ['Recruitment' => route('candidates.index'), 'Pipeline' => null]; @endphp

    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-semibold text-slate-800">Recruitment Pipeline</h2>
            <p class="text-xs text-slate-500">Drag to update status (or use the buttons on each card)</p>
        </div>
        <x-btn href="{{ route('candidates.index') }}" variant="secondary">List View</x-btn>
    </div>

    <div class="overflow-x-auto pb-4">
        <div class="flex gap-3 min-w-max">
            @foreach ($columns as $status => $col)
                <div class="w-64 shrink-0 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="px-3 py-2 border-b border-slate-200 flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-700">{{ $col['label'] }}</span>
                        <span
                            class="text-xs bg-white rounded-full px-2 py-0.5 border border-slate-200 text-slate-500">{{ $col['count'] }}</span>
                    </div>

                    <div class="p-2 space-y-2 min-h-[100px]">
                        @forelse ($col['items'] as $c)
                            <a href="{{ route('candidates.show', $c) }}"
                                class="block bg-white rounded-lg border border-slate-200 p-3 hover:border-indigo-300 hover:shadow-sm transition">
                                <div class="font-medium text-sm text-slate-800 truncate">{{ $c->full_name }}</div>
                                <div class="text-xs text-slate-500 truncate">{{ $c->position_applied ?: '—' }}</div>
                                <div class="text-[10px] text-slate-400 mt-1">{{ $c->application_date?->format('d M Y') }}
                                </div>
                            </a>
                        @empty
                            <p class="text-center text-xs text-slate-400 py-4">Empty</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
