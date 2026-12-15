<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\EmploymentStatus;
use App\Models\EmploymentType;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LookupSeeder extends Seeder
{
    public function run(): void
    {
        foreach (
            [
                ['Full-time', 'full_time'],
                ['Part-time', 'part_time'],
                ['Contract', 'contract'],
                ['Internship', 'internship'],
            ] as [$name, $code]
        ) {
            EmploymentType::firstOrCreate(['code' => $code], ['name' => $name]);
        }

        foreach (
            [
                ['Active', 'active', '#16a34a'],
                ['Inactive', 'inactive', '#6b7280'],
                ['Probation', 'probation', '#f59e0b'],
                ['Resigned', 'resigned', '#0ea5e9'],
                ['Terminated', 'terminated', '#dc2626'],
            ] as [$name, $code, $color]
        ) {
            EmploymentStatus::firstOrCreate(['code' => $code], ['name' => $name, 'color' => $color]);
        }

        Company::firstOrCreate(['code' => 'HQ'], ['name' => 'Head Office', 'is_active' => true]);

        $superRole = Role::where('slug', 'super_admin')->first();
        User::firstOrCreate(
            ['email' => 'admin@hrms.test'],
            [
                'name'      => 'Super Admin',
                'password'  => Hash::make('password'),
                'role_id'   => $superRole?->id,
                'is_active' => true,
            ]
        );
    }
}
