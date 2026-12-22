<x-card title="Candidate Profile">
    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 text-sm">
        @php
            $rows = [
                'Candidate Code' => $candidate->candidate_code,
                'Full Name' => $candidate->full_name,
                'Khmer Name' => $candidate->khmer_name,
                'Gender' => ucfirst($candidate->gender ?? '—'),
                'Date of Birth' => $candidate->date_of_birth?->format('d M Y'),
                'Age' => $candidate->date_of_birth?->age,
                'Nationality' => $candidate->nationality,
                'Phone' => $candidate->phone_number,
                'Email' => $candidate->email,
                'Current Address' => $candidate->current_address,
                'Province' => $candidate->province,
                'Position Applied' => $candidate->position_applied,
                'Department Applied' => $candidate->department?->name,
                'Expected Salary' => $candidate->expected_salary ? number_format($candidate->expected_salary, 2) : null,
                'Expected Start Date' => $candidate->expected_start_date?->format('d M Y'),
                'Source' => $candidate->source_of_application,
                'Application Date' => $candidate->application_date?->format('d M Y'),
                'Current Status' => \App\Enums\CandidateStatus::tryFrom($candidate->status)?->label(),
            ];
        @endphp
        @foreach ($rows as $label => $value)
            @continue(blank($value))
            <div class="flex justify-between border-b border-slate-100 py-1">
                <dt class="text-slate-500">{{ $label }}</dt>
                <dd class="text-slate-800 font-medium text-right">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>
</x-card>
