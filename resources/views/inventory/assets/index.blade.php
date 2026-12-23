@extends('layouts.app')

@section('title', 'Assets')

@section('content')
    @php $breadcrumbs = ['Inventory' => null, 'Assets' => null]; @endphp

    <style>
        /* ─── Page header ─── */
        .asset-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .asset-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.3;
        }

        .asset-subtitle {
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: 0.25rem;
        }

        .asset-subtitle strong {
            color: #047857;
            font-weight: 700;
        }

        /* ─── Add button ─── */
        .asset-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
            transition: all 0.2s ease;
            white-space: nowrap;
            border: 1px solid #059669;
            cursor: pointer;
        }

        .asset-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.45);
        }

        .asset-btn-primary svg {
            width: 1rem;
            height: 1rem;
        }

        /* ─── KPI cards ─── */
        .asset-kpi-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }

        @media (min-width: 1024px) {
            .asset-kpi-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        .asset-kpi {
            position: relative;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1rem 1.125rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .asset-kpi:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        .asset-kpi::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
        }

        .asset-kpi-indigo::before {
            background: linear-gradient(90deg, #6366f1, #4f46e5);
        }

        .asset-kpi-emerald::before {
            background: linear-gradient(90deg, #10b981, #059669);
        }

        .asset-kpi-amber::before {
            background: linear-gradient(90deg, #f59e0b, #d97706);
        }

        .asset-kpi-sky::before {
            background: linear-gradient(90deg, #0ea5e9, #0284c7);
        }

        .asset-kpi-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .asset-kpi-label {
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
        }

        .asset-kpi-icon {
            width: 2rem;
            height: 2rem;
            border-radius: 0.625rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .asset-kpi-icon svg {
            width: 1rem;
            height: 1rem;
        }

        .asset-kpi-indigo .asset-kpi-icon {
            background: #eef2ff;
            color: #4f46e5;
        }

        .asset-kpi-emerald .asset-kpi-icon {
            background: #ecfdf5;
            color: #059669;
        }

        .asset-kpi-amber .asset-kpi-icon {
            background: #fffbeb;
            color: #d97706;
        }

        .asset-kpi-sky .asset-kpi-icon {
            background: #f0f9ff;
            color: #0284c7;
        }

        .asset-kpi-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }

        .asset-kpi-indigo .asset-kpi-value {
            color: #4f46e5;
        }

        .asset-kpi-emerald .asset-kpi-value {
            color: #047857;
        }

        .asset-kpi-amber .asset-kpi-value {
            color: #b45309;
        }

        .asset-kpi-sky .asset-kpi-value {
            color: #0369a1;
        }

        /* ─── Card ─── */
        .asset-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        /* ─── Filter ─── */
        .asset-filter {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 0.5rem;
        }

        .asset-filter-input,
        .asset-filter-select {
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

        .asset-filter-select {
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            padding-right: 2.25rem;
        }

        .asset-filter-input::placeholder {
            color: #94a3b8;
        }

        .asset-filter-input:focus,
        .asset-filter-select:focus {
            border-color: #10b981;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12);
        }

        .asset-filter-btn {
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

        .asset-filter-btn svg {
            width: 1rem;
            height: 1rem;
        }

        .asset-filter-btn-search {
            background: #047857;
            color: #ffffff;
            border-color: #047857;
        }

        .asset-filter-btn-search:hover {
            background: #065f46;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(4, 120, 87, 0.25);
        }

        .asset-filter-btn-reset {
            background: #ffffff;
            color: #475569;
            border-color: #e2e8f0;
        }

        .asset-filter-btn-reset:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* ─── Table ─── */
        .asset-table {
            width: 100%;
            font-size: 0.875rem;
            border-collapse: separate;
            border-spacing: 0;
        }

        .asset-table thead th {
            background: #f8fafc;
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .asset-table tbody td {
            padding: 0.875rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .asset-table tbody tr {
            transition: background 0.15s ease;
        }

        .asset-table tbody tr:hover {
            background: #f0fdf4;
        }

        /* ─── Row content ─── */
        .asset-code {
            font-family: ui-monospace, monospace;
            font-size: 0.75rem;
            font-weight: 700;
            color: #047857;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            padding: 0.25rem 0.5rem;
            border-radius: 0.5rem;
            display: inline-block;
            white-space: nowrap;
        }

        .asset-desc {
            color: #334155;
            max-width: 20rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .asset-num {
            font-family: ui-monospace, monospace;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #0f172a;
            text-align: right;
            white-space: nowrap;
        }

        .asset-num-dep {
            color: #4f46e5;
        }

        .asset-muted {
            color: #64748b;
            font-size: 0.8125rem;
        }

        .asset-date {
            font-size: 0.75rem;
            color: #64748b;
            white-space: nowrap;
        }

        /* ─── Kratie badge ─── */
        .asset-badge-yes {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            white-space: nowrap;
        }

        .asset-badge-yes::before {
            content: "";
            width: 0.375rem;
            height: 0.375rem;
            border-radius: 9999px;
            background: #10b981;
        }

        .asset-badge-no {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .asset-badge-no::before {
            content: "";
            width: 0.375rem;
            height: 0.375rem;
            border-radius: 9999px;
            background: #94a3b8;
        }

        /* ─── Row buttons ─── */
        .asset-row-actions {
            display: inline-flex;
            gap: 0.375rem;
        }

        .asset-row-btn {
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

        .asset-row-btn svg {
            width: 0.875rem;
            height: 0.875rem;
        }

        .asset-row-btn-view {
            background: #ecfdf5;
            color: #047857;
            border-color: #d1fae5;
        }

        .asset-row-btn-view:hover {
            background: #d1fae5;
            color: #065f46;
        }

        .asset-row-btn-edit {
            background: #f8fafc;
            color: #475569;
            border-color: #e2e8f0;
        }

        .asset-row-btn-edit:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        /* ─── Empty ─── */
        .asset-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            padding: 3rem 1rem;
            text-align: center;
        }

        .asset-empty-icon {
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 1rem;
            background: #ecfdf5;
            color: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .asset-empty-icon svg {
            width: 1.75rem;
            height: 1.75rem;
        }

        .asset-empty-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e293b;
        }

        .asset-empty-sub {
            font-size: 0.875rem;
            color: #64748b;
        }
    </style>

    {{-- ═══════════════════ HEADER ═══════════════════ --}}
    <div class="asset-header">
        <div>
            <h2 class="asset-title">Assets</h2>
            <p class="asset-subtitle">
                {{ $totals['count'] }} asset(s) — Total cost:
                <strong>{{ number_format($totals['cost'], 2) }}</strong>
                · Depreciation Base:
                <strong>{{ number_format($totals['base'], 2) }}</strong>
            </p>
        </div>
        <a href="{{ route('inventory.assets.create') }}" class="asset-btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Add Asset
        </a>
    </div>

    {{-- ═══════════════════ KPI CARDS ═══════════════════ --}}
    <div class="asset-kpi-grid">
        {{-- Total Cost --}}
        <div class="asset-kpi asset-kpi-indigo">
            <div class="asset-kpi-head">
                <div class="asset-kpi-label">Total Cost</div>
                <div class="asset-kpi-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 21h19.5M4.5 21V5.25A2.25 2.25 0 016.75 3h10.5a2.25 2.25 0 012.25 2.25V21M9 7.5h6M9 11.25h6M9 15h6" />
                    </svg>
                </div>
            </div>
            <div class="asset-kpi-value">{{ number_format($totals['cost'], 0) }}</div>
        </div>

        {{-- Additions --}}
        <div class="asset-kpi asset-kpi-emerald">
            <div class="asset-kpi-head">
                <div class="asset-kpi-label">Additions</div>
                <div class="asset-kpi-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </div>
            </div>
            <div class="asset-kpi-value">{{ number_format($totals['additions'], 0) }}</div>
        </div>

        {{-- Accumulated PY --}}
        <div class="asset-kpi asset-kpi-amber">
            <div class="asset-kpi-head">
                <div class="asset-kpi-label">Accumulated PY</div>
                <div class="asset-kpi-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                </div>
            </div>
            <div class="asset-kpi-value">{{ number_format($totals['accumulated'], 0) }}</div>
        </div>

        {{-- Depreciation Base --}}
        <div class="asset-kpi asset-kpi-sky">
            <div class="asset-kpi-head">
                <div class="asset-kpi-label">Depreciation Base</div>
                <div class="asset-kpi-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                </div>
            </div>
            <div class="asset-kpi-value">{{ number_format($totals['base'], 0) }}</div>
        </div>
    </div>

    {{-- ═══════════════════ CARD ═══════════════════ --}}
    <div class="asset-card">

        {{-- Filter Form --}}
        <form method="GET" class="asset-filter">
            <div style="flex:1;min-width:200px;">
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Search code, description, ref no, user…" class="asset-filter-input">
            </div>

            <div style="width:10rem;">
                <select name="asset_class" class="asset-filter-select">
                    <option value="">Asset Class</option>
                    @foreach ($assetClasses as $ac)
                        @php
                            $acVal = is_array($ac) ? $ac['asset_class'] ?? '' : $ac->asset_class ?? $ac;
                        @endphp
                        <option value="{{ $acVal }}" @selected((string) request('asset_class') === (string) $acVal)>
                            {{ $acVal }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="width:11rem;">
                <select name="depreciation_method" class="asset-filter-select">
                    <option value="">Method</option>
                    @foreach ($methods as $m)
                        @php
                            $mVal = is_array($m) ? $m['value'] ?? $m : $m->value ?? $m;
                            $mLabel = is_array($m)
                                ? $m['label'] ?? $mVal
                                : (method_exists($m, 'label')
                                    ? $m->label()
                                    : $mVal);
                        @endphp
                        <option value="{{ $mVal }}" @selected((string) request('depreciation_method') === (string) $mVal)>
                            {{ $mLabel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="width:8rem;">
                <select name="kratie_protocol" class="asset-filter-select">
                    <option value="">Kratie</option>
                    <option value="1" @selected(request('kratie_protocol') === '1')>Yes</option>
                    <option value="0" @selected(request('kratie_protocol') === '0')>No</option>
                </select>
            </div>

            <div style="width:9rem;">
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="asset-filter-input"
                    title="From date">
            </div>

            <div style="width:9rem;">
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="asset-filter-input"
                    title="To date">
            </div>

            <button type="submit" class="asset-filter-btn asset-filter-btn-search">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                Filter
            </button>

            <a href="{{ route('inventory.assets.index') }}" class="asset-filter-btn asset-filter-btn-reset">
                Reset
            </a>
        </form>

        {{-- Table --}}
        <div style="overflow-x:auto;">
            <table class="asset-table">
                <thead>
                    <tr>
                        <th>Asset Code</th>
                        <th>Class</th>
                        <th>Description</th>
                        <th>Capitalized</th>
                        <th style="text-align:right;">Cost</th>
                        <th style="text-align:right;">Dep. Base</th>
                        <th>Kratie</th>
                        <th>Current User</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assets as $a)
                        <tr>
                            <td>
                                <span class="asset-code">{{ $a->asset_code }}</span>
                            </td>
                            <td class="asset-muted">{{ $a->asset_class }}</td>
                            <td>
                                <div class="asset-desc">{{ $a->description ?: '—' }}</div>
                            </td>
                            <td>
                                <span class="asset-date">{{ $a->date_of_capitalization?->format('d M Y') ?? '—' }}</span>
                            </td>
                            <td>
                                <div class="asset-num">{{ number_format((float) $a->cost_of_asset, 2) }}</div>
                            </td>
                            <td>
                                <div class="asset-num asset-num-dep">{{ number_format((float) $a->depreciation_base, 2) }}
                                </div>
                            </td>
                            <td>
                                @if ($a->kratie_protocol)
                                    <span class="asset-badge-yes">Yes</span>
                                @else
                                    <span class="asset-badge-no">No</span>
                                @endif
                            </td>
                            <td class="asset-muted">{{ $a->current_user_name ?: '—' }}</td>
                            <td style="text-align:right;">
                                <div class="asset-row-actions">
                                    <a href="{{ route('inventory.assets.show', $a) }}"
                                        class="asset-row-btn asset-row-btn-view">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        View
                                    </a>
                                    <a href="{{ route('inventory.assets.edit', $a) }}"
                                        class="asset-row-btn asset-row-btn-edit">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="asset-empty">
                                    <div class="asset-empty-icon">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 21h19.5M4.5 21V5.25A2.25 2.25 0 016.75 3h10.5a2.25 2.25 0 012.25 2.25V21M9 7.5h6M9 11.25h6M9 15h6" />
                                        </svg>
                                    </div>
                                    <div class="asset-empty-title">No assets found</div>
                                    <div class="asset-empty-sub">Try adjusting your filter or add a new asset.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if (method_exists($assets, 'hasPages') && $assets->hasPages())
            <div style="padding:1rem;border-top:1px solid #f1f5f9;">
                <x-pagination :paginator="$assets" />
            </div>
        @endif
    </div>
@endsection
