@extends('layouts.app')

@section('title', 'Edit Asset')

@section('content')
    @php
        $breadcrumbs = [
            'Inventory' => route('inventory.assets.index'),
            $asset->asset_code => route('inventory.assets.show', $asset),
            'Edit' => null,
        ];
    @endphp

    <style>
        .asset-form-header {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            margin-bottom: 1.25rem;
        }

        .asset-form-icon {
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

        .asset-form-icon svg {
            width: 1.375rem;
            height: 1.375rem;
        }

        .asset-form-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            line-height: 1.3;
        }

        .asset-form-subtitle {
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: 0.125rem;
        }

        .asset-form-subtitle strong {
            color: #047857;
            font-weight: 600;
            font-family: ui-monospace, monospace;
        }

        .asset-alert-error {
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

        .asset-alert-error strong {
            color: #7f1d1d;
            display: block;
            margin-bottom: 0.25rem;
        }

        .asset-alert-error ul {
            margin: 0.25rem 0 0 0;
            padding-left: 1.25rem;
            list-style: disc;
        }

        .asset-alert-error li {
            margin-bottom: 0.125rem;
        }

        .asset-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.5rem;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid #f1f5f9;
        }

        .asset-btn {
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

        .asset-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .asset-btn-cancel {
            background: #ffffff;
            color: #475569;
            border-color: #e2e8f0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        }

        .asset-btn-cancel:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
            transform: translateY(-1px);
        }

        .asset-btn-submit {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border-color: #059669;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        }

        .asset-btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.45);
        }

        .asset-btn-submit:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25);
        }
    </style>

    {{-- ═══════════════════ HEADER ═══════════════════ --}}
    <div class="asset-form-header">
        <div class="asset-form-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
            </svg>
        </div>
        <div>
            <h2 class="asset-form-title">Edit Asset</h2>
            <p class="asset-form-subtitle">
                Editing <strong>{{ $asset->asset_code }}</strong>
                @if ($asset->description)
                    — {{ $asset->description }}
                @endif
            </p>
        </div>
    </div>

    {{-- ═══════════════════ ERROR ALERT ═══════════════════ --}}
    @if ($errors->any())
        <div class="asset-alert-error">
            <strong>Please fix:</strong>
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ═══════════════════ FORM ═══════════════════ --}}
    <form method="POST" action="{{ route('inventory.assets.update', $asset) }}">
        @csrf @method('PUT')
        @include('inventory.assets._form')

        <div class="asset-form-footer">
            <a href="{{ route('inventory.assets.show', $asset) }}" class="asset-btn asset-btn-cancel">
                Cancel
            </a>
            <button type="submit" class="asset-btn asset-btn-submit">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                </svg>
                Save Changes
            </button>
        </div>
    </form>
@endsection
