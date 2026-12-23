@extends('layouts.app')

@section('title', $employee->full_name)

@section('content')
    @php
        $tab = request('tab', 'profile');
        $tabs = [
            'profile' => ['label' => 'Profile'],
            'education' => ['label' => 'Education', 'count' => $employee->educations->count()],
            'experience' => ['label' => 'Work Experience', 'count' => $employee->workExperiences->count()],
            'emergency' => ['label' => 'Emergency Contacts', 'count' => $employee->emergencyContacts->count()],
            'dependents' => ['label' => 'Dependents', 'count' => $employee->dependents->count()],
            'documents' => ['label' => 'Documents', 'count' => $employee->documents->count()],
        ];
    @endphp

    <style>
        /* ─── Avatar ─── */
        .emp-avatar {
            position: relative;
            flex-shrink: 0;
            width: 5rem;
            height: 5rem;
            border-radius: 1rem;
            background: linear-gradient(135deg, #10b981 0%, #059669 50%, #0d9488 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.875rem;
            font-weight: 700;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.45), 0 0 0 4px #ffffff;
        }

        @media (min-width: 640px) {
            .emp-avatar {
                width: 6rem;
                height: 6rem;
            }
        }

        .emp-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* ─── Status dot ─── */
        .emp-status-dot {
            position: absolute;
            bottom: -0.25rem;
            right: -0.25rem;
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 9999px;
            border: 4px solid #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .emp-status-dot.active {
            background: #10b981;
        }

        .emp-status-dot.probation {
            background: #f59e0b;
        }

        .emp-status-dot.resigned {
            background: #0ea5e9;
        }

        .emp-status-dot.terminated {
            background: #f43f5e;
        }

        .emp-status-dot.default {
            background: #94a3b8;
        }

        /* ─── Action buttons wrapper ─── */
        .emp-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            flex-shrink: 0;
            align-self: center;
        }

        .emp-actions form {
            margin: 0;
            display: inline-flex;
        }

        .emp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            height: 40px;
            padding: 0 1rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            font-family: inherit;
            line-height: 1;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            background: #ffffff;
            color: #334155;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            white-space: nowrap;
        }

        .emp-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .emp-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
        }

        .emp-btn:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }

        .emp-btn:active {
            transform: translateY(0);
        }

        /* ─── Tabs ─── */
        .emp-tab {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0.75rem;
            white-space: nowrap;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            color: #64748b;
        }

        .emp-tab:hover {
            color: #1e293b;
            background: #f8fafc;
        }

        .emp-tab.active {
            background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 100%);
            color: #047857;
            border-color: #d1fae5;
            box-shadow: 0 1px 3px rgba(16, 185, 129, 0.1);
        }

        .emp-tab-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 9999px;
            font-size: 10px;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
        }

        .emp-tab.active .emp-tab-count {
            background: #059669;
            color: #ffffff;
        }

        /* ─── Accommodation pill ─── */
        .emp-accom-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .emp-accom-inside {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .emp-accom-outside {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }
    </style>

    {{-- ═════════════════ BREADCRUMB ═════════════════ --}}
    <nav class="flex items-center gap-1.5 text-sm text-slate-500 mb-4">
        <a href="{{ route('employees.index') }}" class="hover:text-emerald-700 transition-colors">Employees</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
        </svg>
        <span class="text-slate-800 font-medium truncate">{{ $employee->full_name }}</span>
    </nav>

    {{-- ═════════════════ HERO HEADER ═════════════════ --}}
    <div
        class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-white via-emerald-50/60 to-white shadow-lg shadow-emerald-500/5">
        <div class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-emerald-200/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-teal-200/20 blur-3xl"></div>
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 via-emerald-600 to-teal-600"></div>

        <div class="relative p-6 sm:p-7">
            <div class="flex flex-col lg:flex-row lg:items-center gap-5">

                {{-- Avatar --}}
                <div class="relative flex-shrink-0">
                    <div class="emp-avatar">
                        @if ($employee->profile_photo)
                            <img src="{{ route('employees.photo', $employee) }}" alt="{{ $employee->full_name }}">
                        @else
                            {{ strtoupper(substr($employee->full_name, 0, 1)) }}
                        @endif
                    </div>
                    @if ($employee->employmentStatus)
                        @php
                            $statusClass = match ($employee->employmentStatus->code) {
                                'active' => 'active',
                                'probation' => 'probation',
                                'resigned' => 'resigned',
                                'terminated' => 'terminated',
                                default => 'default',
                            };
                        @endphp
                        <span class="emp-status-dot {{ $statusClass }}"
                            title="{{ $employee->employmentStatus->name }}"></span>
                    @endif
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 truncate">{{ $employee->full_name }}
                        </h1>
                        @if ($employee->employmentStatus)
                            <x-badge :color="match ($employee->employmentStatus->code) {
                                'active' => 'success',
                                'probation' => 'warning',
                                'resigned' => 'info',
                                'terminated' => 'danger',
                                default => 'slate',
                            }">{{ $employee->employmentStatus->name }}</x-badge>
                        @endif
                    </div>

                    <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-slate-600">
                        <span
                            class="inline-flex items-center gap-1.5 font-mono text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-md text-xs font-semibold">
                            {{ $employee->employee_id }}
                        </span>

                        @if ($employee->department)
                            <span class="inline-flex items-center gap-1.5">
                                {{ $employee->department->name }}
                            </span>
                        @endif

                        @if ($employee->department && $employee->position)
                            <span class="text-slate-300">·</span>
                        @endif

                        @if ($employee->position)
                            <span class="inline-flex items-center gap-1.5">
                                {{ $employee->position->name }}
                            </span>
                        @endif

                        {{-- ▼ ស្នាក់នៅ (Accommodation) — hero badge ▼ --}}
                        @if ($employee->accommodation)
                            <span class="text-slate-300">·</span>
                            @if ($employee->accommodation === 'inside')
                                <span class="emp-accom-pill emp-accom-inside">🏢 ស្នាក់ក្នុងក្រុមហ៊ុន</span>
                            @elseif ($employee->accommodation === 'outside')
                                <span class="emp-accom-pill emp-accom-outside">🏠 ស្នាក់ក្រៅក្រុមហ៊ុន</span>
                            @endif
                        @endif
                        {{-- ▲ end accommodation ▲ --}}
                    </div>
                </div>

                {{-- Actions --}}
                <div class="emp-actions">
                    <a href="{{ route('employees.print-application', $employee) }}" target="_blank" class="emp-btn">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                        </svg>
                        Print Application
                    </a>

                    <a href="{{ route('employees.edit', $employee) }}" class="emp-btn">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                        Edit
                    </a>

                    <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                        onsubmit="return confirm('Delete this employee? This action soft-deletes the record.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="emp-btn">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ═════════════════ TABS ═════════════════ --}}
    <div class="mt-5 bg-white rounded-2xl border border-slate-200 shadow-sm">
        <div class="px-2 sm:px-3 pt-2">
            <nav class="flex gap-1 overflow-x-auto pb-0.5" style="scrollbar-width: thin;">
                @foreach ($tabs as $key => $meta)
                    @php $isActive = $tab === $key; @endphp
                    <a href="{{ route('employees.show', $employee) . '?tab=' . $key }}"
                        class="emp-tab {{ $isActive ? 'active' : '' }}">
                        <span>{{ $meta['label'] }}</span>
                        @if (isset($meta['count']))
                            <span class="emp-tab-count">{{ $meta['count'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>

        <div class="p-5 sm:p-6">
            @if ($tab === 'profile')
                @include('employees.tabs.profile')
            @elseif ($tab === 'education')
                @include('employees.tabs.education')
            @elseif ($tab === 'experience')
                @include('employees.tabs.experience')
            @elseif ($tab === 'emergency')
                @include('employees.tabs.emergency')
            @elseif ($tab === 'dependents')
                @include('employees.tabs.dependents')
            @elseif ($tab === 'documents')
                @include('employees.tabs.documents')
            @endif
        </div>
    </div>
@endsection
