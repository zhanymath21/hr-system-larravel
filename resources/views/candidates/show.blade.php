@extends('layouts.app')

@section('title', $candidate->full_name)

@section('content')
    @php
        $breadcrumbs = [
            'Recruitment' => route('candidates.index'),
            $candidate->full_name => null,
        ];
        $tab = request('tab', 'profile');
        $status = \App\Enums\CandidateStatus::tryFrom($candidate->status);
        $tabs = [
            'profile' => ['label' => 'Profile', 'icon' => 'user'],
            'education' => [
                'label' => 'Education',
                'icon' => 'academic-cap',
                'count' => $candidate->educations->count(),
            ],
            'experience' => [
                'label' => 'Work Experience',
                'icon' => 'briefcase',
                'count' => $candidate->workExperiences->count(),
            ],
            'documents' => [
                'label' => 'Documents',
                'icon' => 'document-text',
                'count' => $candidate->documents->count(),
            ],
            'interviews' => ['label' => 'Interviews', 'icon' => 'chat', 'count' => $candidate->interviews->count()],
            'history' => ['label' => 'Status History', 'icon' => 'clock'],
        ];
    @endphp

    <style>
        /* ─── Hero header ─── */
        .cand-hero {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            border: 1px solid #d1fae5;
            background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 50%, #ffffff 100%);
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.08);
        }

        .cand-hero-blob-1 {
            position: absolute;
            top: -6rem;
            right: -6rem;
            width: 16rem;
            height: 16rem;
            border-radius: 9999px;
            background: rgba(167, 243, 208, 0.35);
            filter: blur(60px);
            pointer-events: none;
        }

        .cand-hero-blob-2 {
            position: absolute;
            bottom: -6rem;
            left: -6rem;
            width: 16rem;
            height: 16rem;
            border-radius: 9999px;
            background: rgba(153, 246, 228, 0.25);
            filter: blur(60px);
            pointer-events: none;
        }

        .cand-hero-stripe {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981, #059669, #0d9488);
        }

        .cand-hero-inner {
            position: relative;
            padding: 1.5rem;
        }

        @media (min-width: 640px) {
            .cand-hero-inner {
                padding: 1.75rem;
            }
        }

        /* ─── Avatar ─── */
        .cand-avatar {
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
            box-shadow:
                0 10px 25px -5px rgba(16, 185, 129, 0.45),
                0 0 0 4px #ffffff;
        }

        .cand-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ─── Header info ─── */
        .cand-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.01em;
            line-height: 1.2;
            margin: 0;
        }

        .cand-meta-row {
            margin-top: 0.5rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            color: #475569;
        }

        .cand-code-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            font-family: ui-monospace, monospace;
            font-size: 0.6875rem;
            font-weight: 700;
            color: #047857;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            padding: 0.25rem 0.625rem;
            border-radius: 0.5rem;
        }

        .cand-meta-sep {
            color: #cbd5e1;
        }

        /* ─── Action buttons ─── */
        .cand-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            flex-shrink: 0;
        }

        .cand-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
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

        .cand-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .cand-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
        }

        .cand-btn:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }

        /* Convert — emerald solid (primary CTA) */
        .cand-btn-convert {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border-color: #059669;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        }

        .cand-btn-convert:hover {
            background: linear-gradient(135deg, #059669, #047857);
            color: #ffffff;
            border-color: #047857;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.45);
        }

        /* Delete — red outline */
        .cand-btn-delete {
            color: #b91c1c;
            border-color: #fecaca;
        }

        .cand-btn-delete:hover {
            background: #fef2f2;
            border-color: #f87171;
            color: #991b1b;
        }

        .cand-btn-delete:focus {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15);
        }

        /* ─── Tabs ─── */
        .cand-tabs-wrap {
            margin-top: 1.25rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .cand-tabs-nav {
            display: flex;
            gap: 0.25rem;
            overflow-x: auto;
            padding: 0.5rem 0.5rem 0;
            scrollbar-width: thin;
        }

        .cand-tab {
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

        .cand-tab:hover {
            color: #1e293b;
            background: #f8fafc;
        }

        .cand-tab.active {
            background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 100%);
            color: #047857;
            border-color: #d1fae5;
            box-shadow: 0 1px 3px rgba(16, 185, 129, 0.1);
        }

        .cand-tab svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .cand-tab-count {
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
            transition: all 0.2s ease;
        }

        .cand-tab.active .cand-tab-count {
            background: #059669;
            color: #ffffff;
        }

        .cand-tab:hover .cand-tab-count {
            background: #e2e8f0;
        }

        .cand-tab.active:hover .cand-tab-count {
            background: #047857;
        }

        .cand-tabs-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
        }

        .cand-tabs-body {
            padding: 1.25rem;
        }

        @media (min-width: 640px) {
            .cand-tabs-body {
                padding: 1.5rem;
            }
        }

        /* ─── Breadcrumb ─── */
        .cand-crumb {
            display: flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 1rem;
        }

        .cand-crumb a {
            color: #64748b;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .cand-crumb a:hover {
            color: #047857;
        }

        .cand-crumb svg {
            width: 1rem;
            height: 1rem;
            color: #cbd5e1;
        }

        .cand-crumb-current {
            color: #0f172a;
            font-weight: 600;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>

    {{-- ═══════════════════ BREADCRUMB ═══════════════════ --}}
    <nav class="cand-crumb">
        <a href="{{ route('candidates.index') }}">Recruitment</a>
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
        </svg>
        <span class="cand-crumb-current">{{ $candidate->full_name }}</span>
    </nav>

    {{-- ═══════════════════ HERO HEADER ═══════════════════ --}}
    <div class="cand-hero">
        <div class="cand-hero-stripe"></div>
        <div class="cand-hero-blob-1"></div>
        <div class="cand-hero-blob-2"></div>

        <div class="cand-hero-inner">
            <div style="display:flex;flex-direction:column;gap:1.25rem;" class="sm:flex-row sm:items-center">

                {{-- Avatar --}}
                <div class="cand-avatar">
                    @if ($candidate->profile_photo)
                        <img src="{{ route('candidates.photo', $candidate) }}" alt="{{ $candidate->full_name }}">
                    @else
                        {{ strtoupper(substr($candidate->full_name, 0, 1)) }}
                    @endif
                </div>

                {{-- Info --}}
                <div style="flex:1;min-width:0;">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.5rem;">
                        <h1 class="cand-title">{{ $candidate->full_name }}</h1>
                        @if ($status)
                            @php
                                $statusStyle = match ($status->value ?? $candidate->status) {
                                    'new' => 'background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;',
                                    'screening' => 'background:#fffbeb;color:#b45309;border:1px solid #fde68a;',
                                    'interview' => 'background:#f5f3ff;color:#6d28d9;border:1px solid #ddd6fe;',
                                    'offer' => 'background:#f0f9ff;color:#0369a1;border:1px solid #bae6fd;',
                                    'hired' => 'background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;',
                                    'rejected' => 'background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;',
                                    default => 'background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;',
                                };
                            @endphp
                            <span
                                style="display:inline-flex;align-items:center;gap:.375rem;padding:.25rem .625rem;border-radius:9999px;font-size:.75rem;font-weight:600;{{ $statusStyle }}">
                                <span
                                    style="width:.375rem;height:.375rem;border-radius:9999px;background:currentColor;"></span>
                                {{ $status->label() }}
                            </span>
                        @endif
                    </div>

                    <div class="cand-meta-row">
                        <span class="cand-code-pill">{{ $candidate->candidate_code }}</span>

                        @if ($candidate->position_applied)
                            <span class="cand-meta-sep">·</span>
                            <span style="display:inline-flex;align-items:center;gap:.375rem;">
                                <svg style="width:.875rem;height:.875rem;color:#94a3b8;" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20.25 14.15v4.098A2.25 2.25 0 0118 20.5h-1.5a2.25 2.25 0 01-2.25-2.25v-4.5a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25zM15.75 20.5H5.25a1.5 1.5 0 01-1.5-1.5V7.5a1.5 1.5 0 011.5-1.5h9.75a1.5 1.5 0 011.5 1.5v13z" />
                                </svg>
                                {{ $candidate->position_applied }}
                            </span>
                        @endif

                        @if ($candidate->department)
                            <span class="cand-meta-sep">·</span>
                            <span style="display:inline-flex;align-items:center;gap:.375rem;">
                                <svg style="width:.875rem;height:.875rem;color:#94a3b8;" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 21h19.5M4.5 21V5.25A2.25 2.25 0 016.75 3h10.5a2.25 2.25 0 012.25 2.25V21M9 7.5h6M9 11.25h6M9 15h6" />
                                </svg>
                                {{ $candidate->department->name }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Actions --}}
                <div class="cand-actions">
                    @if (!$candidate->converted_employee_id)
                        @if (auth()->user()->hasPermission('candidates.convert'))
                            <a href="{{ route('candidates.convert.form', $candidate) }}" class="cand-btn cand-btn-convert">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                                Convert to Employee
                            </a>
                        @endif
                    @else
                        <a href="{{ route('employees.show', $candidate->convertedEmployee) }}" class="cand-btn">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            View Employee
                        </a>
                    @endif

                    @if (auth()->user()->hasPermission('candidates.edit'))
                        <a href="{{ route('candidates.edit', $candidate) }}" class="cand-btn">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                            </svg>
                            Edit
                        </a>
                    @endif

                    @if (auth()->user()->hasPermission('candidates.delete'))
                        <form method="POST" action="{{ route('candidates.destroy', $candidate) }}"
                            onsubmit="return confirm('Delete this candidate?')" style="margin:0;display:inline-flex;">
                            @csrf @method('DELETE')
                            <button type="submit" class="cand-btn cand-btn-delete">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                                Delete
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════ TABS ═══════════════════ --}}
    <div class="cand-tabs-wrap">
        <nav class="cand-tabs-nav">
            @foreach ($tabs as $key => $meta)
                @php $isActive = $tab === $key; @endphp
                <a href="{{ route('candidates.show', $candidate) . '?tab=' . $key }}"
                    class="cand-tab {{ $isActive ? 'active' : '' }}">
                    @if (!empty($meta['icon']))
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            @switch($meta['icon'])
                                @case('user')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                @break

                                @case('academic-cap')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4.26 10.147a60.436 60.436 0 00-.491 6.187A2.115 2.115 0 004.8 18.54a49.872 49.872 0 009.34 0 2.115 2.115 0 001.03-2.207 60.302 60.302 0 00-.49-6.187m-10.42 0a3.002 3.002 0 01-1.077-2.058 3 3 0 013-2.95 3 3 0 013 2.95 3.002 3.002 0 01-1.077 2.058m10.42 0a3.002 3.002 0 001.077-2.058 3 3 0 00-3-2.95 3 3 0 00-3 2.95 3.002 3.002 0 001.077 2.058m-10.42 0a51.563 51.563 0 0010.42 0" />
                                @break

                                @case('briefcase')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20.25 14.15v4.098A2.25 2.25 0 0118 20.5h-1.5a2.25 2.25 0 01-2.25-2.25v-4.5a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25zM15.75 20.5H5.25a1.5 1.5 0 01-1.5-1.5V7.5a1.5 1.5 0 011.5-1.5h9.75a1.5 1.5 0 011.5 1.5v13z" />
                                @break

                                @case('document-text')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                @break

                                @case('chat')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                                @break

                                @case('clock')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                @break
                            @endswitch
                        </svg>
                    @endif
                    <span>{{ $meta['label'] }}</span>
                    @if (isset($meta['count']))
                        <span class="cand-tab-count">{{ $meta['count'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="cand-tabs-divider"></div>

        <div class="cand-tabs-body">
            @if ($tab === 'profile')
                @include('candidates.tabs.profile')
            @elseif ($tab === 'education')
                @include('candidates.tabs.education')
            @elseif ($tab === 'experience')
                @include('candidates.tabs.experience')
            @elseif ($tab === 'documents')
                @include('candidates.tabs.documents')
            @elseif ($tab === 'interviews')
                @include('candidates.tabs.interviews')
            @elseif ($tab === 'history')
                @include('candidates.tabs.history')
            @endif
        </div>
    </div>
@endsection
