@php
    $employmentTypes = [
        'Full-time' => 'Full-time',
        'Part-time' => 'Part-time',
        'Contract' => 'Contract',
        'Internship' => 'Internship',
        'Freelance' => 'Freelance',
        'Volunteer' => 'Volunteer',
        'Other' => 'Other',
    ];
@endphp

<div class="space-y-4">
    @can_perm('employees.edit')
    <x-card title="Add Work Experience">
        <form method="POST" action="{{ route('employees.work-experiences.store', $employee) }}"
            enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <x-form.input name="company_name" label="Company Name" required />
            <x-form.input name="industry" label="Industry" />
            <x-form.input name="position" label="Position" />
            <x-form.input name="department" label="Department" />
            <x-form.select name="employment_type" label="Employment Type" :options="$employmentTypes" />
            <x-form.input type="date" name="start_date" label="Start Date" />
            <x-form.input type="date" name="end_date" label="End Date" hint="Leave blank if current" />
            <x-form.input type="number" step="0.01" min="0" name="last_salary" label="Last Salary" />
            <x-form.input name="supervisor_name" label="Supervisor Name" />
            <x-form.input name="supervisor_contact" label="Supervisor Contact" />
            <div class="md:col-span-3"><x-form.textarea name="job_description" label="Job Description" rows="3" />
            </div>
            <div class="md:col-span-3"><x-form.textarea name="reason_for_leaving" label="Reason for Leaving"
                    rows="2" /></div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Experience Certificate</label>
                <input type="file" name="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                    class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-indigo-700" />
                <p class="mt-1 text-xs text-slate-400">Max 10 MB. PDF, DOC, DOCX, JPG, PNG.</p>
            </div>
            <div class="md:col-span-3 text-right">
                <x-btn type="submit" icon="plus">Add Experience</x-btn>
            </div>
        </form>
    </x-card>
    @endcan_perm

    <x-card title="Work Experience ({{ $employee->workExperiences->count() }})">
        @php
            // Sort by end_date DESC (null = current = top), then start_date DESC
            $sortedExperiences = $employee->workExperiences->sortByDesc(function ($exp) {
                return [
                    $exp->end_date ? $exp->end_date->timestamp : PHP_INT_MAX, // null = current = highest
                    $exp->start_date ? $exp->start_date->timestamp : 0,
                ];
            });
        @endphp

        @forelse ($sortedExperiences as $exp)
            <div class="flex items-start justify-between border-b border-slate-100 py-3 last:border-0 gap-4">
                <div class="min-w-0 flex items-start gap-3">
                    {{-- Icon --}}
                    <div class="h-9 w-9 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                        <x-icon name="briefcase" class="h-4 w-4" />
                    </div>

                    <div class="min-w-0">
                        <div class="font-medium text-slate-800">
                            {{ $exp->position ?? 'N/A' }}
                            @if ($exp->company_name)
                                <span class="text-slate-500 font-normal">at {{ $exp->company_name }}</span>
                            @endif
                            @unless ($exp->end_date)
                                <x-badge color="success" class="ml-1">Current</x-badge>
                            @endunless
                        </div>

                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ $exp->start_date?->format('M Y') ?? '?' }}
                            – {{ $exp->end_date?->format('M Y') ?? 'Present' }}
                            @if ($exp->industry)
                                · {{ $exp->industry }}
                            @endif
                            @if ($exp->department)
                                · {{ $exp->department }}
                            @endif
                            @if ($exp->employment_type)
                                · {{ $exp->employment_type }}
                            @endif
                        </div>

                        @if ($exp->supervisor_name)
                            <div class="text-xs text-slate-500 mt-0.5">
                                Supervisor: <span class="font-medium">{{ $exp->supervisor_name }}</span>
                                @if ($exp->supervisor_contact)
                                    <span class="font-mono">({{ $exp->supervisor_contact }})</span>
                                @endif
                            </div>
                        @endif

                        @if ($exp->last_salary)
                            <div class="text-xs text-slate-500 mt-0.5">
                                Last Salary: <span class="font-medium">{{ number_format($exp->last_salary, 2) }}</span>
                            </div>
                        @endif

                        @if ($exp->job_description)
                            <p class="mt-1 text-xs text-slate-600">{{ Str::limit($exp->job_description, 200) }}</p>
                        @endif

                        @if ($exp->reason_for_leaving)
                            <p class="mt-1 text-xs text-slate-500 italic">
                                Reason for leaving: {{ $exp->reason_for_leaving }}
                            </p>
                        @endif

                        @if ($exp->document_path)
                            <a href="{{ route('employees.work-experiences.document', [$employee, $exp]) }}"
                                target="_blank"
                                class="mt-1 inline-flex items-center gap-1 text-xs text-indigo-600 hover:text-indigo-800">
                                <x-icon name="file-text" class="h-3 w-3" /> View certificate
                            </a>
                        @endif
                    </div>
                </div>

                @can_perm('employees.edit')
                <form method="POST" action="{{ route('employees.work-experiences.destroy', [$employee, $exp]) }}"
                    onsubmit="return confirm('Remove this work experience?')">
                    @csrf @method('DELETE')
                    <button class="text-rose-600 hover:text-rose-800 text-xs">Remove</button>
                </form>
                @endcan_perm
            </div>
        @empty
            <x-empty title="No work experience records yet"
                message="Add previous employment history to strengthen the employee profile." />
        @endforelse
    </x-card>
</div>
