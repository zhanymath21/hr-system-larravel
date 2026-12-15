<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class EmployeeChildSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::orderBy('id')->get();

        foreach ($employees as $i => $emp) {
            $this->seedEducations($emp, $i);
            $this->seedWorkExperiences($emp, $i);
            $this->seedEmergencyContact($emp, $i);
            $this->seedDependents($emp, $i);
        }

        $this->command?->info(
            'Employee children seeded: ' .
                \App\Models\EmployeeEducation::count() . ' educations, ' .
                \App\Models\EmployeeWorkExperience::count() . ' experiences, ' .
                \App\Models\EmployeeEmergencyContact::count() . ' emergency contacts, ' .
                \App\Models\EmployeeDependent::count() . ' dependents'
        );
    }

    private function seedEducations(Employee $emp, int $i): void
    {
        $emp->educations()->firstOrCreate(
            ['education_level' => 'Primary School', 'school_name' => 'Kampong Cham Primary School'],
            [
                'start_year' => 1998 + ($i % 3),
                'graduation_year' => 2004 + ($i % 3),
                'status' => 'graduated'
            ]
        );
        // High school (all)
        $emp->educations()->firstOrCreate(
            ['education_level' => 'High School', 'school_name' => 'Kampong Cham High School'],
            [
                'start_year' => 2004 + ($i % 3),
                'graduation_year' => 2010 + ($i % 3),
                'status' => 'graduated'
            ]
        );

        // University for most (i % 3 != 2), otherwise Associate degree
        if ($i % 3 !== 2) {
            $emp->educations()->firstOrCreate(
                ['education_level' => 'Bachelor Degree', 'school_name' => 'Royal University of Phnom Penh'],
                [
                    'faculty'         => $this->facultyFor($emp),
                    'major'           => $this->majorFor($emp),
                    'degree'          => 'Bachelor of ' . $this->majorFor($emp),
                    'country'         => 'Cambodia',
                    'start_year'      => 2005 + ($i % 6),
                    'graduation_year' => 2009 + ($i % 6),
                    'status'          => 'graduated',
                ]
            );
        } else {
            $emp->educations()->firstOrCreate(
                ['education_level' => 'Associate Degree', 'school_name' => 'National Polytechnic Institute'],
                [
                    'major'           => 'Technical Studies',
                    'degree'          => 'Associate Degree',
                    'country'         => 'Cambodia',
                    'graduation_year' => 2010 + ($i % 6),
                    'status'          => 'graduated',
                ]
            );
        }

        // Managers: Master's degree
        if ($emp->job_title && str_contains($emp->job_title, 'Manager')) {
            $emp->educations()->firstOrCreate(
                ['education_level' => "Master's Degree", 'school_name' => 'Norton University'],
                [
                    'faculty'         => 'Business',
                    'major'           => 'Business Administration',
                    'degree'          => 'MBA',
                    'country'         => 'Cambodia',
                    'graduation_year' => 2015,
                    'status'          => 'graduated',
                ]
            );
        }
    }

    private function facultyFor(Employee $emp): string
    {
        return match (true) {
            str_contains($emp->job_title ?? '', 'HR')       => 'Human Sciences',
            str_contains($emp->job_title ?? '', 'Finance')  => 'Business',
            str_contains($emp->job_title ?? '', 'Account')  => 'Accounting',
            str_contains($emp->job_title ?? '', 'Sales')    => 'Business',
            str_contains($emp->job_title ?? '', 'Marketing') => 'Business',
            str_contains($emp->job_title ?? '', 'IT')       => 'Computer Science',
            str_contains($emp->job_title ?? '', 'Develop')  => 'Computer Science',
            default => 'Arts and Humanities',
        };
    }

    private function majorFor(Employee $emp): string
    {
        return match (true) {
            str_contains($emp->job_title ?? '', 'HR')       => 'Human Resources',
            str_contains($emp->job_title ?? '', 'Finance')  => 'Finance',
            str_contains($emp->job_title ?? '', 'Account')  => 'Accounting',
            str_contains($emp->job_title ?? '', 'Sales')    => 'Business Management',
            str_contains($emp->job_title ?? '', 'Marketing') => 'Marketing',
            str_contains($emp->job_title ?? '', 'IT')       => 'Information Technology',
            str_contains($emp->job_title ?? '', 'Develop')  => 'Software Engineering',
            default => 'General Studies',
        };
    }

    private function seedWorkExperiences(Employee $emp, int $i): void
    {
        // Everyone with >0 years gets one prior role
        if ($emp->hire_date && $emp->hire_date->diffInYears(now()) >= 1) {
            $prevStart = $emp->hire_date->copy()->subYears(2);
            $prevEnd   = $emp->hire_date->copy()->subDays(10);

            $emp->workExperiences()->firstOrCreate(
                ['company_name' => 'Previous Employer Co.'],
                [
                    'industry'           => 'General Business',
                    'position'           => 'Senior ' . ($emp->position?->name ?? 'Staff'),
                    'department'         => $emp->department?->name,
                    'employment_type'    => 'Full-time',
                    'start_date'         => $prevStart->toDateString(),
                    'end_date'           => $prevEnd->toDateString(),
                    'last_salary'        => max(150, (float) $emp->salary - 100),
                    'reason_for_leaving' => 'Career advancement',
                    'supervisor_name'    => 'Mr. Previous Supervisor',
                    'supervisor_contact' => '+855 12 000 001',
                    'job_description'    => 'Handled day-to-day responsibilities as ' . ($emp->position?->name ?? 'staff member') . '.',
                ]
            );
        }

        // Senior employees with >=5 years get a second prior role
        if ($emp->hire_date && $emp->hire_date->diffInYears(now()) >= 5) {
            $emp->workExperiences()->firstOrCreate(
                ['company_name' => 'First Career Ltd.'],
                [
                    'industry'           => 'General Business',
                    'position'           => 'Junior ' . ($emp->position?->name ?? 'Staff'),
                    'employment_type'    => 'Full-time',
                    'start_date'         => $emp->hire_date->copy()->subYears(5)->toDateString(),
                    'end_date'           => $emp->hire_date->copy()->subYears(2)->toDateString(),
                    'last_salary'        => max(120, (float) $emp->salary - 300),
                    'reason_for_leaving' => 'Better opportunity',
                ]
            );
        }
    }

    private function seedEmergencyContact(Employee $emp, int $i): void
    {
        $emp->emergencyContacts()->firstOrCreate(
            ['contact_name' => 'Family Contact of ' . $emp->first_name],
            [
                'relationship'    => $emp->marital_status === 'married' ? 'Spouse' : 'Parent',
                'phone_number'    => '+855' . rand(10, 99) . ' ' . rand(100, 999) . ' ' . rand(100, 999),
                'secondary_phone' => null,
                'email'           => null,
                'address'         => $emp->permanent_address,
                'is_primary'      => true,
                'remarks'         => null,
            ]
        );
    }

    private function seedDependents(Employee $emp, int $i): void
    {
        if ($emp->marital_status !== 'married') return;

        // Spouse
        $emp->dependents()->firstOrCreate(
            ['dependent_name' => 'Spouse of ' . $emp->first_name],
            [
                'relationship'             => 'spouse',
                'gender'                   => $emp->gender === 'male' ? 'female' : 'male',
                'date_of_birth'            => $emp->date_of_birth?->copy()->addYears(2)->toDateString(),
                'occupation'               => 'Housewife/Househusband',
                'is_financially_dependent' => true,
            ]
        );

        // 1 child
        $emp->dependents()->firstOrCreate(
            ['dependent_name' => 'Child 1 of ' . $emp->first_name],
            [
                'relationship'             => $i % 2 === 0 ? 'son' : 'daughter',
                'gender'                   => $i % 2 === 0 ? 'male' : 'female',
                'date_of_birth'            => $emp->date_of_birth?->copy()->addYears(25)->toDateString(),
                'is_financially_dependent' => true,
            ]
        );

        // Second child for some
        if ($i % 3 === 0) {
            $emp->dependents()->firstOrCreate(
                ['dependent_name' => 'Child 2 of ' . $emp->first_name],
                [
                    'relationship'             => $i % 2 === 0 ? 'daughter' : 'son',
                    'gender'                   => $i % 2 === 0 ? 'female' : 'male',
                    'date_of_birth'            => $emp->date_of_birth?->copy()->addYears(29)->toDateString(),
                    'is_financially_dependent' => true,
                ]
            );
        }
    }
}
