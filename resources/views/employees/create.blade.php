@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')
    @php
        $breadcrumbs = ['Employees' => route('employees.index'), 'Add Employee' => null];
        $sectionCount = 7; // Basic, Contact, Address, Education, Employment, Sensitive, Photo
    @endphp

    <style>
        .emp-form-header {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
        }

        .emp-form-icon {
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

        .emp-form-icon svg {
            width: 1.375rem;
            height: 1.375rem;
        }

        .emp-form-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.3;
        }

        .emp-form-subtitle {
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: 0.125rem;
        }

        .emp-form-subtitle .req {
            color: #dc2626;
            font-weight: 700;
        }

        .emp-alert-error {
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

        .emp-alert-error strong {
            color: #7f1d1d;
            display: block;
            margin-bottom: 0.25rem;
        }

        .emp-alert-error ul {
            margin: 0.25rem 0 0 0;
            padding-left: 1.25rem;
            list-style: disc;
        }

        .emp-alert-error li {
            margin-bottom: 0.125rem;
        }

        /* ─── Sticky action bar ─── */
        .emp-sticky-bar {
            position: sticky;
            bottom: 0;
            z-index: 20;
            margin-top: 1.5rem;
            margin-left: -1rem;
            margin-right: -1rem;
            padding: 0.75rem 1rem;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(12px);
            border-top: 1px solid #e2e8f0;
            box-shadow: 0 -4px 12px rgba(15, 23, 42, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        @media (min-width: 640px) {
            .emp-sticky-bar {
                margin-left: -1.5rem;
                margin-right: -1.5rem;
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        @media (min-width: 1024px) {
            .emp-sticky-bar {
                margin-left: -2rem;
                margin-right: -2rem;
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }

        .emp-status-hint {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            color: #64748b;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .emp-status-hint.dirty {
            color: #b45309;
            background: #fffbeb;
            border-color: #fde68a;
        }

        .emp-status-dot {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 9999px;
            background: #94a3b8;
        }

        .emp-status-hint.dirty .emp-status-dot {
            background: #f59e0b;
        }

        /* ─── Action buttons ─── */
        .emp-action-buttons {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .emp-btn {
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

        .emp-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .emp-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .emp-btn-secondary {
            background: #ffffff;
            color: #475569;
            border-color: #e2e8f0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        }

        .emp-btn-secondary:hover:not(:disabled) {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
            transform: translateY(-1px);
        }

        .emp-btn-primary {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border-color: #059669;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        }

        .emp-btn-primary:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.45);
        }

        .emp-btn-primary:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25);
        }
    </style>

    {{-- ═══════════════════ HEADER ═══════════════════ --}}
    <div class="emp-form-header">
        <div class="emp-form-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
            </svg>
        </div>
        <div style="flex:1;">
            <h2 class="emp-form-title">Add New Employee</h2>
            <p class="emp-form-subtitle">
                Fill in the details below. Fields marked <span class="req">*</span> are required.
                Employee ID must be entered manually.
            </p>
        </div>
        <a href="{{ route('employees.index') }}" class="emp-btn emp-btn-secondary">
            Cancel
        </a>
    </div>

    {{-- ═══════════════════ GLOBAL ERROR ALERT ═══════════════════ --}}
    @if ($errors->any())
        <div class="emp-alert-error">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ═══════════════════ FORM ═══════════════════ --}}
    <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" x-data="{ dirty: false, saving: false }"
        @input="dirty = true" @submit="saving = true; dirty = false" x-init="$watch('dirty', v => v && window.addEventListener('beforeunload', (e) => { e.preventDefault();
            e.returnValue = ''; }))">
        @csrf
        <input type="hidden" name="action" value="save" x-ref="actionInput">

        @include('employees._form')

        {{-- ═══════════════════ STICKY ACTION BAR ═══════════════════ --}}
        <div class="emp-sticky-bar">
            {{-- Status hint --}}
            <div class="emp-status-hint" x-bind:class="dirty ? 'dirty' : ''">
                <span class="emp-status-dot"></span>
                <span x-show="dirty">Unsaved changes</span>
                <span x-show="!dirty">Ready to save</span>
            </div>

            {{-- Action buttons --}}
            <div class="emp-action-buttons">
                <a href="{{ route('employees.index') }}" class="emp-btn emp-btn-secondary" type="button">
                    Cancel
                </a>

                <button type="button" class="emp-btn emp-btn-secondary"
                    @click="$refs.actionInput.value='save_and_new'; $el.closest('form').requestSubmit()">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Save & Add Another
                </button>

                <button type="submit" class="emp-btn emp-btn-primary" x-bind:disabled="saving">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    <span x-show="!saving">Create Employee</span>
                    <span x-show="saving" x-cloak>Saving…</span>
                </button>
            </div>
        </div>
    </form>

    {{-- ═══════════════════ AUTO-SCROLL TO FIRST ERROR ═══════════════════ --}}
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const firstError = document.querySelector('.text-rose-600');
                if (firstError) firstError.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            });
        </script>
    @endif
@endsection
