@php
    $editing = isset($candidate);
    $val = fn($field, $default = null) => old($field, $editing ? $candidate->{$field} : $default);
    $dateVal = function ($field) use ($val) {
        $v = $val($field);
        return $v instanceof \DateTimeInterface ? $v->format('Y-m-d') : $v;
    };
@endphp

<style>
    /* ═══════════════════════════════════════════
       CANDIDATE FORM — Emerald Theme
       ═══════════════════════════════════════════ */
    .cand-section {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        margin-bottom: 1.25rem;
    }

    .cand-section-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.25rem;
        background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
        border-bottom: 1px solid #ecfdf5;
    }

    .cand-section-icon {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 0.625rem;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
        flex-shrink: 0;
    }

    .cand-section-icon svg {
        width: 1.125rem;
        height: 1.125rem;
    }

    .cand-section-title {
        font-size: 0.9375rem;
        font-weight: 700;
        color: #064e3b;
        letter-spacing: 0.01em;
        margin: 0;
        line-height: 1.3;
    }

    .cand-section-subtitle {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.125rem;
    }

    .cand-section-body {
        padding: 1.25rem;
    }

    .cand-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1rem;
    }

    @media (min-width: 768px) {
        .cand-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    .cand-field {
        display: flex;
        flex-direction: column;
        gap: 0.375rem;
    }

    .cand-label {
        font-size: 0.8125rem;
        font-weight: 600;
        color: #334155;
        letter-spacing: 0.01em;
    }

    .cand-required {
        color: #dc2626;
        margin-left: 2px;
    }

    .cand-input,
    .cand-select {
        width: 100%;
        padding: 0.625rem 0.875rem;
        border-radius: 0.75rem;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        font-size: 0.875rem;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
        font-family: inherit;
        box-sizing: border-box;
        appearance: none;
        -webkit-appearance: none;
    }

    .cand-input::placeholder {
        color: #94a3b8;
    }

    .cand-input:focus,
    .cand-select:focus {
        border-color: #10b981;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12);
    }

    .cand-input:hover,
    .cand-select:hover {
        border-color: #cbd5e1;
    }

    .cand-select {
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        padding-right: 2.25rem;
    }

    .cand-error {
        color: #dc2626;
        font-size: 0.75rem;
        margin-top: 0.125rem;
    }
</style>

{{-- ═══════════════════════ PERSONAL INFORMATION ═══════════════════════ --}}
<div class="cand-section">
    <div class="cand-section-header">
        <div class="cand-section-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
        </div>
        <div>
            <h3 class="cand-section-title">Personal Information</h3>
            <p class="cand-section-subtitle">Basic details of the candidate</p>
        </div>
    </div>

    <div class="cand-section-body">
        <div class="cand-grid">

            {{-- Full Name --}}
            <div class="cand-field">
                <label for="full_name" class="cand-label">Full Name <span class="cand-required">*</span></label>
                <input type="text" id="full_name" name="full_name" value="{{ $val('full_name') }}" required
                    class="cand-input" placeholder="Enter full name">
                @error('full_name')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Khmer Name --}}
            <div class="cand-field">
                <label for="khmer_name" class="cand-label">Khmer Name</label>
                <input type="text" id="khmer_name" name="khmer_name" value="{{ $val('khmer_name') }}"
                    class="cand-input" placeholder="ឈ្មោះជាអក្សរខ្មែរ">
                @error('khmer_name')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gender --}}
            <div class="cand-field">
                <label for="gender" class="cand-label">Gender</label>
                <select id="gender" name="gender" class="cand-select">
                    <option value="">Select gender</option>
                    <option value="male" @selected($val('gender') === 'male')>Male</option>
                    <option value="female" @selected($val('gender') === 'female')>Female</option>
                    <option value="other" @selected($val('gender') === 'other')>Other</option>
                </select>
                @error('gender')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Date of Birth --}}
            <div class="cand-field">
                <label for="date_of_birth" class="cand-label">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ $dateVal('date_of_birth') }}"
                    class="cand-input">
                @error('date_of_birth')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nationality --}}
            <div class="cand-field">
                <label for="nationality" class="cand-label">Nationality</label>
                <input type="text" id="nationality" name="nationality" value="{{ $val('nationality', 'Cambodian') }}"
                    class="cand-input" placeholder="Cambodian">
                @error('nationality')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone --}}
            <div class="cand-field">
                <label for="phone_number" class="cand-label">Phone</label>
                <input type="text" id="phone_number" name="phone_number" value="{{ $val('phone_number') }}"
                    class="cand-input" placeholder="+855 xx xxx xxx">
                @error('phone_number')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="cand-field">
                <label for="email" class="cand-label">Email</label>
                <input type="email" id="email" name="email" value="{{ $val('email') }}" class="cand-input"
                    placeholder="name@example.com">
                @error('email')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Province --}}
            <div class="cand-field">
                <label for="province" class="cand-label">Province</label>
                <input type="text" id="province" name="province" value="{{ $val('province') }}"
                    class="cand-input" placeholder="Phnom Penh">
                @error('province')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Current Address --}}
            <div class="cand-field">
                <label for="current_address" class="cand-label">Current Address</label>
                <input type="text" id="current_address" name="current_address"
                    value="{{ $val('current_address') }}" class="cand-input"
                    placeholder="Street, village, commune…">
                @error('current_address')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>
