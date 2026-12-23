<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            LookupSeeder::class,
            OrganizationSeeder::class,     // NEW
            EmployeeSeeder::class,         // NEW
            EmployeeChildSeeder::class,    // NEW
            CandidateSeeder::class,
            AssetSeeder::class,            // ← NEW
            AssetHistorySeeder::class,     // ← NEW
        ]);
    }
}
