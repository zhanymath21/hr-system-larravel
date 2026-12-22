@extends('layouts.app')

@section('title', 'Convert to Employee')

@section('content')
    @php
        $breadcrumbs = [
            'Recruitment' => route('candidates.index'),
            $candidate->full_name => route('candidates.show', $candidate),
            'Convert to Employee' => null,
        ];
    @endphp

    <div class="max-w-3xl">
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 mb-4">
            <h3 class="text-sm font-semibold text-emerald-800">Convert Candidate → Employee</h3>
            <p class="text-xs text-emerald-700 mt-1">
                This will create a new Employee record from {{ $candidate->full_name }}'s data.
                Candidate record is preserved. Please fill in the missing employee details below.
            </p>
        </div>

        @if ($errors->any())
            <x-alert type="error" class="mb-4">
                <strong>Please fix:</strong>
                <ul class="mt-1 list-disc list-inside text-xs">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <x-card title="Candidate Summary">
            <dl class="grid grid-cols-2 gap-x-6 gap-y-1 text-sm">
                <div>
                    <dt class="text-slate-500 text-xs">Name</dt>
                    <dd class="font-medium">{{ $candidate->full_name }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500 text-xs">Position Applied</dt>
                    <dd class="font-medium">{{ $candidate->position_applied ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500 text-xs">Department</dt>
                    <dd class="font-medium">{{ $candidate->department?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500 text-xs">Expected Salary</dt>
                    <dd class="font-medium">
                        {{ $candidate->expected_salary ? number_format($candidate->expected_salary, 2) : '—' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500 text-xs">Phone</dt>
                    <dd class="font-medium">{{ $candidate->phone_number ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500 text-xs">Email</dt>
                    <dd class="font-medium">{{ $candidate->email ?: '—' }}</dd>
                </div>
            </dl>
        </x-card>

        <form method="POST" action="{{ route('candidates.convert.store', $candidate) }}" class="mt-4 space-y-4">
            @csrf

            <x-card title="Required Fields">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-form.input name="employee_id" label="Employee ID" required hint="Manual entry — must be unique" />
                    <x-form.input name="job_title" label="Job Title" />
                    <x-form.select name="company_id" label="Company" required :options="$companies->pluck('name', 'id')" />
                    <x-form.select name="department_id" label="Department" required :selected="$candidate->department_id" :options="$departments->pluck('name', 'id')" />
                    <x-form.select name="position_id" label="Position" :options="$positions->pluck('name', 'id')" />
                    <x-form.select name="employment_type_id" label="Employment Type" required :options="$types->pluck('name', 'id')" />
                    <x-form.select name="employment_status_id" label="Employment Status" required :options="$statuses->pluck('name', 'id')" />
                    <x-form.input type="date" name="hire_date" label="Hire Date" required :value="now()->toDateString()" />
                    <x-form.input type="number" step="0.01" min="0" name="salary" label="Salary"
                        :value="old('salary', $candidate->expected_salary)" />
                    <x-form.input type="date" name="probation_end_date" label="Probation End Date" />
                    <x-form.input type="date" name="contract_end_date" label="Contract End Date" />
                </div>
            </x-card>

            <div class="flex items-center justify-end gap-2">
                <x-btn href="{{ route('candidates.show', $candidate) }}" variant="secondary">Cancel</x-btn>
                <x-btn type="submit" variant="success" icon="check">Convert to Employee</x-btn>
            </div>
        </form>
    </div>
@endsection