</div>

{{-- ═══════════════════════ APPLICATION INFORMATION ═══════════════════════ --}}
<div class="cand-section">
    <div class="cand-section-header">
        <div class="cand-section-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M20.25 14.15v4.098A2.25 2.25 0 0118 20.5h-1.5a2.25 2.25 0 01-2.25-2.25v-4.5a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25zM15.75 20.5H5.25a1.5 1.5 0 01-1.5-1.5V7.5a1.5 1.5 0 011.5-1.5h9.75a1.5 1.5 0 011.5 1.5v13z" />
            </svg>
        </div>
        <div>
            <h3 class="cand-section-title">Application Information</h3>
            <p class="cand-section-subtitle">Position, salary and status details</p>
        </div>
    </div>

    <div class="cand-section-body">
        <div class="cand-grid">

            {{-- Position Applied --}}
            <div class="cand-field">
                <label for="position_applied" class="cand-label">Position Applied</label>
                <input type="text" id="position_applied" name="position_applied"
                    value="{{ $val('position_applied') }}" class="cand-input" placeholder="e.g. IT Officer">
                @error('position_applied')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Department Applied --}}
            <div class="cand-field">
                <label for="department_id" class="cand-label">Department Applied</label>
                <select id="department_id" name="department_id" class="cand-select">
                    <option value="">Select department</option>
                    @foreach ($departments as $dept)
                        @php
                            $deptId = is_array($dept) ? $dept['id'] ?? '' : $dept->id ?? $dept;
                            $deptName = is_array($dept) ? $dept['name'] ?? '' : $dept->name ?? $dept;
                        @endphp
                        <option value="{{ $deptId }}" @selected((string) $val('department_id') === (string) $deptId)>
                            {{ $deptName }}
                        </option>
                    @endforeach
                </select>
                @error('department_id')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Expected Salary --}}
            <div class="cand-field">
                <label for="expected_salary" class="cand-label">Expected Salary</label>
                <input type="number" step="0.01" min="0" id="expected_salary" name="expected_salary"
                    value="{{ $val('expected_salary') }}" class="cand-input" placeholder="0.00">
                @error('expected_salary')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Expected Start Date --}}
            <div class="cand-field">
                <label for="expected_start_date" class="cand-label">Expected Start Date</label>
                <input type="date" id="expected_start_date" name="expected_start_date"
                    value="{{ $dateVal('expected_start_date') }}" class="cand-input">
                @error('expected_start_date')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Source --}}
            <div class="cand-field">
                <label for="source_of_application" class="cand-label">Source</label>
                <input type="text" id="source_of_application" name="source_of_application"
                    value="{{ $val('source_of_application') }}" class="cand-input"
                    placeholder="Facebook, LinkedIn, Referral…">
                @error('source_of_application')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Application Date --}}
            <div class="cand-field">
                <label for="application_date" class="cand-label">Application Date <span
                        class="cand-required">*</span></label>
                <input type="date" id="application_date" name="application_date"
                    value="{{ $dateVal('application_date') }}" required class="cand-input">
                @error('application_date')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div class="cand-field">
                <label for="status" class="cand-label">Status <span class="cand-required">*</span></label>
                <select id="status" name="status" class="cand-select" required>
                    @foreach ($statuses as $s)
                        @php
                            $statusValue = $s->value ?? $s;
                            $statusLabel = method_exists($s, 'label') ? $s->label() : ucfirst($statusValue);
                        @endphp
                        <option value="{{ $statusValue }}" @selected((string) $val('status', 'new') === (string) $statusValue)>
                            {{ $statusLabel }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <p class="cand-error">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>
</div>
