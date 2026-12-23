<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssetHistorySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@hrms.test')->first();

        // Helper: get asset by code
        $asset = fn(string $code) => Asset::where('asset_code', $code)->first();

        /**
         * Scenarios — each is:
         * [assetCode, movement_date, category, move_to_who, return_to_date, reason, location, current_user]
         */
        $movements = [
            // MacBook Pro: transfer to Siem Reap branch, then return
            ['AST-2024-001', '2024-06-15', 'Transfer', 'Siem Reap Branch - Dev Team', null, 'Temporary project work', 'Siem Reap Branch - Floor 2', 'Chanthy Nou'],
            ['AST-2024-001', '2024-09-20', 'Return',   'IT Department', null, 'Project completed', 'Phnom Penh HQ - Floor 3', 'Mony Kry'],

            // Pickup Truck: transfer to site, return
            ['AST-2024-010', '2024-05-10', 'Transfer', 'Siem Reap Field Team', null, 'Site inspection', 'Siem Reap Province - Site A', 'Veasna Ouk'],
            ['AST-2024-010', '2024-08-05', 'Return',   'HQ Pool', null, 'Return from site', 'Phnom Penh HQ - Parking', 'Veasna Ouk'],

            // Projector: repair, then move to new room
            ['AST-2024-006', '2024-09-01', 'Repair', 'Epson Service Center', null, 'Lamp replacement', 'Service Center Phnom Penh', 'Sopha Srun'],
            ['AST-2024-006', '2024-09-15', 'Return', 'Admin Team', null, 'Repaired', 'Phnom Penh HQ - Meeting Room B', 'Admin Team'],

            // Tractor: disposal of old part
            ['AST-2024-016', '2024-11-10', 'Transfer', 'Plantation Team B', null, 'Expansion of harvesting area', 'Mondulkiri Plantation - North Plot', 'Sambo Rin'],

            // Land: long-term, add a history entry noting protocol
            ['AST-2020-015', '2024-01-01', 'Other', 'Company - Shared with Kratie', null, 'Annual Kratie Protocol review', 'Mondulkiri Province', 'Plantation HQ'],

            // 2025 additions — kept in HQ
            ['AST-2025-019', '2025-02-01', 'Transfer', 'HR Department', null, 'Assigned to HR Team', 'Phnom Penh HQ - Floor 1', 'HR Team'],

            // Air conditioning installation
            ['AST-2025-020', '2025-02-10', 'Transfer', 'Office Admin', null, 'Installed in Floor 4', 'Phnom Penh HQ - Floor 4', 'Office Admin'],

            // Sales scooters - some use
            ['AST-2024-012', '2024-06-01', 'Transfer', 'Sales Team - Battambang', null, 'Assigned for sales use', 'Battambang Branch', 'Sales Team'],

            // Plantation processing machine - repair
            ['AST-2024-017', '2024-08-15', 'Repair', 'Vendor - Phnom Penh', null, 'Regular maintenance', 'Vendor Workshop', 'Naren Sok'],
            ['AST-2024-017', '2024-08-30', 'Return', 'Processing Unit', null, 'Returned after maintenance', 'Mondulkiri Plantation - Processing Unit', 'Naren Sok'],
        ];

        foreach ($movements as $m) {
            [$code, $date, $category, $moveTo, $returnDate, $reason, $location, $currentUser] = $m;

            $a = $asset($code);
            if (!$a) continue;

            // Avoid duplicates on re-seed
            $exists = $a->histories()
                ->whereDate('movement_date', $date)
                ->where('movement_category', $category)
                ->exists();

            if ($exists) continue;

            $a->histories()->create([
                'movement_date'     => $date,
                'movement_category' => $category,
                'move_to_who'       => $moveTo,
                'return_to_date'    => $returnDate,
                'reason'            => $reason,
                'location'          => $location,
                'current_user'      => $currentUser,
                'created_by'        => $admin?->id,
            ]);

            // Update asset's current user/location based on last movement
            $latest = $a->histories()->orderByDesc('movement_date')->first();
            if ($latest && $latest->movement_date->format('Y-m-d') === $date) {
                $a->update([
                    'current_user_name' => $latest->current_user ?? $a->current_user_name,
                    'current_location'  => $latest->location ?? $a->current_location,
                ]);
            }
        }

        $this->command?->info('Asset histories seeded: ' . \App\Models\AssetHistory::count() . ' records');
    }
}
