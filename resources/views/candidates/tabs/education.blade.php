<div class="space-y-4">
    @can_perm('candidates.edit')
    <x-card title="Add Education">
        <form method="POST" action="{{ route('candidates.educations.store', $candidate) }}" enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <x-form.input name="education_level" label="Education Level" required />
            <x-form.input name="institution" label="Institution" required />
            <x-form.input name="major" label="Major" />
            <x-form.input name="degree" label="Degree" />
            <x-form.input type="number" name="graduation_year" label="Graduation Year" />
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Supporting Certificate</label>
                <input type="file" name="certificate" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                    class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-indigo-700" />
            </div>
            <div class="md:col-span-3 text-right">
                <x-btn type="submit" icon="plus">Add Education</x-btn>
            </div>
        </form>
    </x-card>
    @endcan_perm

    <x-card title="Education">
        @forelse ($candidate->educations as $edu)
            <div class="flex items-start justify-between border-b border-slate-100 py-3 last:border-0">
                <div>
                    <div class="font-medium text-slate-800">{{ $edu->education_level }} — {{ $edu->institution }}</div>
                    <div class="text-xs text-slate-500">
                        {{ collect([$edu->major, $edu->degree, $edu->graduation_year])->filter()->join(' · ') }}
                    </div>
                </div>
                @can_perm('candidates.edit')
                <form method="POST" action="{{ route('candidates.educations.destroy', [$candidate, $edu]) }}"
                    onsubmit="return confirm('Remove this record?')">
                    @csrf @method('DELETE')
                    <button class="text-rose-600 hover:text-rose-800 text-xs">Remove</button>
                </form>
                @endcan_perm
            </div>
        @empty
            <x-empty title="No education records yet" />
        @endforelse
    </x-card>
</div>
