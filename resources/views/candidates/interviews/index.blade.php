@extends('layouts.app')

@section('title', 'Interviews')

@section('content')
    @php $breadcrumbs = ['Recruitment' => route('candidates.index'), 'Interviews' => null]; @endphp

    <div class="mb-4">
        <h2 class="text-lg font-semibold text-slate-800">All Interviews</h2>
        <p class="text-xs text-slate-500">{{ $interviews->total() }} interview(s)</p>
    </div>

    <x-card :padding="'p-0'">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Date</th>
                        <th class="px-4 py-3 text-left">Candidate</th>
                        <th class="px-4 py-3 text-left">Type</th>
                        <th class="px-4 py-3 text-left">Interviewer</th>
                        <th class="px-4 py-3 text-left">Result</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($interviews as $int)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-slate-700">{{ $int->scheduled_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('candidates.show', $int->candidate) . '?tab=interviews' }}"
                                    class="text-indigo-600 hover:text-indigo-800 font-medium">
                                    {{ $int->candidate->full_name }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ ucfirst(str_replace('_', ' ', $int->interview_type)) }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $int->interviewer?->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match ($int->result) {
                                        'passed' => 'success',
                                        'failed' => 'danger',
                                        'no_show' => 'warning',
                                        'cancelled' => 'slate',
                                        default => 'info',
                                    };
                                @endphp
                                <x-badge :color="$badge">{{ ucfirst(str_replace('_', ' ', $int->result)) }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <x-btn href="{{ route('candidates.show', $int->candidate) . '?tab=interviews' }}"
                                    variant="ghost" icon="eye">View</x-btn>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><x-empty title="No interviews scheduled" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$interviews" />
    </x-card>
@endsection
