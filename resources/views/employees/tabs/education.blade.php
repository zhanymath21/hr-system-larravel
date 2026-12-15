@php
    $educationLevels = [
        'Primary School' => 'Primary School',
        'Secondary School' => 'Secondary School',
        'High School' => 'High School',
        'Associate Degree' => 'Associate Degree',
        'Bachelor Degree' => 'Bachelor Degree',
        'Master\'s Degree' => 'Master\'s Degree',
        'Doctorate' => 'Doctorate',
        'Certificate' => 'Certificate',
        'Diploma' => 'Diploma',
        'Other' => 'Other',
    ];
@endphp

<div class="space-y-4">
    @can_perm('employees.edit')
    <x-card title="Add Education Record">
        <form method="POST" action="{{ route('employees.educations.store', $employee) }}" enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <x-form.select name="education_level" label="Education Level" required :options="$educationLevels" />
            <x-form.input name="school_name" label="School / University" required />
            <x-form.input name="faculty" label="Faculty" />
            <x-form.input name="major" label="Major" />
            <x-form.input name="degree" label="Degree / Certificate" />
            <x-form.input name="country" label="Country" :value="'Cambodia'" />
            <x-form.input type="number" name="start_year" label="Start Year" min="1950"
                max="{{ date('Y') + 10 }}" />
            <x-form.input type="number" name="graduation_year" label="Graduation Year" min="1950"
                max="{{ date('Y') + 10 }}" hint="Leave blank if studying" />
            <x-form.select name="status" label="Status" :options="['graduated' => 'Graduated', 'studying' => 'Studying', 'incomplete' => 'Incomplete']" />
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Supporting Document</label>
                <input type="file" name="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                    class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-indigo-700" />
                <p class="mt-1 text-xs text-slate-400">Max 10 MB. PDF, DOC, DOCX, JPG, PNG.</p>
            </div>
            <div class="md:col-span-3">
                <x-form.textarea name="remarks" label="Remarks" rows="2" />
            </div>
            <div class="md:col-span-3 text-right">
                <x-btn type="submit" icon="plus">Add Education</x-btn>
            </div>
        </form>
    </x-card>
    @endcan_perm

    <x-card title="Education Records ({{ $employee->educations->count() }})">
        @php
            $sortedEducations = $employee->educations->sortByDesc(
                fn($e) => $e->graduation_year ?? ($e->status === 'studying' ? 9999 : 0),
            );
        @endphp

        @forelse ($sortedEducations as $edu)
            <div class="flex items-start justify-between border-b border-slate-100 py-3 last:border-0 gap-4">
                <div class="min-w-0 flex items-start gap-3">
                    {{-- Icon by level --}}
                    <div
                        class="h-9 w-9 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <x-icon name="academic-cap" class="h-4 w-4" />
                    </div>

                    <div class="min-w-0">
                        <div class="font-medium text-slate-800">
                            {{ $edu->education_level }}
                            @if ($edu->degree && $edu->degree !== $edu->education_level)
                                <span class="text-slate-500 font-normal">— {{ $edu->degree }}</span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ $edu->school_name }}
                            @if ($edu->faculty)
                                · {{ $edu->faculty }}
                            @endif
                            @if ($edu->major)
                                · {{ $edu->major }}
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            @if ($edu->start_year || $edu->graduation_year)
                                {{ $edu->start_year ?? '?' }} – {{ $edu->graduation_year ?? 'Present' }}
                            @endif
                            @if ($edu->country)
                                · {{ $edu->country }}
                            @endif
                        </div>
                        <div class="mt-1 flex items-center gap-2">
                            <x-badge :color="match ($edu->status) {
                                'graduated' => 'success',
                                'studying' => 'info',
                                'incomplete' => 'warning',
                                default => 'slate',
                            }">{{ ucfirst($edu->status) }}</x-badge>

                            @if ($edu->document_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('private')->url($edu->document_path) }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-1 text-xs text-indigo-600 hover:text-indigo-800">
                                    <x-icon name="file-text" class="h-3 w-3" /> View document
                                </a>
                            @endif
                        </div>
                        @if ($edu->remarks)
                            <p class="text-xs text-slate-600 mt-1">{{ $edu->remarks }}</p>
                        @endif
                    </div>
                </div>

                @can_perm('employees.edit')
                <form method="POST" action="{{ route('employees.educations.destroy', [$employee, $edu]) }}"
                    onsubmit="return confirm('Remove this education record?')">
                    @csrf @method('DELETE')
                    <button class="text-rose-600 hover:text-rose-800 text-xs">Remove</button>
                </form>
                @endcan_perm
            </div>
        @empty
            <x-empty title="No education records yet" message="Add the first education record using the form above." />
        @endforelse
    </x-card>
</div>
