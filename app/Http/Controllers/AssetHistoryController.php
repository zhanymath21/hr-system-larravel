<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetHistory;
use Illuminate\Http\Request;

class AssetHistoryController extends Controller
{
    public function store(Request $request, Asset $asset)
    {
        abort_unless(auth()->user()->hasPermission('inventory.manage'), 403);

        $data = $request->validate([
            'movement_date'     => ['required', 'date'],
            'movement_category' => ['required', 'string', 'max:100'],
            'move_to_who'       => ['nullable', 'string', 'max:255'],
            'return_to_date'    => ['nullable', 'date', 'after_or_equal:movement_date'],
            'reason'            => ['nullable', 'string'],
            'location'          => ['nullable', 'string', 'max:255'],
            'current_user'      => ['nullable', 'string', 'max:255'],
        ]);

        $data['created_by'] = auth()->id();
        $asset->histories()->create($data);

        // Sync "current" fields on asset if this is the latest movement
        $asset->update([
            'current_user_name' => $data['current_user'] ?? $asset->current_user_name,
            'current_location'  => $data['location'] ?? $asset->current_location,
        ]);

        return back()->with('success', 'Asset movement recorded.');
    }

    public function destroy(Asset $asset, AssetHistory $history)
    {
        abort_unless($history->asset_id === $asset->id, 404);
        $history->delete();

        return back()->with('success', 'Movement record removed.');
    }
}
