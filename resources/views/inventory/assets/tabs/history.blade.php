<div class="asset-history-stack">

    {{-- ═══════════════════ RECORD MOVEMENT ═══════════════════ --}}
    <div class="asset-history-card">
        <div class="asset-history-header">
            <div class="asset-history-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </div>
            <div>
                <h3 class="asset-history-title">Record Movement</h3>
                <p class="asset-history-subtitle">Add a new movement record for this asset</p>
            </div>
        </div>

        <form method="POST" action="{{ route('inventory.assets.histories.store', $asset) }}"
            class="asset-history-form">
            @csrf

            <div class="asset-history-grid">
                {{-- Movement Date --}}
                <div class="asset-field">
                    <label for="movement_date" class="asset-label">
                        Movement Date <span class="asset-req">*</span>
                    </label>
                    <input type="date" id="movement_date" name="movement_date"
                        value="{{ old('movement_date', now()->toDateString()) }}" required class="asset-input">
                    @error('movement_date')
                        <p class="asset-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                <div class="asset-field">
                    <label for="movement_category" class="asset-label">
                        Category <span class="asset-req">*</span>
                    </label>
                    <select id="movement_category" name="movement_category" required class="asset-select">
                        <option value="">Select category</option>
                        @foreach (['Purchase', 'Transfer', 'Return', 'Disposal', 'Repair', 'Other'] as $opt)
                            <option value="{{ $opt }}" @selected(old('movement_category') === $opt)>
                                {{ $opt }}
                            </option>
                        @endforeach
                    </select>
                    @error('movement_category')
                        <p class="asset-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Move to Who --}}
                <div class="asset-field">
                    <label for="move_to_who" class="asset-label">Move to Who</label>
                    <input type="text" id="move_to_who" name="move_to_who" value="{{ old('move_to_who') }}"
                        placeholder="Person / Dept / Location" class="asset-input">
                    @error('move_to_who')
                        <p class="asset-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Return to Date --}}
                <div class="asset-field">
                    <label for="return_to_date" class="asset-label">Return to Date</label>
                    <input type="date" id="return_to_date" name="return_to_date" value="{{ old('return_to_date') }}"
                        class="asset-input">
                    @error('return_to_date')
                        <p class="asset-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Location --}}
                <div class="asset-field">
                    <label for="location" class="asset-label">Location</label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}"
                        placeholder="New location" class="asset-input">
                    @error('location')
                        <p class="asset-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Current User --}}
                <div class="asset-field">
                    <label for="current_user" class="asset-label">Current User</label>
                    <input type="text" id="current_user" name="current_user" value="{{ old('current_user') }}"
                        placeholder="Who currently uses it" class="asset-input">
                    @error('current_user')
                        <p class="asset-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Reason --}}
                <div class="asset-field asset-field-full">
                    <label for="reason" class="asset-label">Reason</label>
                    <textarea id="reason" name="reason" rows="2" class="asset-input" placeholder="Optional note…">{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="asset-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <div class="asset-field-full" style="text-align:right;">
                    <button type="submit" class="asset-submit">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Record Movement
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- ═══════════════════ MOVEMENT HISTORY ═══════════════════ --}}
    <div class="asset-history-card">
        <div class="asset-history-header">
            <div class="asset-history-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h3 class="asset-history-title">Asset Movement History</h3>
                <p class="asset-history-subtitle">
                    {{ $asset->histories->count() }} record(s) — newest first
                </p>
            </div>
        </div>

        <div class="asset-history-body">
            @forelse ($asset->histories->sortByDesc('movement_date') as $h)
                @php
                    $categoryStyle = match ($h->movement_category) {
                        'Purchase' => 'background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;',
                        'Transfer' => 'background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;',
                        'Return' => 'background:#fffbeb;color:#b45309;border:1px solid #fde68a;',
                        'Disposal' => 'background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;',
                        'Repair' => 'background:#f5f3ff;color:#6d28d9;border:1px solid #ddd6fe;',
                        default => 'background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;',
                    };
                    $categoryDot = match ($h->movement_category) {
                        'Purchase' => '#10b981',
                        'Transfer' => '#3b82f6',
                        'Return' => '#f59e0b',
                        'Disposal' => '#ef4444',
                        'Repair' => '#8b5cf6',
                        default => '#94a3b8',
                    };
                @endphp

                <div class="asset-history-item">
                    <div class="asset-history-timeline">
                        <span class="asset-history-dot" style="background:{{ $categoryDot }};"></span>
                        <span class="asset-history-line"></span>
                    </div>

                    <div class="asset-history-content">
                        <div class="asset-history-item-head">
                            <div class="asset-history-badges">
                                <span class="asset-cat-badge" style="{{ $categoryStyle }}">
                                    <span class="asset-cat-dot" style="background:{{ $categoryDot }};"></span>
                                    {{ $h->movement_category }}
                                </span>
                                <span class="asset-history-date">
                                    {{ $h->movement_date?->format('d M Y') ?? '—' }}
                                </span>
                            </div>

                            <form method="POST"
                                action="{{ route('inventory.assets.histories.destroy', [$asset, $h]) }}"
                                onsubmit="return confirm('Remove this record?')"
                                style="margin:0;display:inline-flex;">
                                @csrf @method('DELETE')
                                <button type="submit" class="asset-remove-btn" title="Remove record">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                    Remove
                                </button>
                            </form>
                        </div>

                        @if ($h->move_to_who)
                            <div class="asset-history-row">
                                <span class="asset-history-key">Move to</span>
                                <span class="asset-history-val"><strong>{{ $h->move_to_who }}</strong></span>
                            </div>
                        @endif
                        @if ($h->location)
                            <div class="asset-history-row">
                                <span class="asset-history-key">Location</span>
                                <span class="asset-history-val">{{ $h->location }}</span>
                            </div>
                        @endif
                        @if ($h->current_user)
                            <div class="asset-history-row">
                                <span class="asset-history-key">User</span>
                                <span class="asset-history-val">{{ $h->current_user }}</span>
                            </div>
                        @endif
                        @if ($h->return_to_date)
                            <div class="asset-history-row">
                                <span class="asset-history-key">Return</span>
                                <span class="asset-history-val">{{ $h->return_to_date->format('d M Y') }}</span>
                            </div>
                        @endif

                        @if ($h->reason)
                            <div class="asset-history-reason">{{ $h->reason }}</div>
                        @endif

                        <div class="asset-history-meta">
                            Recorded by {{ $h->creator?->name ?? '—' }} · {{ $h->created_at->format('d M Y H:i') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="asset-history-empty">
                    <div class="asset-history-empty-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="asset-history-empty-title">No movement history yet</div>
                    <div class="asset-history-empty-sub">Record the first movement using the form above.</div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    .asset-history-stack {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* ─── Card ─── */
    .asset-history-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .asset-history-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.25rem;
        background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
        border-bottom: 1px solid #ecfdf5;
    }

    .asset-history-icon {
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

    .asset-history-icon svg {
        width: 1.125rem;
        height: 1.125rem;
    }

    .asset-history-title {
        font-size: 0.9375rem;
        font-weight: 700;
        color: #064e3b;
        margin: 0;
        line-height: 1.3;
    }

    .asset-history-subtitle {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.125rem;
    }

    /* ─── Form ─── */
    .asset-history-form {
        padding: 1.25rem;
    }

    .asset-history-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1rem;
    }

    @media (min-width: 768px) {
        .asset-history-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    .asset-field {
        display: flex;
        flex-direction: column;
        gap: 0.375rem;
    }

    .asset-field-full {
        grid-column: 1 / -1;
    }

    .asset-label {
        font-size: 0.8125rem;
        font-weight: 600;
        color: #334155;
    }

    .asset-req {
        color: #dc2626;
        margin-left: 2px;
    }

    .asset-input,
    .asset-select {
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

    .asset-input::placeholder {
        color: #94a3b8;
    }

    .asset-input:focus,
    .asset-select:focus {
        border-color: #10b981;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12);
    }

    .asset-input:hover,
    .asset-select:hover {
        border-color: #cbd5e1;
    }

    .asset-select {
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        padding-right: 2.25rem;
    }

    .asset-error {
        color: #dc2626;
        font-size: 0.75rem;
        margin-top: 0.125rem;
    }

    .asset-submit {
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
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        border: 1px solid #059669;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .asset-submit svg {
        width: 1rem;
        height: 1rem;
    }

    .asset-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(16, 185, 129, 0.45);
    }

    .asset-submit:focus {
        outline: none;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25);
    }

    /* ─── History list ─── */
    .asset-history-body {
        padding: 0.5rem 1.25rem 1.25rem;
    }

    .asset-history-item {
        display: flex;
        gap: 0.875rem;
        padding: 1rem 0;
        position: relative;
    }

    .asset-history-timeline {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex-shrink: 0;
        width: 1rem;
        padding-top: 0.375rem;
    }

    .asset-history-dot {
        width: 0.625rem;
        height: 0.625rem;
        border-radius: 9999px;
        box-shadow: 0 0 0 3px #ffffff, 0 0 0 4px #e2e8f0;
        z-index: 1;
    }

    .asset-history-line {
        flex: 1;
        width: 2px;
        background: linear-gradient(180deg, #e2e8f0 0%, transparent 100%);
        margin-top: 0.375rem;
        min-height: 1.25rem;
    }

    .asset-history-item:last-child .asset-history-line {
        display: none;
    }

    .asset-history-content {
        flex: 1;
        min-width: 0;
        padding-bottom: 0.75rem;
    }

    .asset-history-item-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 0.5rem;
    }

    .asset-history-badges {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .asset-cat-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.25rem 0.625rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .asset-cat-dot {
        width: 0.375rem;
        height: 0.375rem;
        border-radius: 9999px;
    }

    .asset-history-date {
        font-size: 0.75rem;
        color: #64748b;
        font-weight: 500;
    }

    .asset-remove-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #b91c1c;
        background: transparent;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: inherit;
    }

    .asset-remove-btn svg {
        width: 0.75rem;
        height: 0.75rem;
    }

    .asset-remove-btn:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .asset-history-row {
        display: flex;
        gap: 0.5rem;
        font-size: 0.8125rem;
        color: #334155;
        margin-bottom: 0.25rem;
    }

    .asset-history-key {
        color: #64748b;
        font-weight: 500;
        min-width: 4.5rem;
    }

    .asset-history-val {
        color: #0f172a;
    }

    .asset-history-reason {
        margin-top: 0.5rem;
        padding: 0.5rem 0.75rem;
        background: #f8fafc;
        border-left: 3px solid #10b981;
        border-radius: 0 0.375rem 0.375rem 0;
        font-size: 0.8125rem;
        font-style: italic;
        color: #475569;
    }

    .asset-history-meta {
        margin-top: 0.5rem;
        font-size: 0.6875rem;
        color: #94a3b8;
        letter-spacing: 0.01em;
    }

    /* ─── Empty ─── */
    .asset-history-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
        padding: 2.5rem 1rem;
        text-align: center;
    }

    .asset-history-empty-icon {
        width: 3rem;
        height: 3rem;
        border-radius: 0.875rem;
        background: #ecfdf5;
        color: #10b981;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .asset-history-empty-icon svg {
        width: 1.5rem;
        height: 1.5rem;
    }

    .asset-history-empty-title {
        font-size: 0.9375rem;
        font-weight: 700;
        color: #1e293b;
    }

    .asset-history-empty-sub {
        font-size: 0.8125rem;
        color: #64748b;
    }
</style>
