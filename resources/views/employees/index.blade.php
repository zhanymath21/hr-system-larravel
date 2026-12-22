@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    @php $breadcrumbs = ['Employees' => null]; @endphp

    <style>
        .emp-index-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            gap: 1rem;
        }

        .emp-index-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.3;
        }

        .emp-index-subtitle {
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: 0.25rem;
        }

        .emp-table-avatar {
            height: 2.25rem;
            width: 2.25rem;
            border-radius: 9999px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);
            overflow: hidden;
        }

        .emp-table-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .emp-link {
            font-weight: 600;
            color: #1e293b;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .emp-link:hover {
            color: #047857;
        }

        .emp-email {
            font-size: 0.75rem;
            color: #64748b;
        }

        .emp-table {
            width: 100%;
            font-size: 0.875rem;
            border-collapse: separate;
            border-spacing: 0;
        }

        .emp-table thead th {
            background: #f8fafc;
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .emp-table tbody td {
            padding: 0.875rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .emp-table tbody tr {
            transition: background 0.15s ease;
        }

        .emp-table tbody tr:hover {
            background: #f0fdf4;
        }

        .emp-row-actions {
            display: inline-flex;
            gap: 0.375rem;
        }

        .emp-row-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.625rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
            border: 1px solid transparent;
            white-space: nowrap;
            cursor: pointer;
        }

        .emp-row-btn svg {
            width: 0.875rem;
            height: 0.875rem;
            flex-shrink: 0;
        }

        .emp-row-btn-view {
            background: #ecfdf5;
            color: #047857;
            border-color: #d1fae5;
        }

        .emp-row-btn-view:hover {
            background: #d1fae5;
            color: #065f46;
        }

        .emp-row-btn-edit {
            background: #f8fafc;
            color: #475569;
            border-color: #e2e8f0;
        }

        .emp-row-btn-edit:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        /* Filter inputs */
        .emp-filter-input,
        .emp-filter-select {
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

        .emp-filter-input:focus,
        .emp-filter-select:focus {
            border-color: #10b981;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12);
        }

        .emp-filter-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            white-space: nowrap;
            font-family: inherit;
            border: 1px solid transparent;
        }

        .emp-filter-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .emp-filter-btn-search {
            background: #047857;
            color: #ffffff;
            border-color: #047857;
        }

        .emp-filter-btn-search:hover {
            background: #065f46;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(4, 120, 87, 0.25);
        }

        .emp-filter-btn-reset {
            background: #ffffff;
            color: #475569;
            border-color: #e2e8f0;
        }

        .emp-filter-btn-reset:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }
    </style>

    {{-- ═══════════════════ HEADER ═══════════════════ --}}
    <div class="emp-index-header">
        <div>
            <h2 class="emp-index-title">All Employees</h2>
            <p class="emp-index-subtitle">{{ $employees->total() }} record(s) found</p>
        </div>
        @if (auth()->user()->hasPermission('employees.create'))
            @can_perm('employees.create')
            <div class="flex items-center gap-2">

                @can_perm('reports.export')
                <a href="{{ route('employees.export.form') }}"
                    style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1rem;border-radius:.75rem;font-size:.875rem;font-weight:600;background:#ffffff;color:#047857;border:1px solid #a7f3d0;text-decoration:none;box-shadow:0 1px 2px rgba(15,23,42,.05);transition:all .2s ease;white-space:nowrap;"
                    onmouseover="this.style.background='#ecfdf5';this.style.borderColor='#6ee7b7';this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 10px rgba(16,185,129,.15)'"
                    onmouseout="this.style.background='#ffffff';this.style.borderColor='#a7f3d0';this.style.transform='translateY(0)';this.style.boxShadow='0 1px 2px rgba(15,23,42,.05)'">
                    <svg style="width:1rem;height:1rem;flex-shrink:0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Export
                </a>
                @endcan_perm

                <a href="{{ route('employees.import.form') }}"
                    style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1rem;border-radius:.75rem;font-size:.875rem;font-weight:600;background:#ffffff;color:#475569;border:1px solid #e2e8f0;text-decoration:none;box-shadow:0 1px 2px rgba(15,23,42,.05);transition:all .2s ease;white-space:nowrap;"
                    onmouseover="this.style.background='#f8fafc';this.style.borderColor='#cbd5e1';this.style.color='#0f172a';this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 10px rgba(15,23,42,.08)'"
                    onmouseout="this.style.background='#ffffff';this.style.borderColor='#e2e8f0';this.style.color='#475569';this.style.transform='translateY(0)';this.style.boxShadow='0 1px 2px rgba(15,23,42,.05)'">
                    <svg style="width:1rem;height:1rem;flex-shrink:0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                    Import
                </a>

                <a href="{{ route('employees.create') }}"
                    style="display:inline-flex;align-items:center;gap:.5rem;padding:.625rem 1rem;border-radius:.75rem;font-size:.875rem;font-weight:600;background:linear-gradient(135deg,#10b981,#059669);color:#ffffff;border:1px solid #059669;text-decoration:none;box-shadow:0 4px 12px rgba(16,185,129,.35);transition:all .2s ease;white-space:nowrap;"
                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 18px rgba(16,185,129,.45)'"
                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 12px rgba(16,185,129,.35)'">
                    <svg style="width:1rem;height:1rem;flex-shrink:0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add Employee
                </a>

            </div>
            @endcan_perm
        @endif
    </div>

    {{-- ═══════════════════ CARD ═══════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Filter Form --}}
        <form method="GET"
            style="padding:1rem;border-bottom:1px solid #f1f5f9;display:flex;flex-wrap:wrap;align-items:flex-end;gap:.5rem;">
            <div style="flex:1;min-width:200px;">
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Search ID, name, email, phone…" class="emp-filter-input">
            </div>

            <div style="width:11rem;">
                <select name="department_id" class="emp-filter-select">
                    <option value="">Department</option>
                    @foreach ($departments as $dept)
                        @php
                            $deptId = is_array($dept) ? $dept['id'] ?? '' : $dept->id ?? $dept;
                            $deptName = is_array($dept) ? $dept['name'] ?? '' : $dept->name ?? $dept;
                        @endphp
                        <option value="{{ $deptId }}" @selected((string) request('department_id') === (string) $deptId)>
                            {{ $deptName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="width:11rem;">
                <select name="status_id" class="emp-filter-select">
                    <option value="">Status</option>
                    @foreach ($statuses as $status)
                        @php
                            $statusId = is_array($status) ? $status['id'] ?? '' : $status->id ?? $status;
                            $statusName = is_array($status) ? $status['name'] ?? '' : $status->name ?? $status;
                        @endphp
                        <option value="{{ $statusId }}" @selected((string) request('status_id') === (string) $statusId)>
                            {{ $statusName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="emp-filter-btn emp-filter-btn-search">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                Search
            </button>

            <a href="{{ route('employees.index') }}" class="emp-filter-btn emp-filter-btn-reset">
                Reset
            </a>
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="emp-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>ID</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Status</th>
                        <th>Hire Date</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $emp)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:.75rem;">
                                    <span class="emp-table-avatar">
                                        @if ($emp->profile_photo)
                                            <img src="{{ route('employees.photo', $emp) }}" alt="{{ $emp->full_name }}">
                                        @else
                                            {{ strtoupper(substr($emp->full_name, 0, 1)) }}
                                        @endif
                                    </span>
                                    <div>
                                        <a href="{{ route('employees.show', $emp) }}" class="emp-link">
                                            {{ $emp->full_name }}
                                        </a>
                                        <div class="emp-email">
                                            {{ $emp->company_email ?: $emp->personal_email ?: '—' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-family: ui-monospace, monospace;font-size:.75rem;color:#475569;">
                                {{ $emp->employee_id }}
                            </td>
                            <td style="color:#475569;">
                                {{ $emp->department?->name ?? '—' }}
                            </td>
                            <td style="color:#475569;">
                                {{ $emp->position?->name ?? ($emp->job_title ?? '—') }}
                            </td>
                            <td>
                                @if ($emp->employmentStatus)
                                    @php
                                        $statusStyle = match ($emp->employmentStatus->code) {
                                            'active' => 'background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;',
                                            'probation' => 'background:#fffbeb;color:#b45309;border:1px solid #fde68a;',
                                            'resigned' => 'background:#f0f9ff;color:#0369a1;border:1px solid #bae6fd;',
                                            'terminated'
                                                => 'background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;',
                                            default => 'background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;',
                                        };
                                    @endphp
                                    <span
                                        style="display:inline-flex;align-items:center;gap:.375rem;padding:.25rem .625rem;border-radius:9999px;font-size:.75rem;font-weight:600;{{ $statusStyle }}">
                                        <span
                                            style="width:.375rem;height:.375rem;border-radius:9999px;background:currentColor;"></span>
                                        {{ $emp->employmentStatus->name }}
                                    </span>
                                @else
                                    <span style="color:#94a3b8;">—</span>
                                @endif
                            </td>
                            <td style="color:#475569;">
                                {{ $emp->hire_date?->format('d M Y') ?? '—' }}
                            </td>
                            <td style="text-align:right;">
                                <div class="emp-row-actions">
                                    <a href="{{ route('employees.show', $emp) }}" class="emp-row-btn emp-row-btn-view">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        View
                                    </a>
                                    @if (auth()->user()->hasPermission('employees.edit'))
                                        <a href="{{ route('employees.edit', $emp) }}" class="emp-row-btn emp-row-btn-edit">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                            </svg>
                                            Edit
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:3rem 1rem;text-align:center;">
                                <div style="display:flex;flex-direction:column;align-items:center;gap:.75rem;">
                                    <div
                                        style="width:3.5rem;height:3.5rem;border-radius:1rem;background:#ecfdf5;display:flex;align-items:center;justify-content:center;color:#10b981;">
                                        <svg style="width:1.75rem;height:1.75rem" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                        </svg>
                                    </div>
                                    <div style="font-size:1rem;font-weight:700;color:#1e293b;">No employees found</div>
                                    <div style="font-size:.875rem;color:#64748b;">Try adjusting your search or add a new
                                        employee.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if (method_exists($employees, 'hasPages') && $employees->hasPages())
            <div style="padding:1rem;border-top:1px solid #f1f5f9;">
                <x-pagination :paginator="$employees" />
            </div>
        @endif
    </div>
@endsection
