@extends('layouts.app')

@section('title', $asset->asset_code)

@section('content')
    @php
        $breadcrumbs = [
            'Inventory' => route('inventory.assets.index'),
            $asset->asset_code => null,
        ];
        $tab = request('tab', 'profile');
        $tabs = [
            'profile' => ['label' => 'Details', 'icon' => 'document-text'],
            'history' => ['label' => 'Asset Movement', 'icon' => 'clock', 'count' => $asset->histories->count()],
        ];
    @endphp

    <style>
        /* ─── Breadcrumb ─── */
        .asset-crumb {
            display: flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 1rem;
        }

        .asset-crumb a {
            color: #64748b;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .asset-crumb a:hover {
            color: #047857;
        }

        .asset-crumb svg {
            width: 1rem;
            height: 1rem;
            color: #cbd5e1;
        }

        .asset-crumb-current {
            color: #0f172a;
            font-weight: 600;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* ─── Hero header ─── */
        .asset-hero {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            border: 1px solid #d1fae5;
            background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 50%, #ffffff 100%);
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.08);
        }

        .asset-hero-stripe {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981, #059669, #0d9488);
        }

        .asset-hero-blob-1 {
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

        .asset-hero-blob-2 {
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

        .asset-hero-inner {
            position: relative;
            padding: 1.5rem;
        }

        @media (min-width: 640px) {
            .asset-hero-inner {
                padding: 1.75rem;
            }
        }

        /* ─── Icon badge ─── */
        .asset-hero-icon {
            width: 4rem;
            height: 4rem;
            border-radius: 1rem;
            background: linear-gradient(135deg, #10b981 0%, #059669 50%, #0d9488 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow:
                0 10px 25px -5px rgba(16, 185, 129, 0.45),
                0 0 0 4px #ffffff;
        }

        .asset-hero-icon svg {
            width: 1.75rem;
            height: 1.75rem;
        }

        /* ─── Header info ─── */
        .asset-hero-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.01em;
            line-height: 1.2;
            margin: 0;
            font-family: ui-monospace, monospace;
        }

        .asset-hero-meta {
            margin-top: 0.5rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            color: #475569;
        }

        .asset-hero-meta-sep {
            color: #cbd5e1;
        }

        .asset-hero-desc {
            margin-top: 0.625rem;
            font-size: 0.875rem;
            color: #334155;
        }

        /* ─── Kratie badge ─── */
        .asset-kratie-badge {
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
        }

        .asset-kratie-badge::before {
            content: "";
            width: 0.375rem;
            height: 0.375rem;
            border-radius: 9999px;
            background: #10b981;
        }

        /* ─── Action buttons ─── */
        .asset-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            flex-shrink: 0;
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
            background: #ffffff;
            color: #334155;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            white-space: nowrap;
        }

        .asset-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .asset-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
        }

        .asset-btn:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }

        .asset-btn-delete {
            color: #b91c1c;
            border-color: #fecaca;
        }

        .asset-btn-delete:hover {
            background: #fef2f2;
            border-color: #f87171;
            color: #991b1b;
        }

        .asset-btn-delete:focus {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15);
        }

        /* ─── KPI cards ─── */
        .asset-kpi-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin-top: 1.25rem;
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
            font-size: 1.375rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
            line-height: 1.1;
            font-family: ui-monospace, monospace;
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

        /* ─── Tabs ─── */
        .asset-tabs-wrap {
            margin-top: 1.25rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .asset-tabs-nav {
            display: flex;
            gap: 0.25rem;
            overflow-x: auto;
            padding: 0.5rem 0.5rem 0;
            scrollbar-width: thin;
        }

        .asset-tab {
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

        .asset-tab:hover {
            color: #1e293b;
            background: #f8fafc;
        }

        .asset-tab.active {
            background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 100%);
            color: #047857;
            border-color: #d1fae5;
            box-shadow: 0 1px 3px rgba(16, 185, 129, 0.1);
        }

        .asset-tab svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .asset-tab-count {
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

        .asset-tab.active .asset-tab-count {
            background: #059669;
            color: #ffffff;
        }

        .asset-tab:hover .asset-tab-count {
            background: #e2e8f0;
        }

        .asset-tab.active:hover .asset-tab-count {
            background: #047857;
        }

        .asset-tabs-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
        }

        .asset-tabs-body {
            padding: 1.25rem;
        }

        @media (min-width: 640px) {
            .asset-tabs-body {
                padding: 1.5rem;
            }
        }
    </style>

    {{-- ═══════════════════ BREADCRUMB ═══════════════════ --}}
    <nav class="asset-crumb">
        <a href="{{ route('inventory.assets.index') }}">Inventory</a>
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
        </svg>
        <span class="asset-crumb-current">{{ $asset->asset_code }}</span>
    </nav>

    {{-- ═══════════════════ HERO HEADER ═══════════════════ --}}
    <div class="asset-hero">
        <div class="asset-hero-stripe"></div>
        <div class="asset-hero-blob-1"></div>
        <div class="asset-hero-blob-2"></div>

        <div class="asset-hero-inner">
            <div style="display:flex;flex-direction:column;gap:1.25rem;" class="sm:flex-row sm:items-center">

                {{-- Icon --}}
                <div class="asset-hero-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 21h19.5M4.5 21V5.25A2.25 2.25 0 016.75 3h10.5a2.25 2.25 0 012.25 2.25V21M9 7.5h6M9 11.25h6M9 15h6" />
                    </svg>
                </div>

                {{-- Info --}}
                <div style="flex:1;min-width:0;">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.5rem;">
                        <h1 class="asset-hero-title">{{ $asset->asset_code }}</h1>
                        @if ($asset->kratie_protocol)
                            <span class="asset-kratie-badge">Kratie Protocol</span>
                        @endif
                    </div>

                    <div class="asset-hero-meta">
                        <span>{{ $asset->asset_class }}</span>
                        @if ($asset->date_of_capitalization)
                            <span class="asset-hero-meta-sep">·</span>
                            <span>{{ $asset->date_of_capitalization->format('d M Y') }}</span>
                        @endif
                    </div>

                    @if ($asset->description)
                        <div class="asset-hero-desc">{{ $asset->description }}</div>
                    @endif
                </div>

                {{-- Actions --}}
                <div class="asset-actions">
                    <a href="{{ route('inventory.assets.edit', $asset) }}" class="asset-btn">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                        Edit
                    </a>

                    <form method="POST" action="{{ route('inventory.assets.destroy', $asset) }}"
                        onsubmit="return confirm('Delete this asset?')" style="margin:0;display:inline-flex;">
                        @csrf @method('DELETE')
                        <button type="submit" class="asset-btn asset-btn-delete">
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

    {{-- ═══════════════════ KPI CARDS ═══════════════════ --}}
    <div class="asset-kpi-grid">
        {{-- Cost of Asset --}}
        <div class="asset-kpi asset-kpi-indigo">
            <div class="asset-kpi-head">
                <div class="asset-kpi-label">Cost of Asset</div>
                <div class="asset-kpi-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                </div>
            </div>
            <div class="asset-kpi-value">{{ number_format((float) $asset->cost_of_asset, 2) }}</div>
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
            <div class="asset-kpi-value">{{ number_format((float) $asset->additions_current_purchase, 2) }}</div>
        </div>

        {{-- Accumulated PY --}}
        <div class="asset-kpi asset-kpi-amber">
            <div class="asset-kpi-head">
                <div class="asset-kpi-label">Accumulated PY</div>
                <div class="asset-kpi-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                </div>
            </div>
            <div class="asset-kpi-value">{{ number_format((float) $asset->accumulated_depreciation_py, 2) }}</div>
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
            <div class="asset-kpi-value">{{ number_format((float) $asset->depreciation_base, 2) }}</div>
        </div>
    </div>

    {{-- ═══════════════════ TABS ═══════════════════ --}}
    <div class="asset-tabs-wrap">
        <nav class="asset-tabs-nav">
            @foreach ($tabs as $key => $meta)
                @php $isActive = $tab === $key; @endphp
                <a href="{{ route('inventory.assets.show', $asset) . '?tab=' . $key }}"
                    class="asset-tab {{ $isActive ? 'active' : '' }}">
                    @if (!empty($meta['icon']))
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            @switch($meta['icon'])
                                @case('document-text')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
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
                        <span class="asset-tab-count">{{ $meta['count'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="asset-tabs-divider"></div>

        <div class="asset-tabs-body">
            @if ($tab === 'profile')
                @include('inventory.assets.tabs.profile')
            @else
                @include('inventory.assets.tabs.history')
            @endif
        </div>
    </div>
@endsection
