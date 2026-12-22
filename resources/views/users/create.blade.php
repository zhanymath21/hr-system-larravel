@extends('layouts.app')

@section('title', 'Add User')

@section('content')
    @php $breadcrumbs = ['Users' => route('users.index'), 'Add User' => null]; @endphp

    <style>
        .user-form-header {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            margin-bottom: 1.25rem;
        }

        .user-form-icon {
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

        .user-form-icon svg {
            width: 1.375rem;
            height: 1.375rem;
        }

        .user-form-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.3;
        }

        .user-form-subtitle {
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: 0.125rem;
        }

        .user-form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .user-form-card-body {
            padding: 1.5rem;
        }

        .user-form-card-footer {
            padding: 1rem 1.5rem;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.5rem;
        }

        .user-form-btn {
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

        .user-form-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .user-form-btn-cancel {
            background: #ffffff;
            color: #475569;
            border-color: #e2e8f0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        }

        .user-form-btn-cancel:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
            transform: translateY(-1px);
        }

        .user-form-btn-submit {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border-color: #059669;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        }

        .user-form-btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.45);
        }

        .user-form-btn-submit:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25);
        }

        .user-alert-error {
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

        .user-alert-error strong {
            color: #7f1d1d;
            display: block;
            margin-bottom: 0.25rem;
        }

        .user-alert-error ul {
            margin: 0.25rem 0 0 0;
            padding-left: 1.25rem;
            list-style: disc;
        }

        .user-alert-error li {
            margin-bottom: 0.125rem;
        }
    </style>

    {{-- ═══════════════════ HEADER ═══════════════════ --}}
    <div class="user-form-header">
        <div class="user-form-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
            </svg>
        </div>
        <div>
            <h2 class="user-form-title">Add New User</h2>
            <p class="user-form-subtitle">Create a new user account with role and password.</p>
        </div>
    </div>

    {{-- ═══════════════════ ERROR ALERT ═══════════════════ --}}
    @if ($errors->any())
        <div class="user-alert-error">
            <strong>Please fix:</strong>
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ═══════════════════ FORM ═══════════════════ --}}
    <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="user-form-card">
            <div class="user-form-card-body">
                @include('users._form')
            </div>

            <div class="user-form-card-footer">
                <a href="{{ route('users.index') }}" class="user-form-btn user-form-btn-cancel">
                    Cancel
                </a>
                <button type="submit" class="user-form-btn user-form-btn-submit">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    Create User
                </button>
            </div>
        </div>
    </form>
@endsection
