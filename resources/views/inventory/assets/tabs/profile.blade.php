<div class="asset-detail-card">
    <div class="asset-detail-header">
        <div class="asset-detail-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
        </div>
        <div>
            <h3 class="asset-detail-title">Asset Details</h3>
            <p class="asset-detail-subtitle">Full information about this asset</p>
        </div>
    </div>

    <div class="asset-detail-body">
        @php
            $rows = [
                'Asset Code' => $asset->asset_code,
                'Asset Class' => $asset->asset_class,
                'Date of Capitalization' => $asset->date_of_capitalization?->format('d M Y'),
                'Ref. No' => $asset->ref_no,
                'Description' => $asset->description,
                'Kratie Protocol (share)' => $asset->kratie_protocol ? 'Yes' : 'No',
                'Depreciation Method' => $asset->depreciation_method,
                'Depreciation Rate' => $asset->depreciation_rate !== null ? $asset->depreciation_rate . '%' : null,
                'Cost of Asset' => number_format((float) $asset->cost_of_asset, 2),
                'Accumulated Depreciation PY' => number_format((float) $asset->accumulated_depreciation_py, 2),
                'Additions / Current Purchase' => number_format((float) $asset->additions_current_purchase, 2),
                'Depreciation Base' => number_format((float) $asset->depreciation_base, 2),
                'Company' => $asset->company?->name,
                'Office' => $asset->office?->name,
                'Department' => $asset->department?->name,
                'Current User' => $asset->current_user_name,
                'Current Location' => $asset->current_location,
                'Remarks' => $asset->remarks,
            ];
        @endphp

        <dl class="asset-detail-grid">
            @foreach ($rows as $label => $value)
                @continue(blank($value) && $value !== '0')
                <div class="asset-detail-row">
                    <dt class="asset-detail-label">{{ $label }}</dt>
                    <dd class="asset-detail-value">
                        @if ($label === 'Kratie Protocol (share)')
                            @if ($asset->kratie_protocol)
                                <span class="asset-pill asset-pill-yes">{{ $value }}</span>
                            @else
                                <span class="asset-pill asset-pill-no">{{ $value }}</span>
                            @endif
                        @elseif (in_array($label, [
                                'Cost of Asset',
                                'Accumulated Depreciation PY',
                                'Additions / Current Purchase',
                                'Depreciation Base',
                            ]))
                            <span class="asset-value-money">{{ $value }}</span>
                        @elseif ($label === 'Asset Code')
                            <span class="asset-value-code">{{ $value }}</span>
                        @else
                            {{ $value }}
                        @endif
                    </dd>
                </div>
            @endforeach
        </dl>
    </div>
</div>

<style>
    .asset-detail-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .asset-detail-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.25rem;
        background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
        border-bottom: 1px solid #ecfdf5;
    }

    .asset-detail-icon {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 0.625rem;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
        flex-shrink: 0;
    }

    .asset-detail-icon svg {
        width: 1.125rem;
        height: 1.125rem;
    }

    .asset-detail-title {
        font-size: 0.9375rem;
        font-weight: 700;
        color: #064e3b;
        margin: 0;
        line-height: 1.3;
    }

    .asset-detail-subtitle {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.125rem;
    }

    .asset-detail-body {
        padding: 1.25rem;
    }

    .asset-detail-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 0.75rem 2rem;
        margin: 0;
    }

    @media (min-width: 768px) {
        .asset-detail-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .asset-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        padding: 0.625rem 0;
        border-bottom: 1px dashed #e2e8f0;
    }

    .asset-detail-row:last-child {
        border-bottom: none;
    }

    .asset-detail-label {
        font-size: 0.8125rem;
        font-weight: 500;
        color: #64748b;
        flex-shrink: 0;
        max-width: 45%;
    }

    .asset-detail-value {
        font-size: 0.875rem;
        font-weight: 600;
        color: #0f172a;
        text-align: right;
        margin: 0;
        word-break: break-word;
    }

    /* Special value styling */
    .asset-value-money {
        font-family: ui-monospace, monospace;
        font-weight: 700;
        color: #047857;
        font-size: 0.875rem;
    }

    .asset-value-code {
        font-family: ui-monospace, monospace;
        font-size: 0.75rem;
        font-weight: 700;
        color: #047857;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        padding: 0.1875rem 0.5rem;
        border-radius: 0.5rem;
        display: inline-block;
    }

    /* Pills for Kratie Protocol */
    .asset-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.25rem 0.625rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .asset-pill::before {
        content: "";
        width: 0.375rem;
        height: 0.375rem;
        border-radius: 9999px;
    }

    .asset-pill-yes {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .asset-pill-yes::before {
        background: #10b981;
    }

    .asset-pill-no {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .asset-pill-no::before {
        background: #94a3b8;
    }
</style>
