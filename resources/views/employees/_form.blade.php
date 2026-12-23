@php
    $editing = isset($employee);
    $val = fn($field, $default = null) => old($field, $editing ? $employee->{$field} : $default);

    // Safely normalise a date field for <input type="date">.
    $dateVal = function ($field) use ($val) {
        $value = $val($field);
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }
        return $value;
    };
@endphp

<div class="space-y-6">

    {{-- ═══════════════ 1/8 · BASIC INFORMATION ═══════════════ --}}
    <x-card>
        <x-slot name="title">
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold">1</span>
                Basic Information
                <span class="text-xs text-slate-400 font-normal">— personal identity & status</span>
            </div>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-form.input name="employee_id" label="Employee ID" :value="$val('employee_id')" required placeholder="e.g. EMP-2024-001"
                hint="Manual entry — letters, numbers, and symbols allowed. Must be unique." />

            <div class="md:col-span-2">
                <div class="grid grid-cols-3 gap-3">
                    <x-form.input name="first_name" label="First Name" :value="$val('first_name')" required
                        placeholder="Sophal" />
                    <x-form.input name="middle_name" label="Middle Name" :value="$val('middle_name')" placeholder="Optional" />
                    <x-form.input name="last_name" label="Last Name" :value="$val('last_name')" required placeholder="Chan" />
                </div>
            </div>

            <x-form.input name="khmer_name" label="Khmer Name" :value="$val('khmer_name')" placeholder="សុផល ច័ន្ទ" />
            <x-form.select name="gender" label="Gender" :selected="$val('gender')" :options="['male' => 'Male', 'female' => 'Female', 'other' => 'Other']" />
            <x-form.input type="date" name="date_of_birth" label="Date of Birth" :value="$dateVal('date_of_birth')" />

            <x-form.input name="place_of_birth" label="Place of Birth" :value="$val('place_of_birth')" placeholder="Phnom Penh" />
            <x-form.input name="nationality" label="Nationality (សញ្ជាតិ)" :value="$val('nationality', 'Cambodian')" />
            <x-form.select name="ethnicity" label="Ethnicity (ជនជាតិ)" :selected="$val('ethnicity', 'Khmer')" :options="[
                'Khmer' => 'Khmer (ខ្មែរ)',
                'Chinese' => 'Chinese (ចិន)',
                'Vietnamese' => 'Vietnamese (វៀតណាម)',
                'Cham' => 'Cham (ចាម)',
                'Indian' => 'Indian (ឥណ្ឌា)',
                'Other' => 'Other (ផ្សេងៗ)',
            ]" />

            <x-form.select name="religion" label="Religion (សាសនា)" :selected="$val('religion', 'Buddhism')" :options="[
                'Buddhism' => 'Buddhism (ពុទ្ធសាសនា)',
                'Christianity' => 'Christianity (គ្រិស្តសាសនា)',
                'Islam' => 'Islam (អ៊ីស្លាម)',
                'Hinduism' => 'Hinduism (ហិណ្ឌូសាសនា)',
                'Other' => 'Other (ផ្សេងៗ)',
                'None' => 'None (គ្មាន)',
            ]" />

            <x-form.select name="marital_status" label="Marital Status" :selected="$val('marital_status')" :options="[
                'single' => 'Single',
                'married' => 'Married',
                'divorced' => 'Divorced',
                'widowed' => 'Widowed',
                'other' => 'Other',
            ]" />

            <div class="md:col-span-2"></div>
        </div>

        {{-- Photo --}}
        <div class="mt-4 pt-4 border-t border-slate-100">
            <label class="block text-sm font-medium text-slate-700 mb-2">Profile Photo</label>
            <div class="flex items-start gap-4" x-data="{ preview: {{ $editing && $employee->profile_photo ? "'" . route('employees.photo', $employee) . "'" : 'null' }} }">
                <div
                    class="h-24 w-24 rounded-lg bg-slate-100 ring-1 ring-slate-200 overflow-hidden flex items-center justify-center shrink-0">
                    <template x-if="preview">
                        <img :src="preview" class="h-full w-full object-cover" alt="Preview">
                    </template>
                    <template x-if="!preview">
                        <span class="text-slate-400 text-xs text-center px-2">No photo</span>
                    </template>
                </div>
                <div class="flex-1">
                    <input type="file" name="profile_photo" accept="image/*"
                        @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview"
                        class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-indigo-700 file:font-medium hover:file:bg-indigo-100" />
                    <p class="mt-1 text-xs text-slate-400">JPG, PNG. Max 2 MB. Square photo recommended.</p>
                    @error('profile_photo')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </x-card>

    {{-- ═══════════════ 2/8 · FINGERPRINT & GUARANTOR ═══════════════ --}}
    <x-card>
        <x-slot name="title">
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-rose-100 text-rose-700 text-xs font-semibold">
                    <x-icon name="fingerprint" class="h-3 w-3" />
                </span>
                Fingerprint & Guarantor
                <span class="text-xs text-slate-400 font-normal">— security & emergency reference</span>
            </div>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- ─────────── Applicant Fingerprint ─────────── --}}
            <div>
                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">
                    ស្នាមមេដៃ អ្នកសុំការងារ (Applicant Fingerprint)
                </h4>

                <div class="space-y-3" x-data="{ preview: {{ $editing && $employee->fingerprint_image ? "'" . route('employees.fingerprint', $employee) . "'" : 'null' }} }">
                    <div class="flex items-center gap-4">
                        <div
                            class="h-24 w-24 rounded-lg bg-slate-100 ring-2 ring-dashed ring-rose-300 overflow-hidden flex items-center justify-center shrink-0">
                            <template x-if="preview">
                                <img :src="preview" class="h-full w-full object-contain" alt="Fingerprint">
                            </template>
                            <template x-if="!preview">
                                <div class="text-center">
                                    <span class="text-2xl text-rose-400">☝</span>
                                    <p class="text-[9px] text-slate-400 mt-1">No scan</p>
                                </div>
                            </template>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="fingerprint_image" accept="image/*"
                                @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview"
                                class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-rose-50 file:px-3 file:py-2 file:text-rose-700 file:font-medium hover:file:bg-rose-100" />
                            <p class="mt-1 text-xs text-slate-400">Scan/photo of fingerprint. Max 2 MB.</p>
                            @error('fingerprint_image')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex items-end">
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" name="fingerprint_collected" value="1"
                                    @checked(old('fingerprint_collected', $editing ? $employee->fingerprint_collected : false))
                                    class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                <span>Collected</span>
                            </label>
                        </div>
                        <x-form.input type="date" name="fingerprint_date" label="Date Collected"
                            :value="$dateVal('fingerprint_date')" />
                    </div>
                </div>
            </div>

            {{-- ─────────── Guarantor Fingerprint ─────────── --}}
            <div>
                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">
                    ស្នាមមេដៃ អ្នកធានា (Guarantor Fingerprint)
                </h4>

                <div class="space-y-3" x-data="{ preview: {{ $editing && $employee->guarantor_fingerprint_image ? "'" . route('employees.guarantor-fingerprint', $employee) . "'" : 'null' }} }">
                    <div class="flex items-center gap-4">
                        <div
                            class="h-24 w-24 rounded-lg bg-slate-100 ring-2 ring-dashed ring-amber-300 overflow-hidden flex items-center justify-center shrink-0">
                            <template x-if="preview">
                                <img :src="preview" class="h-full w-full object-contain"
                                    alt="Guarantor Fingerprint">
                            </template>
                            <template x-if="!preview">
                                <div class="text-center">
                                    <span class="text-2xl text-amber-400">☝</span>
                                    <p class="text-[9px] text-slate-400 mt-1">No scan</p>
                                </div>
                            </template>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="guarantor_fingerprint_image" accept="image/*"
                                @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview"
                                class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-amber-50 file:px-3 file:py-2 file:text-amber-700 file:font-medium hover:file:bg-amber-100" />
                            <p class="mt-1 text-xs text-slate-400">Scan/photo of guarantor fingerprint. Max 2 MB.</p>
                            @error('guarantor_fingerprint_image')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex items-end">
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" name="guarantor_fingerprint_collected" value="1"
                                    @checked(old('guarantor_fingerprint_collected', $editing ? $employee->guarantor_fingerprint_collected : false))
                                    class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                <span>Collected</span>
                            </label>
                        </div>
                        <x-form.input type="date" name="guarantor_fingerprint_date" label="Date Collected"
                            :value="$dateVal('guarantor_fingerprint_date')" />
                    </div>
                </div>
            </div>

        </div>

        {{-- Guarantor Identity --}}
        <div class="mt-6 pt-4 border-t border-slate-100">
            <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">
                ព័ត៌មានអ្នកធានា (Guarantor Information)
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <x-form.input name="guarantor_name" label="Guarantor Name" :value="$val('guarantor_name')"
                    placeholder="Full name of guarantor" />
                <x-form.input name="guarantor_phone" label="Guarantor Phone" :value="$val('guarantor_phone')"
                    placeholder="+855 12 345 678" />
            </div>
            <p class="mt-2 text-xs text-slate-400">
                Guarantor will sign and fingerprint the printed job application form.
            </p>
        </div>
    </x-card>

    {{-- ═══════════════ 3/8 · CONTACT INFORMATION ═══════════════ --}}
    <x-card>
        <x-slot name="title">
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold">3</span>
                Contact Information
                <span class="text-xs text-slate-400 font-normal">— email, phone, address</span>
            </div>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-form.input type="email" name="personal_email" label="Personal Email" :value="$val('personal_email')"
                placeholder="name@gmail.com" />
            <x-form.input type="email" name="company_email" label="Company Email" :value="$val('company_email')"
                placeholder="name@company.com" />
            <x-form.input name="primary_phone" label="Primary Phone" :value="$val('primary_phone')"
                placeholder="+855 12 345 678" />
            <x-form.input name="secondary_phone" label="Secondary Phone" :value="$val('secondary_phone')" placeholder="Optional" />
        </div>

        <div class="mt-4 pt-4 border-t border-slate-100">
            <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">Address</h4>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <x-form.input name="house_number" label="House No. (ផ្ទះលេខ)" :value="$val('house_number')" />
                <x-form.input name="group_name" label="Group (ក្រុម)" :value="$val('group_name')" />
                <x-form.input name="village" label="Village (ភូមិ)" :value="$val('village')" />
                <x-form.input name="commune" label="Commune (ឃុំ/សង្កាត់)" :value="$val('commune')" />
                <x-form.input name="district" label="District (ស្រុក/ខណ្ឌ)" :value="$val('district')" />
                <x-form.input name="province" label="Province (ខេត្ត)" :value="$val('province')" />
                <x-form.input name="country" label="Country" :value="$val('country', 'Cambodia')" />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">
                <x-form.textarea name="current_address" label="Current Address" :value="$val('current_address')" rows="2" />
                <x-form.textarea name="permanent_address" label="Permanent Address" :value="$val('permanent_address')"
                    rows="2" />
            </div>

            {{-- ▼ Field baru: ស្នាក់នៅ (accommodation) ▼ --}}
            <div class="mt-4 pt-4 border-t border-slate-100">
                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">
                    ស្នាក់នៅ (Accommodation)
                </h4>
                <div class="flex flex-wrap items-center gap-6">
                    <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                        <input type="radio" name="accommodation" value="inside"
                            class="text-emerald-600 focus:ring-emerald-500" @checked(old('accommodation', $editing ? $employee->accommodation : '') === 'inside')>
                        <span>ស្នាក់ក្នុងក្រុមហ៊ុន</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                        <input type="radio" name="accommodation" value="outside"
                            class="text-emerald-600 focus:ring-emerald-500" @checked(old('accommodation', $editing ? $employee->accommodation : '') === 'outside')>
                        <span>ស្នាក់ក្រៅក្រុមហ៊ុន</span>
                    </label>
                </div>
                @error('accommodation')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
            {{-- ▲ End of accommodation field ▲ --}}
        </div>
    </x-card>

    {{-- ═══════════════ 4/8 · EDUCATION & LANGUAGE ═══════════════ --}}
    <x-card>
        <x-slot name="title">
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold">4</span>
                Education & Language
                <span class="text-xs text-slate-400 font-normal">— years completed & languages</span>
            </div>
        </x-slot>

        <p class="text-xs text-slate-500 mb-3">
            <x-icon name="eye" class="h-3 w-3 inline" />
            These fields print on the official Job Application form. Detailed education records are managed in the
            <em>Education</em> tab after saving.
        </p>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
            <x-form.input name="primary_school_years" label="Primary Years" :value="$val('primary_school_years')"
                placeholder="1 2 3 4 5 6" />
            <x-form.input name="secondary_school_years" label="Secondary Years" :value="$val('secondary_school_years')"
                placeholder="7 8 9" />
            <x-form.input name="high_school_years" label="High School Years" :value="$val('high_school_years')"
                placeholder="10 11 12" />
            <x-form.input name="native_language" label="Native Language" :value="$val('native_language', 'Khmer')" />
            <x-form.input name="foreign_language" label="Foreign Language" :value="$val('foreign_language')"
                placeholder="English (Intermediate)" />
        </div>
    </x-card>

    {{-- ═══════════════ 5/8 · EMPLOYMENT INFORMATION ═══════════════ --}}
    <x-card>
        <x-slot name="title">
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold">5</span>
                Employment Information
                <span class="text-xs text-slate-400 font-normal">— position, dates, supervisor</span>
            </div>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-form.select name="company_id" label="Company" :selected="$val('company_id')" :options="$companies->pluck('name', 'id')" required />
            <x-form.select name="office_id" label="Office Location" :selected="$val('office_id')" :options="$offices->pluck('name', 'id')" />
            <x-form.select name="department_id" label="Department" :selected="$val('department_id')" :options="$departments->pluck('name', 'id')" required />
            <x-form.select name="position_id" label="Position" :selected="$val('position_id')" :options="$positions->pluck('name', 'id')" />
            <x-form.input name="job_title" label="Job Title" :value="$val('job_title')" />
            <x-form.select name="employment_type_id" label="Employment Type" :selected="$val('employment_type_id')" :options="$types->pluck('name', 'id')" />
            <x-form.select name="employment_status_id" label="Employment Status" :selected="$val('employment_status_id')" :options="$statuses->pluck('name', 'id')"
                required />
            <x-form.select name="supervisor_id" label="Direct Supervisor" :selected="$val('supervisor_id')" :options="$supervisors->mapWithKeys(fn($s) => [$s->id => $s->full_name . ' (' . $s->employee_id . ')'])" />
            <x-form.input type="date" name="hire_date" label="Hire Date" :value="$dateVal('hire_date')" required />
        </div>

        <div class="mt-4 pt-4 border-t border-slate-100">
            <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-3">Contract & Probation</h4>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <x-form.input type="date" name="contract_start_date" label="Contract Start" :value="$dateVal('contract_start_date')" />
                <x-form.input type="date" name="contract_end_date" label="Contract End" :value="$dateVal('contract_end_date')" />
                <x-form.input type="date" name="probation_start_date" label="Probation Start"
                    :value="$dateVal('probation_start_date')" />
                <x-form.input type="date" name="probation_end_date" label="Probation End" :value="$dateVal('probation_end_date')" />
            </div>
        </div>
    </x-card>

    {{-- ═══════════════ 6/8 · COMPENSATION (permission-gated) ═══════════════ --}}
    @can_perm('employees.view_salary')
    <x-card class="ring-1 ring-amber-100">
        <x-slot name="title">
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">6</span>
                Compensation & Bank
                <span class="text-xs text-amber-600 font-normal">— restricted access</span>
            </div>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <x-form.input type="number" step="0.01" min="0" name="salary" label="Salary"
                :value="$val('salary')" placeholder="0.00" />
            <x-form.select name="payment_method" label="Payment Method" :selected="$val('payment_method')" :options="['bank_transfer' => 'Bank Transfer', 'cash' => 'Cash', 'cheque' => 'Cheque']" />
            <x-form.input name="bank_name" label="Bank Name" :value="$val('bank_name')" placeholder="ACLEDA, ABA, Wing…" />
            <x-form.input name="bank_account_number" label="Bank Account Number" :value="$val('bank_account_number')" />
        </div>
    </x-card>
    @endcan_perm

    {{-- ═══════════════ 7/8 · SENSITIVE IDENTITY (permission-gated) ═══════════════ --}}
    @can_perm('employees.view_national_id')
    <x-card class="ring-1 ring-rose-100">
        <x-slot name="title">
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-rose-100 text-rose-700 text-xs font-semibold">7</span>
                Sensitive Identity
                <span class="text-xs text-rose-600 font-normal">— national ID, passport, tax</span>
            </div>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-form.input name="national_id" label="National ID" :value="$val('national_id')" />
            <x-form.input name="passport_number" label="Passport Number" :value="$val('passport_number')" />
            <x-form.input name="tax_id" label="Tax Identification Number" :value="$val('tax_id')" />
        </div>
    </x-card>
    @endcan_perm

    {{-- ═══════════════ 8/8 · STATUS & REMARKS ═══════════════ --}}
    <x-card>
        <x-slot name="title">
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold">8</span>
                Status & Remarks
                <span class="text-xs text-slate-400 font-normal">— optional</span>
            </div>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-form.input type="date" name="resignation_date" label="Resignation Date" :value="$dateVal('resignation_date')" />
            <x-form.input type="date" name="termination_date" label="Termination Date" :value="$dateVal('termination_date')" />
        </div>
        <div class="mt-4">
            <x-form.textarea name="employment_remarks" label="Employment Remarks" :value="$val('employment_remarks')"
                rows="3" />
        </div>
    </x-card>
</div>
