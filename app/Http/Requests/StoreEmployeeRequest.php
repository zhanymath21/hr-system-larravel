<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermission('employees.create');
    }

    public function rules(): array
    {
        return [
            // ── Basic ──
            'employee_id'              => ['required', 'string', 'max:50', 'unique:employees,employee_id'],
            'first_name'               => ['required', 'string', 'max:100'],
            'middle_name'              => ['nullable', 'string', 'max:100'],
            'last_name'                => ['required', 'string', 'max:100'],
            'khmer_name'               => ['nullable', 'string', 'max:200'],
            'gender'                   => ['nullable', 'in:male,female,other'],
            'date_of_birth'            => ['nullable', 'date', 'before:today'],
            'place_of_birth'           => ['nullable', 'string', 'max:100'],
            'nationality'              => ['nullable', 'string', 'max:100'],
            'ethnicity'                => ['nullable', 'string', 'max:100'],
            'religion'                 => ['nullable', 'string', 'max:100'],
            'marital_status'           => ['nullable', 'in:single,married,divorced,widowed,other'],
            'marital_status_detail'    => ['nullable', 'in:single,married,widow,other'],
            'primary_school_years'     => ['nullable', 'string', 'max:50'],
            'secondary_school_years'   => ['nullable', 'string', 'max:50'],
            'high_school_years'        => ['nullable', 'string', 'max:50'],
            'native_language'          => ['nullable', 'string', 'max:50'],
            'foreign_language'         => ['nullable', 'string', 'max:100'],
            'national_id'              => ['nullable', 'string', 'max:100'],
            'passport_number'          => ['nullable', 'string', 'max:100'],
            'tax_id'                   => ['nullable', 'string', 'max:100'],
            'profile_photo'            => ['nullable', 'image', 'max:2048'],
            // Fingerprint
            'fingerprint_collected' => ['nullable', 'boolean'],
            'fingerprint_date'      => ['nullable', 'date'],
            'fingerprint_image'     => ['nullable', 'image', 'max:2048'],
            'guarantor_name'        => ['nullable', 'string', 'max:255'],
            'guarantor_phone'       => ['nullable', 'string', 'max:30'],
            'guarantor_fingerprint_collected' => ['nullable', 'boolean'],
            'guarantor_fingerprint_date'      => ['nullable', 'date'],
            'guarantor_fingerprint_image'     => ['nullable', 'image', 'max:2048'],

            // ── Contact ──
            'personal_email'           => ['nullable', 'email', 'max:255'],
            'company_email'            => ['nullable', 'email', 'max:255'],
            'primary_phone'            => ['nullable', 'string', 'max:30'],
            'secondary_phone'          => ['nullable', 'string', 'max:30'],
            'current_address'          => ['nullable', 'string'],
            'accommodation'            => ['nullable', 'in:inside,outside'],
            'permanent_address'        => ['nullable', 'string'],
            'province'                 => ['nullable', 'string', 'max:100'],
            'district'                 => ['nullable', 'string', 'max:100'],
            'commune'                  => ['nullable', 'string', 'max:100'],
            'village'                  => ['nullable', 'string', 'max:100'],
            'house_number'             => ['nullable', 'string', 'max:50'],
            'group_name'               => ['nullable', 'string', 'max:100'],
            'country'                  => ['nullable', 'string', 'max:100'],

            // ── Employment ──
            'company_id'               => ['nullable', 'exists:companies,id'],
            'office_id'                => ['nullable', 'exists:offices,id'],
            'department_id'            => ['nullable', 'exists:departments,id'],
            'position_id'              => ['nullable', 'exists:positions,id'],
            'job_title'                => ['nullable', 'string', 'max:150'],
            'employment_type_id'       => ['nullable', 'exists:employment_types,id'],
            'employment_status_id'     => ['nullable', 'exists:employment_statuses,id'],
            'hire_date'                => ['nullable', 'date'],
            'contract_start_date'      => ['nullable', 'date'],
            'contract_end_date'        => ['nullable', 'date', 'after_or_equal:contract_start_date'],
            'probation_start_date'     => ['nullable', 'date'],
            'probation_end_date'       => ['nullable', 'date', 'after_or_equal:probation_start_date'],
            'supervisor_id'            => ['nullable', 'exists:employees,id'],
            'salary'                   => ['nullable', 'numeric', 'min:0'],
            'payment_method'           => ['nullable', 'string', 'max:50'],
            'bank_name'                => ['nullable', 'string', 'max:100'],
            'bank_account_number'      => ['nullable', 'string', 'max:100'],
            'resignation_date'         => ['nullable', 'date'],
            'termination_date'         => ['nullable', 'date'],
            'employment_remarks'       => ['nullable', 'string'],

            // ── Actions ──
            'action'                   => ['nullable', 'in:save,save_and_new'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required' => 'Employee ID is required (manual entry).',
            'employee_id.unique'   => 'This Employee ID is already taken. Use a different one.',
            'first_name.required'  => 'First name is required.',
            'last_name.required'   => 'Last name is required.',
        ];
    }
}
