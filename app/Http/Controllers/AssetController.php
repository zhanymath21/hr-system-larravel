<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssetRequest;
use App\Http\Requests\UpdateAssetRequest;
use App\Models\Asset;
use App\Models\Company;
use App\Models\Department;
use App\Models\Office;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public const DEPRECIATION_METHODS = ['Straight Line', 'Declining Balance', 'Units of Production', 'None'];

    public function index(Request $request)
    {
        $query = Asset::with(['office', 'department'])
            ->search($request->input('q'))
            ->filter([
                'asset_class'         => $request->input('asset_class'),
                'depreciation_method' => $request->input('depreciation_method'),
                'kratie_protocol'    => $request->input('kratie_protocol'),
                'date_from'           => $request->input('date_from'),
                'date_to'             => $request->input('date_to'),
                'office_id'           => $request->input('office_id'),
                'department_id'       => $request->input('department_id'),
            ]);

        $assets = $query->orderByDesc('date_of_capitalization')
            ->orderBy('asset_code')
            ->paginate(20)
            ->withQueryString();

        // Totals
        $totals = [
            'count'      => (clone $query)->count(),
            'cost'       => (clone $query)->sum('cost_of_asset'),
            'additions'  => (clone $query)->sum('additions_current_purchase'),
            'accumulated' => (clone $query)->sum('accumulated_depreciation_py'),
            'base'       => (clone $query)->sum('depreciation_base'),
        ];

        return view('inventory.assets.index', [
            'assets'      => $assets,
            'totals'      => $totals,
            'assetClasses' => Asset::distinct()->pluck('asset_class')->filter()->sort()->values(),
            'methods'     => self::DEPRECIATION_METHODS,
            'offices'     => Office::orderBy('name')->get(['id', 'name']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create()
    {
        return view('inventory.assets.create', $this->formOptions());
    }

    public function store(StoreAssetRequest $request)
    {
        $data = $request->validated();
        $data['kratie_protocol'] = $request->boolean('kratie_protocol');
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $asset = Asset::create($data);

        // Record initial history
        $asset->histories()->create([
            'movement_date'     => $asset->date_of_capitalization ?? now(),
            'movement_category' => 'Purchase',
            'reason'            => 'Initial acquisition',
            'location'          => $asset->current_location,
            'current_user'      => $asset->current_user_name,
            'created_by'        => auth()->id(),
        ]);

        ActivityLogger::log(
            'asset.created',
            'inventory',
            $asset->id,
            "Created asset {$asset->asset_code} - {$asset->description}"
        );

        return redirect()->route('inventory.assets.show', $asset)
            ->with('success', 'Asset created successfully.');
    }

    public function show(Asset $asset)
    {
        $asset->load(['histories.creator', 'office', 'department', 'company']);

        return view('inventory.assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        return view(
            'inventory.assets.edit',
            array_merge($this->formOptions(), ['asset' => $asset])
        );
    }

    public function update(UpdateAssetRequest $request, Asset $asset)
    {
        $data = $request->validated();
        $data['kratie_protocol'] = $request->boolean('kratie_protocol');
        $data['updated_by'] = auth()->id();

        $asset->update($data);

        ActivityLogger::log(
            'asset.updated',
            'inventory',
            $asset->id,
            "Updated asset {$asset->asset_code}"
        );

        return redirect()->route('inventory.assets.show', $asset)
            ->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset)
    {
        ActivityLogger::log(
            'asset.deleted',
            'inventory',
            $asset->id,
            "Deleted asset {$asset->asset_code}"
        );

        $asset->delete();

        return redirect()->route('inventory.assets.index')
            ->with('success', 'Asset deleted.');
    }

    private function formOptions(): array
    {
        return [
            'companies'   => Company::orderBy('name')->get(['id', 'name']),
            'offices'     => Office::orderBy('name')->get(['id', 'name']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'methods'     => self::DEPRECIATION_METHODS,
        ];
    }
}
