<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CandidateConversionService
{
    /**
     * @param  array $employeeData  Additional/edited employee fields (employee_id is required)
     */
    public function convert(Candidate $candidate, array $employeeData): Employee
    {
        if ($candidate->converted_employee_id) {
            throw ValidationException::withMessages([
                'candidate' => 'This candidate has already been converted to an employee.',
            ]);
        }

        return DB::transaction(function () use ($candidate, $employeeData) {
            $employee = Employee::create(array_merge([
                'first_name'   => $this->firstName($candidate->full_name),
                'last_name'    => $this->lastName($candidate->full_name),
                'full_name'    => $candidate->full_name,
                'khmer_name'   => $candidate->khmer_name,
                'gender'       => $candidate->gender,
                'date_of_birth' => $candidate->date_of_birth,
                'nationality'  => $candidate->nationality,
                'personal_email' => $candidate->email,
                'primary_phone'  => $candidate->phone_number,
                'current_address' => $candidate->current_address,
                'province'       => $candidate->province,
                'department_id'  => $candidate->department_id,
                'job_title'      => $candidate->position_applied,
                'hire_date'      => now()->toDateString(),
            ], $employeeData));

            // copy educations
            foreach ($candidate->educations as $edu) {
                $employee->educations()->create([
                    'education_level' => $edu->education_level,
                    'school_name'     => $edu->institution,
                    'major'           => $edu->major,
                    'degree'          => $edu->degree,
                    'graduation_year' => $edu->graduation_year,
                    'status'          => 'graduated',
                ]);
            }

            // copy work experiences
            foreach ($candidate->workExperiences as $exp) {
                $employee->workExperiences()->create([
                    'company_name'       => $exp->company_name,
                    'position'           => $exp->position,
                    'start_date'         => $exp->start_date,
                    'end_date'           => $exp->end_date,
                    'job_description'    => $exp->job_description,
                    'reason_for_leaving' => $exp->reason_for_leaving,
                ]);
            }

            $candidate->update([
                'status'                => 'hired',
                'converted_employee_id' => $employee->id,
                'converted_at'          => now(),
            ]);

            $candidate->statusHistories()->create([
                'from_status' => $candidate->getOriginal('status') ?: $candidate->status,
                'to_status'   => 'hired',
                'notes'       => 'Converted to employee #' . $employee->employee_id,
                'changed_by'  => auth()->id(),
            ]);

            return $employee;
        });
    }

    private function firstName(string $fullName): string
    {
        return explode(' ', trim($fullName))[0] ?? $fullName;
    }

    private function lastName(string $fullName): string
    {
        $parts = preg_split('/\s+/', trim($fullName));
        return count($parts) > 1 ? end($parts) : $fullName;
    }
}
