<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Department;
use App\Models\JobGrade;
use App\Models\Office;
use App\Models\Position;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::firstOrCreate(
            ['code' => 'HQ'],
            [
                'name'      => 'Head Office',
                'phone'     => '+855 12 345 678',
                'email'     => 'info@company.test',
                'address'   => 'Phnom Penh, Cambodia',
                'is_active' => true,
            ]
        );

        // Additional company
        $plantation = Company::firstOrCreate(
            ['code' => 'PLT'],
            [
                'name'      => 'Plantation Co.',
                'phone'     => '+855 12 987 654',
                'email'     => 'plantation@company.test',
                'address'   => 'Mondulkiri, Cambodia',
                'is_active' => true,
            ]
        );

        /* ---------- Offices ---------- */
        $offices = [
            ['company_id' => $company->id,    'name' => 'Phnom Penh HQ',        'code' => 'PNP-HQ',  'type' => 'head_office', 'province' => 'Phnom Penh'],
            ['company_id' => $company->id,    'name' => 'Siem Reap Branch',     'code' => 'SR-BR',   'type' => 'branch',      'province' => 'Siem Reap'],
            ['company_id' => $company->id,    'name' => 'Battambang Branch',    'code' => 'BB-BR',   'type' => 'branch',      'province' => 'Battambang'],
            ['company_id' => $plantation->id, 'name' => 'Mondulkiri Plantation', 'code' => 'MDK-PLT', 'type' => 'plantation',  'province' => 'Mondulkiri'],
        ];
        foreach ($offices as $o) {
            Office::firstOrCreate(['company_id' => $o['company_id'], 'code' => $o['code']], $o);
        }

        /* ---------- Departments (per company) ---------- */
        $deptTree = [
            // company_code => [ [name, code, parent_code|null], ... ]
            'HQ' => [
                ['Human Resources', 'HR', null],
                ['Finance & Accounting', 'FIN', null],
                ['Sales & Marketing', 'SAL', null],
                ['Operations', 'OPS', null],
                ['Information Technology', 'IT', null],
                ['Administration', 'ADM', null],
                ['Recruitment', 'REC', 'HR'],
                ['Payroll', 'PAY', 'HR'],
                ['Logistics', 'LOG', 'OPS'],
            ],
            'PLT' => [
                ['Plantation Operations', 'PLT-OPS', null],
                ['Harvesting', 'PLT-HAR', 'PLT-OPS'],
                ['Processing', 'PLT-PRO', 'PLT-OPS'],
                ['Maintenance', 'PLT-MNT', 'PLT-OPS'],
            ],
        ];

        $deptIndex = []; // [companyCode][deptCode] => id
        foreach ([$company, $plantation] as $co) {
            $code = $co->code;
            foreach ($deptTree[$code] as [$name, $deptCode, $parentCode]) {
                $parentId = $parentCode ? ($deptIndex[$code][$parentCode] ?? null) : null;
                $dept = Department::firstOrCreate(
                    ['company_id' => $co->id, 'code' => $deptCode],
                    [
                        'name'      => $name,
                        'parent_id' => $parentId,
                        'is_active' => true,
                    ]
                );
                $deptIndex[$code][$deptCode] = $dept->id;
            }
        }

        /* ---------- Job Grades ---------- */
        $grades = [
            ['G1', 1, 'Staff',              200,   500],
            ['G2', 2, 'Senior Staff',       500,   900],
            ['G3', 3, 'Supervisor',         900,  1500],
            ['G4', 4, 'Manager',           1500,  2500],
            ['G5', 5, 'Senior Manager',    2500,  4000],
            ['G6', 6, 'Director',          4000,  8000],
            ['G7', 7, 'Executive',         8000, 20000],
        ];
        $gradeIndex = [];
        foreach ($grades as [$code, $level, $name, $min, $max]) {
            $g = JobGrade::firstOrCreate(['code' => $code], [
                'name' => $name,
                'level' => $level,
                'min_salary' => $min,
                'max_salary' => $max,
                'is_active'  => true,
            ]);
            $gradeIndex[$code] = $g->id;
        }

        /* ---------- Positions ---------- */
        $positions = [
            // HQ departments
            ['HQ', 'HR',  'HR Manager',              'HR-MGR',    'G4'],
            ['HQ', 'HR',  'HR Officer',              'HR-OFF',    'G2'],
            ['HQ', 'HR',  'Recruitment Officer',     'REC-OFF',   'G2'],
            ['HQ', 'FIN', 'Finance Manager',         'FIN-MGR',   'G4'],
            ['HQ', 'FIN', 'Accountant',              'ACC',       'G2'],
            ['HQ', 'SAL', 'Sales Manager',           'SAL-MGR',   'G4'],
            ['HQ', 'SAL', 'Sales Executive',         'SAL-EXE',   'G2'],
            ['HQ', 'SAL', 'Marketing Officer',       'MKT-OFF',   'G2'],
            ['HQ', 'OPS', 'Operations Manager',      'OPS-MGR',   'G4'],
            ['HQ', 'OPS', 'Logistics Officer',       'LOG-OFF',   'G2'],
            ['HQ', 'IT',  'IT Manager',              'IT-MGR',    'G4'],
            ['HQ', 'IT',  'Software Developer',      'DEV',       'G3'],
            ['HQ', 'IT',  'System Administrator',    'SYS-ADM',   'G2'],
            ['HQ', 'ADM', 'Administrative Assistant', 'ADM-ASST',  'G1'],
            ['HQ', 'ADM', 'Receptionist',            'ADM-REC',   'G1'],
            // PLT departments
            ['PLT', 'PLT-OPS', 'Plantation Manager',   'PLT-MGR',   'G4'],
            ['PLT', 'PLT-HAR', 'Harvesting Supervisor', 'PLT-HAR-SUP', 'G3'],
            ['PLT', 'PLT-HAR', 'Harvester',            'PLT-HAR',   'G1'],
            ['PLT', 'PLT-PRO', 'Processing Supervisor', 'PLT-PRO-SUP', 'G3'],
            ['PLT', 'PLT-PRO', 'Process Worker',       'PLT-PRO-W', 'G1'],
            ['PLT', 'PLT-MNT', 'Maintenance Supervisor', 'PLT-MNT-SUP', 'G3'],
            ['PLT', 'PLT-MNT', 'Maintenance Technician', 'PLT-MNT-T', 'G1'],
        ];
        foreach ($positions as [$coCode, $deptCode, $name, $posCode, $gradeCode]) {
            Position::firstOrCreate(
                ['department_id' => $deptIndex[$coCode][$deptCode], 'code' => $posCode],
                [
                    'name'         => $name,
                    'job_grade_id' => $gradeIndex[$gradeCode],
                    'is_active'    => true,
                ]
            );
        }

        $this->command?->info('Organization seeded: ' . Office::count() . ' offices, ' .
            Department::count() . ' departments, ' . Position::count() . ' positions');
    }
}
