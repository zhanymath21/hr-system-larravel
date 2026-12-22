<div class="space-y-4">
    @can_perm('candidates.edit')
    <x-card title="Add Work Experience">
        <form method="POST" action="{{ route('candidates.work-experiences.store', $candidate) }}"
            class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <x-form.input name="company_name" label="Company Name" required />
            <x-form.input name="position" label="Position" />
            <x-form.input type="date" name="start_date" label="Start Date" />
            <x-form.input type="date" name="end_date" label="End Date" />
            <div class="md:col-span-3"><x-form.textarea name="job_description" label="Job Description" /></div>
            <div class="md:col-span-3"><x-form.textarea name="reason_for_leaving" label="Reason for Leaving" /></div>
            <div class="md:col-span-3 text-right">
                <x-btn type="submit" icon="plus">Add Experience</x-btn>
            </div>
        </form>
    </x-card>
    @endcan_perm

    <x-card title="Work Experience">
        @forelse ($candidate->workExperiences as $exp)
            <div class="flex items-start justify-between border-b border-slate-100 py-3 last:border-0">
                <div>
                    <div class="font-medium text-slate-800">{{ $exp->company_name }} — {{ $exp->position }}</div>
                    <div class="text-xs text-slate-500">
                        {{ $exp->start_date?->format('M Y') }} – {{ $exp->end_date?->format('M Y') ?? 'Present' }}
                    </div>
                    @if ($exp->job_description)
                        <p class="mt-1 text-xs text-slate-600">{{ Str::limit($exp->job_description, 200) }}</p>
                    @endif
                </div>
                @can_perm('candidates.edit')
                <form method="POST" action="{{ route('candidates.work-experiences.destroy', [$candidate, $exp]) }}"
                    onsubmit="return confirm('Remove this record?')">
                    @csrf @method('DELETE')
                    <button class="text-rose-600 hover:text-rose-800 text-xs">Remove</button>
                </form>
                @endcan_perm
            </div>
        @empty
            <x-empty title="No work experience yet" />
        @endforelse
    </x-card>
</div>
