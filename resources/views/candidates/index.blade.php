@extends('layouts.app')

@section('title', 'Candidate Database')

@section('content')
    @php $breadcrumbs = ['Recruitment' => null, 'Candidates' => null]; @endphp

    <style>
        /* ─── Page header ─── */
        .cand-index-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .cand-index-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.3;
        }

        .cand-index-subtitle {
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: 0.25rem;
        }

        /* ─── Header buttons ─── */
        .cand-hdr-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .cand-hdr-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            white-space: nowrap;
            cursor: pointer;
        }

        .cand-hdr-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .cand-hdr-btn-secondary {
            background: #ffffff;
            color: #475569;
            border-color: #e2e8f0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        }

        .cand-hdr-btn-secondary:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
            transform: translateY(-1px);
        }

        .cand-hdr-btn-primary {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border-color: #059669;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        }

        .cand-hdr-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.45);
        }

        /* ─── Table wrapper ─── */
        .cand-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        /* ─── Filter bar ─── */
        .cand-filter {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 0.5rem;
        }

        .cand-filter-input,
        .cand-filter-select {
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

        .cand-filter-select {
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            padding-right: 2.25rem;
        }

        .cand-filter-input::placeholder {
            color: #94a3b8;
        }

        .cand-filter-input:focus,
        .cand-filter-select:focus {
            border-color: #10b981;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12);
        }

        .cand-filter-btn {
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

        .cand-filter-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .cand-filter-btn-search {
            background: #047857;
            color: #ffffff;
            border-color: #047857;
        }

        .cand-filter-btn-search:hover {
            background: #065f46;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(4, 120, 87, 0.25);
        }

        .cand-filter-btn-reset {
            background: #ffffff;
            color: #475569;
            border-color: #e2e8f0;
        }

        .cand-filter-btn-reset:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* ─── Table ─── */
        .cand-table {
            width: 100%;
            font-size: 0.875rem;
            border-collapse: separate;
            border-spacing: 0;
        }

        .cand-table thead th {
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

        .cand-table tbody td {
            padding: 0.875rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .cand-table tbody tr {
            transition: background 0.15s ease;
        }

        .cand-table tbody tr:hover {
            background: #f0fdf4;
        }

        /* ─── Avatar ─── */
        .cand-row-avatar {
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

        .cand-row-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ─── Row links ─── */
        .cand-link {
            font-weight: 600;
            color: #1e293b;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .cand-link:hover {
            color: #047857;
        }

        .cand-code {
            font-size: 0.6875rem;
            font-family: ui-monospace, monospace;
            color: #64748b;
            margin-top: 0.125rem;
        }

        /* ─── Row buttons ─── */
        .cand-row-actions {
            display: inline-flex;
            gap: 0.375rem;
        }

        .cand-row-btn {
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

        .cand-row-btn svg {
            width: 0.875rem;
            height: 0.875rem;
            flex-shrink: 0;
        }

        .cand-row-btn-view {
            background: #ecfdf5;
            color: #047857;
            border-color: #d1fae5;
        }

        .cand-row-btn-view:hover {
            background: #d1fae5;
            color: #065f46;
        }

        .cand-row-btn-edit {
            background: #f8fafc;
            color: #475569;
            border-color: #e2e8f0;
        }

        .cand-row-btn-edit:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        /* ─── Empty ─── */
        .cand-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            padding: 3rem 1rem;
            text-align: center;
        }

        .cand-empty-icon {
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 1rem;
            background: #ecfdf5;
            color: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cand-empty-icon svg {
            width: 1.75rem;
            height: 1.75rem;
        }

        .cand-empty-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e293b;
        }

        .cand-empty-sub {
            font-size: 0.875rem;
            color: #64748b;
        }
    </style>

    {{-- ═══════════════════ HEADER ═══════════════════ --}}
    <div class="cand-index-header">
        <div>
            <h2 class="cand-index-title">Candidate Database</h2>
            <p class="cand-index-subtitle">{{ $candidates->total() }} candidate(s) found</p>
        </div>
        <div class="cand-hdr-actions">
            <a href="{{ route('candidates.pipeline') }}" class="cand-hdr-btn cand-hdr-btn-secondary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
                Pipeline View
            </a>
            @if (auth()->user()->hasPermission('candidates.create'))
                <a href="{{ route('candidates.create') }}" class="cand-hdr-btn cand-hdr-btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add Candidate
                </a>
            @endif
        </div>
    </div>

    {{-- ═══════════════════ CARD ═══════════════════ --}}
    <div class="cand-card">

        {{-- Filter Form --}}
        <form method="GET" class="cand-filter">
            <div style="flex:1;min-width:200px;">
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Search name, email, phone, position…" class="cand-filter-input">
            </div>

            <div style="width:11rem;">
                <select name="status" class="cand-filter-select">
                    <option value="">All status</option>
                    @foreach ($statuses as $s)
                        @php
                            $statusValue = $s->value ?? $s;
                            $statusLabel = method_exists($s, 'label') ? $s->label() : ucfirst($statusValue);
                        @endphp
                        <option value="{{ $statusValue }}" @selected((string) request('status') === (string) $statusValue)>
                            {{ $statusLabel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="width:11rem;">
                <select name="department_id" class="cand-filter-select">
                    <option value="">All departments</option>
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

            <button type="submit" class="cand-filter-btn cand-filter-btn-search">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                Search
            </button>

            <a href="{{ route('candidates.index') }}" class="cand-filter-btn cand-filter-btn-reset">
                Reset
            </a>
        </form>

        {{-- Table --}}
        <div style="overflow-x:auto;">
            <table class="cand-table">
                <thead>
                    <tr>
                        <th>Candidate</th>
                        <th>Position Applied</th>
                        <th>Department</th>
                        <th>Applied Date</th>
                        <th>Status</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($candidates as $c)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:.75rem;">
                                    <span class="cand-row-avatar">
                                        @if ($c->profile_photo)
                                            <img src="{{ route('candidates.photo', $c) }}" alt="{{ $c->full_name }}">
                                        @else
                                            {{ strtoupper(substr($c->full_name, 0, 1)) }}
                                        @endif
                                    </span>
                                    <div>
                                        <a href="{{ route('candidates.show', $c) }}" class="cand-link">
                                            {{ $c->full_name }}
                                        </a>
                                        <div class="cand-code">{{ $c->candidate_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="color:#475569;">
                                {{ $c->position_applied ?: '—' }}
                            </td>
                            <td style="color:#475569;">
                                {{ $c->department?->name ?? '—' }}
                            </td>
                            <td style="color:#64748b;font-size:.75rem;">
                                {{ $c->application_date?->format('d M Y') ?? '—' }}
                            </td>
                            <td>
                                @php $st = \App\Enums\CandidateStatus::tryFrom($c->status); @endphp
                                @if ($st)
                                    @php
                                        $statusStyle = match ($st->value ?? $c->status) {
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
                                        {{ $st->label() }}
                                    </span>
                                @else
                                    <span style="color:#94a3b8;">—</span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <div class="cand-row-actions">
                                    <a href="{{ route('candidates.show', $c) }}" class="cand-row-btn cand-row-btn-view">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        View
                                    </a>
                                    @if (auth()->user()->hasPermission('candidates.edit'))
                                        <a href="{{ route('candidates.edit', $c) }}"
                                            class="cand-row-btn cand-row-btn-edit">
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
                            <td colspan="6">
                                <div class="cand-empty">
                                    <div class="cand-empty-icon">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                        </svg>
                                    </div>
                                    <div class="cand-empty-title">No candidates found</div>
                                    <div class="cand-empty-sub">Try adjusting your search or add a new candidate.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if (method_exists($candidates, 'hasPages') && $candidates->hasPages())
            <div style="padding:1rem;border-top:1px solid #f1f5f9;">
                <x-pagination :paginator="$candidates" />
            </div>
        @endif
    </div>
@endsection
