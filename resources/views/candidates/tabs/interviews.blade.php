<div class="space-y-4">
    @can_perm('candidates.edit')
    <x-card title="Schedule Interview">
        <form method="POST" action="{{ route('candidates.interviews.store', $candidate) }}"
            class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <x-form.input type="datetime-local" name="scheduled_at" label="Date & Time" required />
            <x-form.select name="interview_type" label="Type" required :options="['in_person' => 'In Person', 'video' => 'Video Call', 'phone' => 'Phone']" />
            <x-form.input name="location" label="Location / Link" />
            <x-form.select name="interviewer_id" label="Interviewer" :options="\App\Models\User::orderBy('name')->get()->pluck('name', 'id')" />
            <div class="md:col-span-3"><x-form.textarea name="notes" label="Notes" /></div>
            <div class="md:col-span-3 text-right">
                <x-btn type="submit" icon="plus">Schedule</x-btn>
            </div>
        </form>
    </x-card>
    @endcan_perm

    <x-card title="Interviews">
        @forelse ($candidate->interviews as $int)
            <div class="border-b border-slate-100 py-3 last:border-0">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="font-medium text-slate-800">
                            {{ $int->scheduled_at->format('d M Y H:i') }}
                            @php
                                $resultBadge = match ($int->result) {
                                    'passed' => 'success',
                                    'failed' => 'danger',
                                    'no_show' => 'warning',
                                    'cancelled' => 'slate',
                                    default => 'info',
                                };
                            @endphp
                            <x-badge :color="$resultBadge">{{ ucfirst(str_replace('_', ' ', $int->result)) }}</x-badge>
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ ucfirst(str_replace('_', ' ', $int->interview_type)) }}
                            @if ($int->location)
                                · {{ $int->location }}
                            @endif
                            @if ($int->interviewer)
                                · Interviewer: {{ $int->interviewer->name }}
                            @endif
                        </div>
                        @if ($int->notes)
                            <p class="text-xs text-slate-600 mt-1">{{ $int->notes }}</p>
                        @endif
                    </div>
                    @can_perm('candidates.edit')
                    <form method="POST" action="{{ route('candidates.interviews.destroy', [$candidate, $int]) }}"
                        onsubmit="return confirm('Remove this interview?')">
                        @csrf @method('DELETE')
                        <button class="text-rose-600 hover:text-rose-800 text-xs">Remove</button>
                    </form>
                    @endcan_perm
                </div>

                @can_perm('candidates.edit')
                @if ($int->result === 'pending')
                    <form method="POST" action="{{ route('candidates.interviews.result', [$candidate, $int]) }}"
                        class="mt-2 grid grid-cols-1 md:grid-cols-4 gap-2 items-end">
                        @csrf @method('PATCH')
                        <x-form.select name="result" label="Result" :options="[
                            'passed' => 'Passed',
                            'failed' => 'Failed',
                            'no_show' => 'No Show',
                            'cancelled' => 'Cancelled',
                        ]" />
                        <x-form.input type="number" name="score" label="Score (0-100)" />
                        <x-form.input name="notes" label="Notes" />
                        <x-btn type="submit" variant="success">Update Result</x-btn>
                    </form>
                @endif
                @endcan_perm
            </div>
        @empty
            <x-empty title="No interviews scheduled yet" />
        @endforelse
    </x-card>
</div>
