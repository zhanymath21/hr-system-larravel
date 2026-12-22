@extends('layouts.app')

@section('title', 'Add Candidate')

@section('content')
    @php
        $breadcrumbs = [
            'Recruitment' => route('candidates.index'),
            'Add Candidate' => null,
        ];
    @endphp

    <style>
        .cand-page-header {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            margin-bottom: 1.25rem;
        }

        .cand-page-icon {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 0.875rem;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
            flex-shrink: 0;
        }

        .cand-page-icon svg {
            width: 1.375rem;
            height: 1.375rem;
        }

        .cand-page-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.3;
        }

        .cand-page-subtitle {
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: 0.125rem;
        }

        .cand-alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            color: #991b1b;
            border-radius: 0.75rem;
            padding: 0.875rem 1rem;
            margin-bottom: 1rem;
            font-size: 0.8125rem;
            line-height: 1.5;
        }

        .cand-alert-error strong {
            color: #7f1d1d;
            display: block;
            margin-bottom: 0.25rem;
        }

        .cand-alert-error ul {
            margin: 0.25rem 0 0 0;
            padding-left: 1.25rem;
            list-style: disc;
        }

        .cand-alert-error li {
            margin-bottom: 0.125rem;
        }

        .cand-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.5rem;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid #f1f5f9;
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
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .cand-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .cand-btn-cancel {
            background: #ffffff;
            color: #475569;
            border-color: #e2e8f0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        }

        .cand-btn-cancel:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
            transform: translateY(-1px);
        }

        .cand-btn-submit {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border-color: #059669;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        }

        .cand-btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.45);
        }

        .cand-btn-submit:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25);
        }
    </style>

    {{-- ═══════════════════ HEADER ═══════════════════ --}}
    <div class="cand-page-header">
        <div class="cand-page-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
            </svg>
        </div>
        <div>
            <h2 class="cand-page-title">Add Candidate</h2>
            <p class="cand-page-subtitle">Candidate code will be auto-generated.</p>
        </div>
    </div>

    {{-- ═══════════════════ ERROR ALERT ═══════════════════ --}}
    @if ($errors->any())
        <div class="cand-alert-error">
            <strong>Please fix:</strong>
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ═══════════════════ FORM ═══════════════════ --}}
    <form method="POST" action="{{ route('candidates.store') }}">
        @csrf
        @include('candidates._form')

        <div class="cand-form-footer">
            <a href="{{ route('candidates.index') }}" class="cand-btn cand-btn-cancel">
                Cancel
            </a>
            <button type="submit" class="cand-btn cand-btn-submit">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                </svg>
                Create Candidate
            </button>
        </div>
    </form>
@endsection
