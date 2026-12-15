<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmploymentStatus;
use App\Models\EmploymentType;
use App\Models\Office;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $hq    = Company::where('code', 'HQ')->first();
        $plt   = Company::where('code', 'PLT')->first();
        $admin = User::where('email', 'admin@hrms.test')->first();

        $statusActive    = EmploymentStatus::where('code', 'active')->first();
        $statusProbation = EmploymentStatus::where('code', 'probation')->first();
        $statusResigned  = EmploymentStatus::where('code', 'resigned')->first();
        $statusTerm      = EmploymentStatus::where('code', 'terminated')->first();
        $statusInactive  = EmploymentStatus::where('code', 'inactive')->first();

        $typeFull    = EmploymentType::where('code', 'full_time')->first();
        $typePart    = EmploymentType::where('code', 'part_time')->first();
        $typeContract = EmploymentType::where('code', 'contract')->first();
        $typeIntern  = EmploymentType::where('code', 'internship')->first();

        // Helper closures ---------------------------------------------------
        $dept = fn(string $code, Company $co) => Department::where('company_id', $co->id)->where('code', $code)->first();
        $pos  = fn(string $code, Company $co) => Position::whereHas('department', fn($q) => $q->where('company_id', $co->id))
            ->where('code', $code)->first();
        $off  = fn(string $code)              => Office::where('code', $code)->first();

        // Pre-fetch all departments & positions keyed by code to avoid N+1 in seed
        $allDepts = Department::all()->keyBy('code');
        $allPos   = Position::all()->keyBy('code');

        /**
         * Row:
         * [employee_id, first, middle, last, khmer, gender, dob, marital,
         *  company, deptCode, posCode, offCode, statusKey, typeKey,
         *  hire, supervisorIndex|null, salary, dept-specific extras...]
         */
        $rows = [
            // ---- HQ: HR ----
            ['EMP-2023-001', 'Sophal', '', 'Chan', 'សុផល ច័ន្ទ', 'male',   '1985-03-12', 'married',  'HQ', 'HR', 'HR-MGR', 'PNP-HQ', 'active',   'full_time', '2018-01-15', null, 1800],
            ['EMP-2023-002', 'Dara', '', 'Sok',  'តារា សុខ',   'male',   '1992-07-22', 'married',  'HQ', 'HR', 'HR-OFF', 'PNP-HQ', 'active',   'full_time', '2020-05-10', 0,    750],
            ['EMP-2023-003', 'Sokha', '', 'Lim', 'សុខា លីម',  'female', '1995-11-03', 'single',   'HQ', 'HR', 'REC-OFF', 'PNP-HQ', 'active',   'full_time', '2021-02-01', 0,    680],

            // ---- HQ: Finance ----
            ['EMP-2023-004', 'Vibol', '', 'Meas', 'វិបុល មាស', 'male',   '1983-09-19', 'married',  'HQ', 'FIN', 'FIN-MGR', 'PNP-HQ', 'active',   'full_time', '2017-06-05', null, 2100],
            ['EMP-2023-005', 'Sreyneang', '', 'Kim', 'ស្រីនាង គីម', 'female', '1994-04-27', 'single', 'HQ', 'FIN', 'ACC',    'PNP-HQ', 'active',   'full_time', '2020-09-14', 3,    720],
            ['EMP-2023-006', 'Piseth', '', 'Yong', 'ពិសិដ្ឋ យ៉ុង', 'male',  '1996-01-08', 'single',   'HQ', 'FIN', 'ACC',    'PNP-HQ', 'probation', 'full_time', '2024-10-01', 3,    600],

            // ---- HQ: Sales & Marketing ----
            ['EMP-2023-007', 'Bora', '', 'Prak', 'បូរា ប្រាក់', 'male',   '1988-12-01', 'married',  'HQ', 'SAL', 'SAL-MGR', 'PNP-HQ', 'active',   'full_time', '2019-03-20', null, 1950],
            ['EMP-2023-008', 'Chanthy', '', 'Nou', 'ចាន់ធី នូ', 'female', '1993-06-15', 'married',  'HQ', 'SAL', 'SAL-EXE', 'SR-BR', 'active',   'full_time', '2021-04-12', 6,    820],
            ['EMP-2023-009', 'Rithy', '', 'Tuy', 'រិទ្ធី ទុយ', 'male',   '1997-02-14', 'single',   'HQ', 'SAL', 'MKT-OFF', 'PNP-HQ', 'active',   'full_time', '2022-07-01', 6,    700],
            ['EMP-2023-010', 'Kanha', '', 'Seng', 'កញ្ញា សេង', 'female', '1999-10-09', 'single',   'HQ', 'SAL', 'SAL-EXE', 'BB-BR', 'probation', 'full_time', '2024-11-15', 6,    650],

            // ---- HQ: Operations ----
            ['EMP-2023-011', 'Veasna', '', 'Ouk', 'វាសនា អ៊ុក', 'male',  '1986-05-30', 'married',  'HQ', 'OPS', 'OPS-MGR', 'PNP-HQ', 'active',   'full_time', '2018-08-08', null, 2000],
            ['EMP-2023-012', 'Sophea', '', 'Heng', 'សុភា ហេង', 'female', '1994-03-18', 'married',  'HQ', 'OPS', 'LOG-OFF', 'BB-BR', 'active',   'full_time', '2020-10-20', 10,   780],

            // ---- HQ: IT ----
            ['EMP-2023-013', 'Sovisal', '', 'Chum', 'សុវិសាល ជុំ', 'male', '1984-01-25', 'married',  'HQ', 'IT', 'IT-MGR',  'PNP-HQ', 'active',   'full_time', '2017-04-03', null, 2300],
            ['EMP-2023-014', 'Mony', '', 'Kry', 'មុនី គ្រី',  'male',   '1993-11-11', 'single',   'HQ', 'IT', 'DEV',     'PNP-HQ', 'active',   'full_time', '2021-01-11', 12,  1100],
            ['EMP-2023-015', 'Bopha', '', 'Em',  'បុប្ផា ឯម', 'female', '1996-08-07', 'single',   'HQ', 'IT', 'SYS-ADM', 'PNP-HQ', 'active',   'full_time', '2022-03-15', 12,   950],
            ['EMP-2023-016', 'Sokunthea', '', 'Ly', 'សុគន្ធា លី', 'male',  '2001-04-05', 'single',   'HQ', 'IT', 'DEV',     'PNP-HQ', 'probation', 'internship', '2025-01-10', 12,   400],

            // ---- HQ: Administration ----
            ['EMP-2023-017', 'Sopha', '', 'Srun', 'សុផា ស្រុន', 'female', '1995-07-14', 'married',  'HQ', 'ADM', 'ADM-ASST', 'PNP-HQ', 'active',   'full_time', '2020-11-09', null, 620],
            ['EMP-2023-018', 'Lina', '', 'Chhoung', 'លីណា ឈូង', 'female', '1998-09-22', 'single',  'HQ', 'ADM', 'ADM-REC', 'PNP-HQ', 'active',    'full_time', '2022-06-01', 16,   550],

            // ---- HQ: Resigned / Terminated for dashboard variety ----
            ['EMP-2021-019', 'Ratana', '', 'Chey', 'រតនា ជ័យ', 'female', '1990-03-03', 'single',  'HQ', 'FIN', 'ACC',     'PNP-HQ', 'resigned', 'full_time', '2021-01-04', 3,    700],
            ['EMP-2022-020', 'Vichea', '', 'Long', 'វិចិត្រ ឡុង', 'male', '1991-12-12', 'married', 'HQ', 'SAL', 'SAL-EXE', 'PNP-HQ', 'terminated', 'contract', '2022-02-14', 6,    750],
            ['EMP-2022-021', 'Sreyleak', '', 'Bun', 'ស្រីលក្ខ ប៊ុន', 'female', '1992-08-08', 'single', 'HQ', 'ADM', 'ADM-REC', 'PNP-HQ', 'inactive', 'part_time', '2022-09-01', 16,   500],

            // ---- PLT: Plantation ----
            ['EMP-2020-100', 'Sopheak', '', 'Pho', 'សុភ័ក្ត្រ ផូ', 'male',  '1982-06-20', 'married', 'PLT', 'PLT-OPS', 'PLT-MGR', 'MDK-PLT', 'active', 'full_time', '2019-01-02', null, 1900],
            ['EMP-2020-101', 'Sambo', '', 'Rin', 'សំបូរ រិន',  'male',   '1988-10-10', 'married', 'PLT', 'PLT-HAR', 'PLT-HAR-SUP', 'MDK-PLT', 'active', 'full_time', '2019-03-15', 21, 850],
            ['EMP-2020-102', 'Ravy', '', 'Mea',  'រាវី មាស',  'female', '1990-05-05', 'married', 'PLT', 'PLT-HAR', 'PLT-HAR', 'MDK-PLT', 'active', 'full_time', '2020-02-10', 22, 350],
            ['EMP-2020-103', 'Sokhany', '', 'Yim', 'សុខានី យិម', 'female', '1993-12-30', 'married', 'PLT', 'PLT-HAR', 'PLT-HAR', 'MDK-PLT', 'active', 'full_time', '2020-04-04', 22, 340],
            ['EMP-2020-104', 'Chenda', '', 'Ly', 'ចេនដា លី', 'female', '1989-09-09', 'married', 'PLT', 'PLT-HAR', 'PLT-HAR', 'MDK-PLT', 'active', 'full_time', '2020-06-20', 22, 345],
            ['EMP-2020-105', 'Pisey', '', 'Orn', 'ពិសី អ៊ន',  'female', '1991-11-17', 'married', 'PLT', 'PLT-HAR', 'PLT-HAR', 'MDK-PLT', 'active', 'full_time', '2020-09-12', 22, 350],
            ['EMP-2020-106', 'Naren', '', 'Sok', 'ណារិន សុខ', 'male',   '1985-02-02', 'married', 'PLT', 'PLT-PRO', 'PLT-PRO-SUP', 'MDK-PLT', 'active', 'full_time', '2019-08-01', 21, 800],
            ['EMP-2020-107', 'Sokha', '', 'Pich', 'សុខា ពេជ្រ', 'male',   '1992-03-03', 'single', 'PLT', 'PLT-PRO', 'PLT-PRO-W', 'MDK-PLT', 'active', 'full_time', '2020-11-11', 26, 360],
            ['EMP-2020-108', 'Sambath', '', 'Keo', 'សម្បត្តិ កែវ', 'male',  '1990-07-07', 'married', 'PLT', 'PLT-PRO', 'PLT-PRO-W', 'MDK-PLT', 'active', 'full_time', '2021-01-15', 26, 360],
            ['EMP-2020-109', 'Chantha', '', 'Ros', 'ចន្ថា រស់', 'male',   '1987-04-04', 'married', 'PLT', 'PLT-MNT', 'PLT-MNT-SUP', 'MDK-PLT', 'active', 'full_time', '2019-10-05', 21, 820],
            ['EMP-2020-110', 'Visal', '', 'Ngin', 'វិសាល ងិន', 'male',   '1993-05-25', 'single', 'PLT', 'PLT-MNT', 'PLT-MNT-T', 'MDK-PLT', 'probation', 'full_time', '2024-12-01', 29, 380],
        ];

        $employees = []; // index => Employee

        foreach ($rows as $i => $r) {
            [
                $empId,
                $first,
                $mid,
                $last,
                $khmer,
                $gender,
                $dob,
                $marital,
                $companyCode,
                $deptCode,
                $posCode,
                $officeCode,
                $statusKey,
                $typeKey,
                $hireDate,
                $supervisorIndex,
                $salary
            ] = $r;

            $company = $companyCode === 'HQ' ? $hq : $plt;
            $dept    = $allDepts[$deptCode];
            $pos     = $allPos[$posCode];

            $statusMap = [
                'active'     => $statusActive,
                'probation'  => $statusProbation,
                'resigned'   => $statusResigned,
                'terminated' => $statusTerm,
                'inactive'   => $statusInactive,
            ];
            $typeMap = [
                'full_time'  => $typeFull,
                'part_time'  => $typePart,
                'contract'   => $typeContract,
                'internship' => $typeIntern,
            ];

            $supervisor = $supervisorIndex === null ? null : ($employees[$supervisorIndex] ?? null);

            $extra = [];
            if ($statusKey === 'resigned') {
                $extra = [
                    'resignation_date'  => Carbon::parse($hireDate)->addYears(2)->toDateString(),
                    'employment_remarks' => 'Resigned – relocation.',
                ];
            } elseif ($statusKey === 'terminated') {
                $extra = [
                    'termination_date'  => Carbon::parse($hireDate)->addYears(1)->toDateString(),
                    'employment_remarks' => 'Terminated – policy violation.',
                ];
            }

            $employee = Employee::updateOrCreate(
                ['employee_id' => $empId],
                array_merge([
                    'first_name'          => $first,
                    'middle_name'         => $mid ?: null,
                    'last_name'           => $last,
                    'khmer_name'          => $khmer,
                    'gender'              => $gender,
                    'date_of_birth'       => $dob,
                    'place_of_birth'      => $companyCode === 'HQ' ? 'Phnom Penh' : 'Mondulkiri',
                    'nationality'         => 'Cambodian',
                    'ethnicity'           => 'Khmer',          // ← tambah
                    'religion'            => 'Buddhism',       // ← tambah
                    'marital_status'      => $marital,
                    'national_id'         => sprintf('KH%09d', 100000000 + $i * 137),
                    'passport_number'     => null,
                    'tax_id'              => sprintf('TIN%06d', 500000 + $i * 7),
                    'personal_email'      => strtolower($first . '.' . $last) . '@gmail.com',
                    'company_email'       => strtolower($first . '.' . $last) . '@company.test',
                    'primary_phone'       => '+855' . rand(10, 99) . ' ' . rand(100, 999) . ' ' . rand(100, 999),
                    'secondary_phone'     => null,
                    'current_address'     => 'Phnom Penh',
                    'permanent_address'   => 'Kampong Cham',
                    'province'            => $companyCode === 'HQ' ? 'Phnom Penh' : 'Mondulkiri',
                    'district'            => 'Daun Penh',
                    'commune'             => 'Wat Phnom',
                    'village'             => 'Village 1',
                    'country'             => 'Cambodia',
                    'company_id'          => $company->id,
                    'office_id'           => $off($officeCode)?->id,
                    'department_id'       => $dept->id,
                    'position_id'         => $pos->id,
                    'job_title'           => $pos->name,
                    'employment_type_id'  => $typeMap[$typeKey]->id,
                    'employment_status_id' => $statusMap[$statusKey]->id,
                    'hire_date'           => $hireDate,
                    'contract_start_date' => $hireDate,
                    'contract_end_date'   => Carbon::parse($hireDate)->addYears(2)->toDateString(),
                    'probation_start_date' => Carbon::parse($hireDate)->toDateString(),
                    'probation_end_date'  => Carbon::parse($hireDate)->addMonths(3)->toDateString(),
                    'supervisor_id'       => $supervisor?->id,
                    'salary'              => $salary,
                    'payment_method'      => 'bank_transfer',
                    'bank_name'           => 'ACLEDA Bank',
                    'bank_account_number' => sprintf('00%09d', 123456789 + $i * 101),
                    'created_by'          => $admin?->id,
                    'updated_by'          => $admin?->id,
                ], $extra)
            );

            $employees[$i] = $employee;
        }

        $this->command?->info('Employees seeded: ' . Employee::count());
    }
}
