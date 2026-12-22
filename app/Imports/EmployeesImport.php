<?php

namespace App\Imports;

use App\Models\Employee;
use App\Services\ActivityLogger;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class EmployeesImport implements ToCollection, WithHeadingRow, WithChunkReading, SkipsEmptyRows
{
    /** @var array<int, array{row:int, errors:string[], data:array}> */
    public array $errors = [];

    /** @var array<int, string> */
    public array $created = [];

    public int $totalRows = 0;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $this->totalRows++;
            $rowNumber = $index + 2; // +1 heading +1 zero-index

            $data = [
                'employee_id'              => trim((string) ($row['employee_id'] ?? '')),
                'first_name'               => trim((string) ($row['first_name'] ?? '')),
                'middle_name'              => $this->nullable($row['middle_name'] ?? null),
                'last_name'                => trim((string) ($row['last_name'] ?? '')),
                'khmer_name'               => $this->nullable($row['khmer_name'] ?? null),
                'gender'                   => $this->nullable($row['gender'] ?? null),
                'date_of_birth'            => $this->parseDate($row['date_of_birth'] ?? null),
                'place_of_birth'           => $this->nullable($row['place_of_birth'] ?? null),
                'nationality'              => $this->nullable($row['nationality'] ?? null),
                'ethnicity'                => $this->nullable($row['ethnicity'] ?? null),
                'religion'                 => $this->nullable($row['religion'] ?? null),
                'marital_status'           => $this->nullable($row['marital_status'] ?? null),
                'national_id'              => $this->nullable($row['national_id'] ?? null),
                'passport_number'          => $this->nullable($row['passport_number'] ?? null),
                'tax_id'                   => $this->nullable($row['tax_id'] ?? null),
                'personal_email'           => $this->nullable($row['personal_email'] ?? null),
                'company_email'            => $this->nullable($row['company_email'] ?? null),
                'primary_phone'            => $this->nullable($row['primary_phone'] ?? null),
                'secondary_phone'          => $this->nullable($row['secondary_phone'] ?? null),
                'house_number'             => $this->nullable($row['house_number'] ?? null),
                'group_name'               => $this->nullable($row['group_name'] ?? null),
                'village'                  => $this->nullable($row['village'] ?? null),
                'commune'                  => $this->nullable($row['commune'] ?? null),
                'district'                 => $this->nullable($row['district'] ?? null),
                'province'                 => $this->nullable($row['province'] ?? null),
                'country'                  => $this->nullable($row['country'] ?? 'Cambodia'),
                'current_address'          => $this->nullable($row['current_address'] ?? null),
                'permanent_address'        => $this->nullable($row['permanent_address'] ?? null),
                'job_title'                => $this->nullable($row['job_title'] ?? null),
                'department_id'            => $this->resolveLookup($row['department_code'] ?? null, \App\Models\Department::class, 'code'),
                'position_id'              => $this->resolveLookup($row['position_code'] ?? null, \App\Models\Position::class, 'code'),
                'company_id'               => $this->resolveLookup($row['company_code'] ?? null, \App\Models\Company::class, 'code'),
                'office_id'                => $this->resolveLookup($row['office_code'] ?? null, \App\Models\Office::class, 'code'),
                'employment_type_id'       => $this->resolveLookup($row['employment_type_code'] ?? null, \App\Models\EmploymentType::class, 'code'),
                'employment_status_id'     => $this->resolveLookup($row['employment_status_code'] ?? null, \App\Models\EmploymentStatus::class, 'code'),
                'hire_date'                => $this->parseDate($row['hire_date'] ?? null),
                'contract_start_date'      => $this->parseDate($row['contract_start_date'] ?? null),
                'contract_end_date'        => $this->parseDate($row['contract_end_date'] ?? null),
                'probation_start_date'     => $this->parseDate($row['probation_start_date'] ?? null),
                'probation_end_date'       => $this->parseDate($row['probation_end_date'] ?? null),
                'salary'                   => is_numeric($row['salary'] ?? null) ? (float) $row['salary'] : null,
                'payment_method'           => $this->nullable($row['payment_method'] ?? null),
                'bank_name'                => $this->nullable($row['bank_name'] ?? null),
                'bank_account_number'      => $this->nullable($row['bank_account_number'] ?? null),
                'native_language'          => $this->nullable($row['native_language'] ?? null),
                'foreign_language'         => $this->nullable($row['foreign_language'] ?? null),
                'primary_school_years'     => $this->nullable($row['primary_school_years'] ?? null),
                'secondary_school_years'   => $this->nullable($row['secondary_school_years'] ?? null),
                'high_school_years'        => $this->nullable($row['high_school_years'] ?? null),
                'guarantor_name'           => $this->nullable($row['guarantor_name'] ?? null),
                'guarantor_phone'          => $this->nullable($row['guarantor_phone'] ?? null),
            ];

            $errors = $this->validateRow($data, $rowNumber);

            if (!empty($errors)) {
                $this->errors[] = [
                    'row'    => $rowNumber,
                    'errors' => $errors,
                    'data'   => $data,
                ];
                continue;
            }

            $this->created[] = $data['employee_id'];
        }

        // Only persist if there are no validation errors at all
        if (empty($this->errors)) {
            DB::transaction(function () use ($rows) {
                foreach ($rows as $row) {
                    $this->persistRow($row);
                }
            });
        }
    }

    public function chunkSize(): int
    {
        return 500;
    }

    /* ───────────────────────── helpers ───────────────────────── */

    private function persistRow(Collection $row): void
    {
        $data = [
            'employee_id'              => trim((string) $row['employee_id']),
            'first_name'               => trim((string) $row['first_name']),
            'middle_name'              => $this->nullable($row['middle_name'] ?? null),
            'last_name'                => trim((string) $row['last_name']),
            'khmer_name'               => $this->nullable($row['khmer_name'] ?? null),
            'gender'                   => $this->nullable($row['gender'] ?? null),
            'date_of_birth'            => $this->parseDate($row['date_of_birth'] ?? null),
            'place_of_birth'           => $this->nullable($row['place_of_birth'] ?? null),
            'nationality'              => $this->nullable($row['nationality'] ?? null),
            'ethnicity'                => $this->nullable($row['ethnicity'] ?? null),
            'religion'                 => $this->nullable($row['religion'] ?? null),
            'marital_status'           => $this->nullable($row['marital_status'] ?? null),
            'national_id'              => $this->nullable($row['national_id'] ?? null),
            'passport_number'          => $this->nullable($row['passport_number'] ?? null),
            'tax_id'                   => $this->nullable($row['tax_id'] ?? null),
            'personal_email'           => $this->nullable($row['personal_email'] ?? null),
            'company_email'            => $this->nullable($row['company_email'] ?? null),
            'primary_phone'            => $this->nullable($row['primary_phone'] ?? null),
            'secondary_phone'          => $this->nullable($row['secondary_phone'] ?? null),
            'house_number'             => $this->nullable($row['house_number'] ?? null),
            'group_name'               => $this->nullable($row['group_name'] ?? null),
            'village'                  => $this->nullable($row['village'] ?? null),
            'commune'                  => $this->nullable($row['commune'] ?? null),
            'district'                 => $this->nullable($row['district'] ?? null),
            'province'                 => $this->nullable($row['province'] ?? null),
            'country'                  => $this->nullable($row['country'] ?? 'Cambodia'),
            'current_address'          => $this->nullable($row['current_address'] ?? null),
            'permanent_address'        => $this->nullable($row['permanent_address'] ?? null),
            'job_title'                => $this->nullable($row['job_title'] ?? null),
            'department_id'            => $this->resolveLookup($row['department_code'] ?? null, \App\Models\Department::class, 'code'),
            'position_id'              => $this->resolveLookup($row['position_code'] ?? null, \App\Models\Position::class, 'code'),
            'company_id'               => $this->resolveLookup($row['company_code'] ?? null, \App\Models\Company::class, 'code'),
            'office_id'                => $this->resolveLookup($row['office_code'] ?? null, \App\Models\Office::class, 'code'),
            'employment_type_id'       => $this->resolveLookup($row['employment_type_code'] ?? null, \App\Models\EmploymentType::class, 'code'),
            'employment_status_id'     => $this->resolveLookup($row['employment_status_code'] ?? null, \App\Models\EmploymentStatus::class, 'code'),
            'hire_date'                => $this->parseDate($row['hire_date'] ?? null),
            'contract_start_date'      => $this->parseDate($row['contract_start_date'] ?? null),
            'contract_end_date'        => $this->parseDate($row['contract_end_date'] ?? null),
            'probation_start_date'     => $this->parseDate($row['probation_start_date'] ?? null),
            'probation_end_date'       => $this->parseDate($row['probation_end_date'] ?? null),
            'salary'                   => is_numeric($row['salary'] ?? null) ? (float) $row['salary'] : null,
            'payment_method'           => $this->nullable($row['payment_method'] ?? null),
            'bank_name'                => $this->nullable($row['bank_name'] ?? null),
            'bank_account_number'      => $this->nullable($row['bank_account_number'] ?? null),
            'native_language'          => $this->nullable($row['native_language'] ?? null),
            'foreign_language'         => $this->nullable($row['foreign_language'] ?? null),
            'primary_school_years'     => $this->nullable($row['primary_school_years'] ?? null),
            'secondary_school_years'   => $this->nullable($row['secondary_school_years'] ?? null),
            'high_school_years'        => $this->nullable($row['high_school_years'] ?? null),
            'guarantor_name'           => $this->nullable($row['guarantor_name'] ?? null),
            'guarantor_phone'          => $this->nullable($row['guarantor_phone'] ?? null),
            'created_by'               => auth()->id(),
            'updated_by'               => auth()->id(),
        ];

        $employee = Employee::create($data);

        ActivityLogger::log(
            'employee.imported',
            'employees',
            $employee->id,
            "Imported employee {$employee->employee_id}"
        );
    }

    private function validateRow(array $data, int $rowNumber): array
    {
        $errors = [];

        if (empty($data['employee_id'])) {
            $errors[] = 'employee_id is required';
        } elseif (Employee::where('employee_id', $data['employee_id'])->exists()) {
            $errors[] = "employee_id '{$data['employee_id']}' already exists";
        }

        if (empty($data['first_name'])) $errors[] = 'first_name is required';
        if (empty($data['last_name']))  $errors[] = 'last_name is required';

        if ($data['gender'] && !in_array($data['gender'], ['male', 'female', 'other'], true)) {
            $errors[] = "gender must be male/female/other";
        }

        if ($data['marital_status'] && !in_array($data['marital_status'], ['single', 'married', 'divorced', 'widowed', 'other'], true)) {
            $errors[] = "marital_status must be single/married/divorced/widowed/other";
        }

        if ($data['personal_email'] && !filter_var($data['personal_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'personal_email is invalid';
        }
        if ($data['company_email'] && !filter_var($data['company_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'company_email is invalid';
        }

        return $errors;
    }

    private function nullable($value): ?string
    {
        if ($value === null) return null;
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }

    private function parseDate($value): ?string
    {
        if (empty($value)) return null;
        try {
            if (is_numeric($value)) {
                // Excel serial date
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('Y-m-d');
            }
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Resolve a lookup "code" to its ID. Returns null if not found.
     */
    private function resolveLookup($code, string $model, string $column = 'code'): ?int
    {
        $code = trim((string) $code);
        if ($code === '') return null;

        return $model::where($column, $code)->value('id');
    }
}
