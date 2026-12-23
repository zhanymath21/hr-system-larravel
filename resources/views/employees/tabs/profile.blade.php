@php
    $sections = [
        [
            'title' => 'Basic Information',
            'icon' => 'user',
            'rows' => [
                'Employee ID' => $employee->employee_id,
                'Full Name' => $employee->full_name,
                'Khmer Name' => $employee->khmer_name,
                'Gender' => ucfirst($employee->gender ?? '—'),
                'Date of Birth' =>
                    $employee->date_of_birth?->format('d M Y') .
                    ($employee->date_of_birth ? ' (Age ' . $employee->date_of_birth->age . ')' : ''),
                'Place of Birth' => $employee->place_of_birth,
                'Nationality' => $employee->nationality,
                'Ethnicity' => $employee->ethnicity,
                'Religion' => $employee->religion,
                'Marital Status' => ucfirst($employee->marital_status ?? '—'),
                'Marital Status (Form)' => ucfirst($employee->marital_status_detail ?? '—'),
            ],
        ],
        [
            'title' => 'Contact Information',
            'icon' => 'phone',
            'rows' => [
                'Personal Email' => $employee->personal_email,
                'Company Email' => $employee->company_email,
                'Primary Phone' => $employee->primary_phone,
                'Secondary Phone' => $employee->secondary_phone,
            ],
        ],
        [
            'title' => 'Address',
            'icon' => 'map-pin',
            'rows' => [
                'House Number' => $employee->house_number,
                'Group / Village' => $employee->group_name,
                'Village' => $employee->village,
                'Commune' => $employee->commune,
                'District' => $employee->district,
                'Province' => $employee->province,
                'Country' => $employee->country,
                'Current Address' => $employee->current_address,
                'Permanent Address' => $employee->permanent_address,
                // ▼ Accommodation (ស្នាក់នៅ) ▼
                'ស្នាក់នៅ (Accommodation)' => match ($employee->accommodation) {
                    'inside' => 'ស្នាក់ក្នុងក្រុមហ៊ុន',
                    'outside' => 'ស្នាក់ក្រៅក្រុមហ៊ុន',
                    default => null,
                },
            ],
        ],
        [
            'title' => 'Education & Language',
            'icon' => 'academic-cap',
            'rows' => [
                'Primary School Years' => $employee->primary_school_years,
                'Secondary School Years' => $employee->secondary_school_years,
                'High School Years' => $employee->high_school_years,
                'Native Language' => $employee->native_language,
                'Foreign Language' => $employee->foreign_language,
            ],
        ],
        [
            'title' => 'Employment Information',
            'icon' => 'briefcase',
            'rows' => [
                'Company' => $employee->company?->name,
                'Office' => $employee->office?->name,
                'Department' => $employee->department?->name,
                'Position' => $employee->position?->name,
                'Job Title' => $employee->job_title,
                'Employment Type' => $employee->employmentType?->name,
                'Employment Status' => $employee->employmentStatus?->name,
                'Hire Date' => $employee->hire_date?->format('d M Y'),
                'Contract' => trim(
                    ($employee->contract_start_date?->format('d M Y') ?? '—') .
                        ' → ' .
                        ($employee->contract_end_date?->format('d M Y') ?? '—'),
                    ' →',
                ),
                'Probation' => trim(
                    ($employee->probation_start_date?->format('d M Y') ?? '—') .
                        ' → ' .
                        ($employee->probation_end_date?->format('d M Y') ?? '—'),
                    ' →',
                ),
                'Direct Supervisor' => $employee->supervisor?->full_name,
                'Resignation Date' => $employee->resignation_date?->format('d M Y'),
                'Termination Date' => $employee->termination_date?->format('d M Y'),
                'Remarks' => $employee->employment_remarks,
            ],
        ],
        [
            'title' => 'Fingerprint & Guarantor',
            'icon' => 'fingerprint',
            'rows' => [
                'Fingerprint Collected' => $employee->fingerprint_collected ? 'Yes' : 'No',
                'Fingerprint Date' => $employee->fingerprint_date?->format('d M Y'),
                'Guarantor Name' => $employee->guarantor_name,
                'Guarantor Phone' => $employee->guarantor_phone,
            ],
        ],
        [
            'title' => 'Fingerprint & Guarantor',
            'icon' => 'fingerprint',
            'rows' => [
                'Applicant Fingerprint' => $employee->fingerprint_collected ? 'Collected' : 'Not collected',
                'Applicant Fingerprint Date' => $employee->fingerprint_date?->format('d M Y'),
                'Guarantor Name' => $employee->guarantor_name,
                'Guarantor Phone' => $employee->guarantor_phone,
                'Guarantor Fingerprint' => $employee->guarantor_fingerprint_collected ? 'Collected' : 'Not collected',
                'Guarantor Fingerprint Date' => $employee->guarantor_fingerprint_date?->format('d M Y'),
            ],
        ],
    ];

    // Sensitive section — built conditionally
    $sensitiveRows = [];
    if (auth()->user()->hasPermission('employees.view_salary')) {
        $sensitiveRows['Salary'] = $employee->salary ? number_format($employee->salary, 2) : null;
        $sensitiveRows['Payment Method'] = $employee->payment_method;
        $sensitiveRows['Bank'] = $employee->bank_name;
        $sensitiveRows['Bank Account Number'] = $employee->bank_account_number;
    }
    if (auth()->user()->hasPermission('employees.view_national_id')) {
        $sensitiveRows['National ID'] = $employee->national_id;
        $sensitiveRows['Passport Number'] = $employee->passport_number;
        $sensitiveRows['Tax ID'] = $employee->tax_id;
    }
    if (!empty($sensitiveRows)) {
        $sections[] = [
            'title' => 'Sensitive Information',
            'icon' => 'shield',
            'class' => 'ring-1 ring-rose-100',
            'rows' => $sensitiveRows,
        ];
    }
@endphp

<div class="space-y-4">
    @foreach ($sections as $section)
        @php
            // Hide section if all rows are empty
            $hasData = collect($section['rows'])->filter(fn($v) => filled($v))->isNotEmpty();
        @endphp
        @if ($hasData)
            <x-card :title="$section['title']">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 text-sm">
                    @foreach ($section['rows'] as $label => $value)
                        @continue(blank($value))
                        <div class="flex justify-between border-b border-slate-100 py-2 gap-3">
                            <dt class="text-slate-500 whitespace-nowrap">{{ $label }}</dt>
                            <dd class="text-slate-800 font-medium text-right break-words">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </x-card>
        @endif
    @endforeach
</div>
