@php
    $editing = isset($asset);
    $val = fn($field, $default = null) => old($field, $editing ? $asset->{$field} : $default);
    $dateVal = function ($field) use ($val) {
        $v = $val($field);
        return $v instanceof \DateTimeInterface ? $v->format('Y-m-d') : $v;
    };
@endphp

<div class="space-y-6">

    <x-card title="Asset Identification">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-form.input name="asset_code" label="Asset Code" :value="$val('asset_code')" required
                hint="Unique identifier (e.g. AST-2025-001)" />
            <x-form.input name="asset_class" label="Asset Class" :value="$val('asset_class')" required
                placeholder="e.g. Office Equipment, Vehicle, Land, Building" />
            <x-form.input type="date" name="date_of_capitalization" label="Date of Capitalization"
                :value="$dateVal('date_of_capitalization')" />
            <x-form.input name="ref_no" label="Ref. No (Bank transaction paid)" :value="$val('ref_no')"
                placeholder="e.g. TRN-2025-000123" />
            <div class="md:col-span-3">
                <x-form.textarea name="description" label="Asset Description" :value="$val('description')" rows="3" />
            </div>
        </div>
    </x-card>

    <x-card title="Depreciation">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-form.select name="depreciation_method" label="Depreciation Method" :selected="$val('depreciation_method')" :options="collect($methods)->mapWithKeys(fn($m) => [$m => $m])" />
            <x-form.input type="number" step="0.0001" min="0" max="100" name="depreciation_rate"
                label="Depreciation Rate (%)" :value="$val('depreciation_rate')" />
            <div></div>
        </div>
    </x-card>

    <x-card title="Financial Values">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4" x-data="{
            cost: {{ $val('cost_of_asset', 0) ?: 0 }},
            additions: {{ $val('additions_current_purchase', 0) ?: 0 }},
            accumulated: {{ $val('accumulated_depreciation_py', 0) ?: 0 }},
            get base() { return Number(this.cost) + Number(this.additions) - Number(this.accumulated); }
        }">
            <x-form.input type="number" step="0.01" min="0" name="cost_of_asset" label="Cost of Asset"
                x-model.number="cost" :value="$val('cost_of_asset', 0)" />
            <x-form.input type="number" step="0.01" min="0" name="additions_current_purchase"
                label="Additions / Current Purchase" x-model.number="additions" :value="$val('additions_current_purchase', 0)" />
            <x-form.input type="number" step="0.01" min="0" name="accumulated_depreciation_py"
                label="Accumulated Depreciation as at PY end" x-model.number="accumulated" :value="$val('accumulated_depreciation_py', 0)" />

            <div class="md:col-span-3 bg-indigo-50 border border-indigo-200 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold text-indigo-700 uppercase">Depreciation Base (auto-computed)
                        </div>
                        <div class="text-[11px] text-indigo-500 mt-0.5">Formula: Cost + Additions − Accumulated PY</div>
                    </div>
                    <div class="text-2xl font-bold text-indigo-800" x-text="Number(base).toFixed(2)"></div>
                </div>
            </div>
        </div>
    </x-card>

    <x-card title="Protocol & Assignment">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="flex items-end">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="kratie_protocol" value="1" @checked(old('kratie_protocol', $editing ? $asset->kratie_protocol : false))
                        class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Kratie Protocol (share) asset</span>
                </label>
            </div>
            <x-form.select name="company_id" label="Company" :selected="$val('company_id')" :options="$companies->pluck('name', 'id')" />
            <x-form.select name="office_id" label="Office" :selected="$val('office_id')" :options="$offices->pluck('name', 'id')" />
            <x-form.select name="department_id" label="Department" :selected="$val('department_id')" :options="$departments->pluck('name', 'id')" />
            <x-form.input name="current_user_name" label="Current User" :value="$val('current_user_name')"
                placeholder="Who currently uses this asset" />
            <x-form.input name="current_location" label="Current Location" :value="$val('current_location')"
                placeholder="Room / Building / Site" />
            <div class="md:col-span-3">
                <x-form.textarea name="remarks" label="Remarks" :value="$val('remarks')" rows="2" />
            </div>
        </div>
    </x-card>
</div>
