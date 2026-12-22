@extends('layouts.app')

@section('title', 'Recruitment Pipeline')

@section('content')
    @php $breadcrumbs = ['Recruitment' => route('candidates.index'), 'Pipeline' => null]; @endphp

    <style>
        /* ─── Page header ─── */
        .pipe-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .pipe-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.3;
        }

        .pipe-subtitle {
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: 0.25rem;
        }

        .pipe-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            white-space: nowrap;
        }

        .pipe-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
            transform: translateY(-1px);
        }

        .pipe-btn svg {
            width: 1rem;
            height: 1rem;
        }

        /* ─── Kanban board ─── */
        .pipe-board {
            overflow-x: auto;
            padding-bottom: 1rem;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .pipe-board::-webkit-scrollbar {
            height: 8px;
        }

        .pipe-board::-webkit-scrollbar-track {
            background: transparent;
        }

        .pipe-board::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

        .pipe-board::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .pipe-columns {
            display: flex;
            gap: 0.75rem;
            min-width: max-content;
            align-items: flex-start;
        }

        .pipe-col {
            width: 17rem;
            flex-shrink: 0;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .pipe-col-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1rem;
            background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
            border-bottom: 1px solid #ecfdf5;
        }

        .pipe-col-title-wrap {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 0;
        }

        .pipe-col-dot {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 9999px;
            flex-shrink: 0;
        }

        .pipe-col-title {
            font-size: 0.8125rem;
            font-weight: 700;
            color: #064e3b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pipe-col-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 1.5rem;
            height: 1.5rem;
            padding: 0 0.5rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 700;
            background: #ffffff;
            color: #047857;
            border: 1px solid #a7f3d0;
            box-shadow: 0 1px 2px rgba(16, 185, 129, 0.1);
            flex-shrink: 0;
        }

        .pipe-col-body {
            padding: 0.625rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            min-height: 8rem;
        }

        /* ─── Candidate card ─── */
        .pipe-card {
            display: block;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 0.75rem 0.875rem;
            text-decoration: none;
            transition: all 0.2s ease;
            position: relative;
        }

        .pipe-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0.75rem;
            bottom: 0.75rem;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: #10b981;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .pipe-card:hover {
            border-color: #6ee7b7;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
            transform: translateY(-1px);
        }

        .pipe-card:hover::before {
            opacity: 1;
        }

        .pipe-card-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pipe-card-pos {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 0.125rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pipe-card-meta {
            display: flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.6875rem;
            color: #94a3b8;
            margin-top: 0.5rem;
        }

        .pipe-card-meta svg {
            width: 0.75rem;
            height: 0.75rem;
            flex-shrink: 0;
        }

        .pipe-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 0.75rem;
            gap: 0.5rem;
            color: #94a3b8;
            font-size: 0.75rem;
        }

        .pipe-empty-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #cbd5e1;
        }

        .pipe-empty-icon svg {
            width: 1.25rem;
            height: 1.25rem;
        }

        /* ─── Column color accents (dot per stage) ─── */
        .dot-new {
            background: #3b82f6;
        }

        .dot-screening {
            background: #f59e0b;
        }

        .dot-interview {
            background: #8b5cf6;
        }

        .dot-offer {
            background: #0ea5e9;
        }

        .dot-hired {
            background: #10b981;
        }

        .dot-rejected {
            background: #ef4444;
        }

        .dot-talent {
            background: #64748b;
        }

        .dot-default {
            background: #94a3b8;
        }
    </style>

    {{-- ═══════════════════ HEADER ═══════════════════ --}}
    <div class="pipe-header">
        <div>
            <h2 class="pipe-title">Recruitment Pipeline</h2>
            <p class="pipe-subtitle">Drag to update status (or use the buttons on each card)</p>
        </div>
        <a href="{{ route('candidates.index') }}" class="pipe-btn">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
            List View
        </a>
    </div>

    {{-- ═══════════════════ KANBAN ═══════════════════ --}}
    <div class="pipe-board">
        <div class="pipe-columns">
            @foreach ($columns as $status => $col)
                @php
                    $dotClass = match (true) {
                        str_contains(strtolower($status), 'new') => 'dot-new',
                        str_contains(strtolower($status), 'screen') => 'dot-screening',
                        str_contains(strtolower($status), 'interview') => 'dot-interview',
                        str_contains(strtolower($status), 'offer') => 'dot-offer',
                        str_contains(strtolower($status), 'hired') => 'dot-hired',
                        str_contains(strtolower($status), 'reject') => 'dot-rejected',
                        str_contains(strtolower($status), 'talent') => 'dot-talent',
                        default => 'dot-default',
                    };
                @endphp

                <div class="pipe-col">
                    {{-- Column header --}}
                    <div class="pipe-col-header">
                        <div class="pipe-col-title-wrap">
                            <span class="pipe-col-dot {{ $dotClass }}"></span>
                            <span class="pipe-col-title">{{ $col['label'] }}</span>
                        </div>
                        <span class="pipe-col-count">{{ $col['count'] }}</span>
                    </div>

                    {{-- Cards --}}
                    <div class="pipe-col-body">
                        @forelse ($col['items'] as $c)
                            <a href="{{ route('candidates.show', $c) }}" class="pipe-card">
                                <div class="pipe-card-name">{{ $c->full_name }}</div>
                                <div class="pipe-card-pos">{{ $c->position_applied ?: '—' }}</div>
                                <div class="pipe-card-meta">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                    </svg>
                                    {{ $c->application_date?->format('d M Y') ?? '—' }}
                                </div>
                            </a>
                        @empty
                            <div class="pipe-empty">
                                <div class="pipe-empty-icon">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                    </svg>
                                </div>
                                Empty
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
