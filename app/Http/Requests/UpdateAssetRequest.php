<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermission('inventory.manage');
    }

    public function rules(): array
    {
        $asset = $this->route('asset');

        return [
            'asset_code'                   => ['required', 'string', 'max:50', Rule::unique('assets', 'asset_code')->ignore($asset->id)],
            'asset_class'                  => ['required', 'string', 'max:100'],
            'date_of_capitalization'       => ['nullable', 'date'],
            'ref_no'                       => ['nullable', 'string', 'max:100'],
            'description'                  => ['nullable', 'string'],
            'kratie_protocol'              => ['nullable', 'boolean'],

            'depreciation_method'          => ['nullable', 'string', 'max:100'],
            'depreciation_rate'            => ['nullable', 'numeric', 'min:0', 'max:100'],

            'cost_of_asset'                => ['nullable', 'numeric', 'min:0'],
            'accumulated_depreciation_py'  => ['nullable', 'numeric', 'min:0'],
            'additions_current_purchase'   => ['nullable', 'numeric', 'min:0'],

            'company_id'                   => ['nullable', 'exists:companies,id'],
            'office_id'                    => ['nullable', 'exists:offices,id'],
            'department_id'                => ['nullable', 'exists:departments,id'],
            'current_user_name'            => ['nullable', 'string', 'max:255'],
            'current_location'             => ['nullable', 'string', 'max:255'],
            'remarks'                      => ['nullable', 'string'],
        ];
    }
}
