<?php

namespace App\Exports;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeesExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    public function __construct(private Builder $query) {}

    public function query()
    {
        return $this->query->with([
            'company',
            'office',
            'department',
            'position',
            'employmentType',
            'employmentStatus',
            'supervisor',
        ]);
    }

    public function headings(): array
    {
        return [
            'Employee ID',
            'Full Name',
            'Khmer Name',
            'Gender',
            'Date of Birth',
            'Age',
            'Nationality',
            'Ethnicity',
            'Religion',
            'Marital Status',
            'Personal Email',
            'Company Email',
            'Primary Phone',
            'Secondary Phone',
            'Current Address',
            'Province',
            'District',
            'Commune',
            'Village',
            'Company',
            'Office',
            'Department',
            'Position',
            'Job Title',
            'Employment Type',
            'Employment Status',
            'Hire Date',
            'Contract Start',
            'Contract End',
            'Probation End',
            'Direct Supervisor',
            'Salary',
            'Payment Method',
            'Bank Name',
            'Bank Account Number',
            'National ID',
            'Passport Number',
            'Tax ID',
            'Resignation Date',
            'Termination Date',
        ];
    }

    public function map($employee): array
    {
        return [
            $employee->employee_id,
            $employee->full_name,
            $employee->khmer_name,
            ucfirst($employee->gender ?? ''),
            $employee->date_of_birth?->format('Y-m-d'),
            $employee->date_of_birth?->age,
            $employee->nationality,
            $employee->ethnicity,
            $employee->religion,
            ucfirst($employee->marital_status ?? ''),
            $employee->personal_email,
            $employee->company_email,
            $employee->primary_phone,
            $employee->secondary_phone,
            $employee->current_address,
            $employee->province,
            $employee->district,
            $employee->commune,
            $employee->village,
            $employee->company?->name,
            $employee->office?->name,
            $employee->department?->name,
            $employee->position?->name,
            $employee->job_title,
            $employee->employmentType?->name,
            $employee->employmentStatus?->name,
            $employee->hire_date?->format('Y-m-d'),
            $employee->contract_start_date?->format('Y-m-d'),
            $employee->contract_end_date?->format('Y-m-d'),
            $employee->probation_end_date?->format('Y-m-d'),
            $employee->supervisor?->full_name,
            $employee->salary !== null ? number_format((float) $employee->salary, 2) : null,
            $employee->payment_method,
            $employee->bank_name,
            $employee->bank_account_number,
            $employee->national_id,
            $employee->passport_number,
            $employee->tax_id,
            $employee->resignation_date?->format('Y-m-d'),
            $employee->termination_date?->format('Y-m-d'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4338CA']],
                'alignment' => ['vertical' => 'center'],
            ],
        ];
    }

    public function title(): string
    {
        return 'Employees';
    }
}
