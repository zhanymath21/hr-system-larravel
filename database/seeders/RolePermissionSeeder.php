<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // ─────────────────────────────────────────────
        // Permissions
        // ─────────────────────────────────────────────
        $permissions = [
            // group => [name, description]
            'employees' => [
                ['employees.view', 'View employees'],
                ['employees.create', 'Create employees'],
                ['employees.edit', 'Edit employees'],
                ['employees.delete', 'Delete employees'],
                ['employees.view_salary', 'View salary & bank info'],
                ['employees.view_national_id', 'View national ID / passport'],
            ],
            'candidates' => [
                ['candidates.view', 'View candidates'],
                ['candidates.create', 'Create candidates'],
                ['candidates.edit', 'Edit candidates'],
                ['candidates.delete', 'Delete candidates'],
                ['candidates.convert', 'Convert candidate to employee'],
            ],
            'documents' => [
                ['documents.view', 'View documents'],
                ['documents.upload', 'Upload documents'],
                ['documents.download', 'Download documents'],
                ['documents.delete', 'Delete documents'],
            ],
            'organization' => [
                ['organization.manage', 'Manage departments, offices, positions, etc.'],
            ],
            'reports' => [
                ['reports.view', 'View reports'],
                ['reports.export', 'Export reports'],
            ],
            'users' => [
                ['users.manage', 'Manage users & roles'],
            ],
            'activity_logs' => [
                ['activity_logs.view', 'View activity logs'],
            ],
            // ✅ TAMBAH: inventory permissions
            'inventory' => [
                ['inventory.manage', 'Manage assets & inventory'],
                ['inventory.view', 'View assets (read-only)'],
            ],
        ];

        foreach ($permissions as $group => $rows) {
            foreach ($rows as [$name, $desc]) {
                Permission::firstOrCreate(
                    ['name' => $name],
                    ['group' => $group, 'description' => $desc]
                );
            }
        }

        // ─────────────────────────────────────────────
        // Roles
        // ─────────────────────────────────────────────
        $roles = [
            'super_admin' => [
                'name'        => 'Super Admin',
                'permissions' => Permission::pluck('name')->all(),
            ],
            'hr_manager' => [
                'name'        => 'HR Manager',
                'permissions' => [
                    'employees.view',
                    'employees.create',
                    'employees.edit',
                    'employees.delete',
                    'employees.view_salary',
                    'employees.view_national_id',
                    'candidates.view',
                    'candidates.create',
                    'candidates.edit',
                    'candidates.delete',
                    'candidates.convert',
                    'documents.view',
                    'documents.upload',
                    'documents.download',
                    'documents.delete',
                    'organization.manage',
                    'reports.view',
                    'reports.export',
                    'activity_logs.view',
                    'inventory.manage',
                    'inventory.view',
                ],
            ],
            'hr_officer' => [
                'name'        => 'HR Officer',
                'permissions' => [
                    'employees.view',
                    'employees.create',
                    'employees.edit',
                    'candidates.view',
                    'candidates.create',
                    'candidates.edit',
                    'documents.view',
                    'documents.upload',
                    'documents.download',
                    'reports.view',
                ],
            ],
            'department_manager' => [
                'name'        => 'Department Manager',
                'permissions' => [
                    'employees.view',
                    'reports.view',
                    'documents.view',
                    'documents.download',
                ],
            ],
            'supervisor' => [
                'name'        => 'Supervisor',
                'permissions' => [
                    'employees.view',
                    'reports.view',
                ],
            ],
            'employee' => [
                'name'        => 'Employee',
                'permissions' => [],
            ],
            // ✅ TAMBAH: role inventory (opsional, kalau mau ada role khusus)
            'inventory_officer' => [
                'name'        => 'Inventory Officer',
                'permissions' => [
                    'inventory.manage',
                    'inventory.view',
                ],
            ],
        ];

        foreach ($roles as $slug => $data) {
            $role = Role::updateOrCreate(
                ['slug' => $slug],
                [
                    'name'        => $data['name'],
                    'description' => $data['name'] . ' role',
                ]
            );

            // Sync hanya permission yang benar-benar ada di DB
            $permissionIds = Permission::whereIn('name', $data['permissions'])->pluck('id');
            $role->permissions()->sync($permissionIds);
        }
    }
}
