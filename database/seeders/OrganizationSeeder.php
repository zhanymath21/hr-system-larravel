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
        /* ---------- Companies ---------- */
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
            ['company_id' => $company->id,    'name' => 'DT HQ',  'code' => 'DT-HQ', 'type' => 'head_office', 'province' => 'DT'],
            ['company_id' => $company->id,    'name' => 'Div 1',  'code' => 'Div-1', 'type' => 'branch',      'province' => 'Div 1'],
            ['company_id' => $company->id,    'name' => 'Div 2',  'code' => 'Div-2', 'type' => 'branch',      'province' => 'Div 2'],
            ['company_id' => $plantation->id, 'name' => 'Div 3',  'code' => 'Div-3', 'type' => 'plantation',  'province' => 'Div 3'],
            ['company_id' => $plantation->id, 'name' => 'Div 4',  'code' => 'Div-4', 'type' => 'plantation',  'province' => 'Div 4'],
            ['company_id' => $plantation->id, 'name' => 'Div 5',  'code' => 'Div-5', 'type' => 'plantation',  'province' => 'Div 5'],
            ['company_id' => $plantation->id, 'name' => 'Div 6',  'code' => 'Div-6', 'type' => 'plantation',  'province' => 'Div 6'],
        ];
        foreach ($offices as $o) {
            Office::firstOrCreate(
                ['company_id' => $o['company_id'], 'code' => $o['code']],
                $o
            );
        }

        /* ---------- Departments (per company) ----------
         | Format: [name, code, parent_code|null]
         | Parent harus muncul SEBELUM child-nya.
         */
        $deptTree = [
            'HQ' => [
                ['Human Resources',        'HR',      null],
                ['Finance & Accounting',   'FIN',     null],
                ['Information Technology', 'IT',      null],
                ['Technical',              'TEC',     null],
            ],
            'PLT' => [
                ['Plantation Operations',  'PLT-OPS', null],
                ['Plantation',             'PLT-PLA', 'PLT-OPS'],
                ['Technical',              'PLT-TEC', 'PLT-OPS'],
                ['Processing',             'PLT-PRO', 'PLT-OPS'],
                ['Maintenance',            'PLT-MNT', 'PLT-OPS'],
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
            ['G1', 1, 'Staff',          200,   500],
            ['G2', 2, 'Senior Staff',   500,   900],
            ['G3', 3, 'Supervisor',     900,  1500],
            ['G4', 4, 'Manager',       1500,  2500],
            ['G5', 5, 'Senior Manager', 2500,  4000],
            ['G6', 6, 'Director',      4000,  8000],
            ['G7', 7, 'Executive',     8000, 20000],
        ];
        $gradeIndex = [];
        foreach ($grades as [$code, $level, $name, $min, $max]) {
            $g = JobGrade::firstOrCreate(['code' => $code], [
                'name'       => $name,
                'level'      => $level,
                'min_salary' => $min,
                'max_salary' => $max,
                'is_active'  => true,
            ]);
            $gradeIndex[$code] = $g->id;
        }

        /* ---------- Positions ----------
         | Format: [companyCode, deptCode, name, posCode, gradeCode]
         */
        $positions = [
            /* ── HQ · Human Resources ── */
            ['HQ', 'HR', 'HR Manager',               'HR-MGR',      'G4'],
            ['HQ', 'HR', 'HR Clerk',                 'HR-CLK',      'G2'],
            ['HQ', 'HR', 'HR Assistant',             'HR-ASST',     'G1'],
            ['HQ', 'HR', 'Purchaser Manager',        'PUR-MGR',     'G4'],
            ['HQ', 'HR', 'Purchaser Assistant Officer', 'PUR-ASST', 'G2'],

            /* ── HQ · Finance & Accounting ── */
            ['HQ', 'FIN', 'Finance Manager',         'FIN-MGR',     'G4'],
            ['HQ', 'FIN', 'Accounting Clerk',        'ACC-CLK',     'G2'],

            /* ── HQ · Information Technology ── */
            ['HQ', 'IT', 'IT Manager',               'IT-MGR',      'G4'],
            ['HQ', 'IT', 'IT Officer',               'IT-OFF',      'G2'],

            /* ── HQ · Technical ── */
            ['HQ', 'TEC', 'Stock Keeper',            'TEC-STK',     'G1'],
            ['HQ', 'TEC', 'GIS Officer',             'TEC-GIS',     'G2'],

            /* ── PLT · Plantation ── */
            ['PLT', 'PLT-PLA', 'Plantation Clerk',     'PLT-CLK',    'G1'],
            ['PLT', 'PLT-PLA', 'Assistant Manager',    'PLT-AMGR',   'G3'],
            ['PLT', 'PLT-PLA', 'Assistant',            'PLT-ASST',   'G2'],
            ['PLT', 'PLT-PLA', 'Supervisor',           'PLT-SUP',    'G3'],
            ['PLT', 'PLT-PLA', 'Mando',                'PLT-MND',    'G1'],
            ['PLT', 'PLT-PLA', 'Field Tracker',        'PLT-TRK',    'G1'],
            ['PLT', 'PLT-PLA', 'Taper',                'PLT-TAP',    'G1'],
            ['PLT', 'PLT-PLA', 'General Worker',       'PLT-GW',     'G1'],
            ['PLT', 'PLT-PLA', 'Fire Crew',            'PLT-FIRE',   'G1'],

            /* ── PLT · Technical ── */
            ['PLT', 'PLT-TEC', 'Stock Keeper',         'PLT-TEC-STK', 'G1'],
            ['PLT', 'PLT-TEC', 'GIS Officer',          'PLT-TEC-GIS', 'G2'],

            /* ── PLT · Processing ── */
            ['PLT', 'PLT-PRO', 'Processing Supervisor', 'PLT-PRO-SUP', 'G3'],
            ['PLT', 'PLT-PRO', 'Process Worker',        'PLT-PRO-W',   'G1'],

            /* ── PLT · Maintenance ── */
            ['PLT', 'PLT-MNT', 'Maintenance Supervisor', 'PLT-MNT-SUP', 'G3'],
            ['PLT', 'PLT-MNT', 'Maintenance Technician', 'PLT-MNT-TEC', 'G1'],
        ];

        foreach ($positions as [$coCode, $deptCode, $name, $posCode, $gradeCode]) {
            if (!isset($deptIndex[$coCode][$deptCode])) {
                $this->command?->warn("⚠ Skipped position {$name}: department {$coCode}/{$deptCode} not found");
                continue;
            }
            Position::firstOrCreate(
                [
                    'department_id' => $deptIndex[$coCode][$deptCode],
                    'code'          => $posCode,
                ],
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
