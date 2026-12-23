<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application Form - {{ $employee->full_name }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&family=Noto+Sans+Khmer:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        @page {
            margin: 10mm 12mm;
            size: A4;
        }

        :root {
            --ink: #0b1220;
            --ink-soft: #334155;
            --muted: #64748b;
            --line: #cbd5e1;
            --line-soft: #e5e9f0;
            --tint: #f8fafc;

            --g-50: #ecfdf5;
            --g-100: #d1fae5;
            --g-200: #a7f3d0;
            --g-300: #6ee7b7;
            --g-400: #34d399;
            --g-500: #10b981;
            --g-600: #059669;
            --g-700: #047857;
            --g-800: #065f46;
            --g-900: #064e3b;

            --red-50: #fef2f2;
            --red-100: #fee2e2;
            --red-200: #fecaca;
            --red-500: #ef4444;
            --red-700: #b91c1c;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            background: #fff;
            color: var(--ink);
            font-family: 'Kantumruy Pro', 'Noto Sans Khmer', 'Inter', Arial, sans-serif;
            font-size: 10.5px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .page-break {
                page-break-before: always;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
            }
        }

        .container {
            max-width: 210mm;
            margin: 0 auto;
            padding: 4px;
        }

        /* ─── HEADER ─── */
        .header {
            position: relative;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 22px;
            margin-bottom: 22px;
            border-radius: 16px;
            background:
                radial-gradient(120% 140% at 0% 0%, rgba(16, 185, 129, 0.15) 0%, transparent 55%),
                radial-gradient(120% 140% at 100% 100%, rgba(5, 150, 105, 0.10) 0%, transparent 55%),
                linear-gradient(180deg, #ffffff 0%, #f0fdf4 100%);
            border: 1px solid var(--g-100);
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.9) inset, 0 8px 24px rgba(5, 150, 105, 0.10);
        }

        .header::before {
            content: "";
            position: absolute;
            left: 22px;
            right: 22px;
            bottom: 0;
            height: 3px;
            border-radius: 3px;
            background: linear-gradient(90deg, var(--g-500), var(--g-600), var(--g-700));
        }

        .header .logo {
            width: 60px;
            height: 60px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border-radius: 14px;
            border: 1px solid var(--g-100);
            box-shadow: 0 4px 14px rgba(5, 150, 105, 0.15);
        }

        .header .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 7px;
        }

        .header .title-wrap {
            flex-grow: 1;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: var(--g-900);
            line-height: 1.2;
        }

        .header .subtitle {
            margin-top: 3px;
            font-family: 'Inter', sans-serif;
            font-size: 9px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--g-600);
        }

        .header .meta {
            width: 60px;
            text-align: right;
            font-family: 'Inter', sans-serif;
            font-size: 8.5px;
            color: var(--muted);
            line-height: 1.3;
        }

        /* ─── SECTION TITLE ─── */
        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 22px 0 10px 0;
            font-size: 11px;
            font-weight: 700;
            color: var(--g-800);
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .section-title .num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            border-radius: 6px;
            background: linear-gradient(180deg, var(--g-500), var(--g-700));
            color: #fff;
            font-family: 'Inter', sans-serif;
            font-size: 10px;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.35);
        }

        .section-title::after {
            content: "";
            flex-grow: 1;
            height: 1px;
            background: linear-gradient(90deg, var(--g-200), transparent);
        }

        /* ─── PERSONAL HEADER ─── */
        .personal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 6px;
            margin-bottom: 4px;
        }

        .personal-header .section-title {
            margin: 0;
            flex: 1;
        }

        .photo-box {
            width: 84px;
            height: 108px;
            margin-left: 14px;
            border: 1.5px solid var(--g-200);
            border-radius: 12px;
            background: linear-gradient(180deg, #ffffff 0%, var(--g-50) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 9px;
            color: var(--g-700);
            font-weight: 500;
            overflow: hidden;
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.12);
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ─── TABLES ─── */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 14px;
            border: 1px solid var(--line-soft);
            border-radius: 12px;
            overflow: hidden;
            font-size: 10.5px;
        }

        td,
        th {
            padding: 8px 11px;
            border-right: 1px solid var(--line-soft);
            border-bottom: 1px solid var(--line-soft);
            vertical-align: middle;
        }

        td:last-child,
        th:last-child {
            border-right: none;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:first-child th {
            background: linear-gradient(180deg, var(--g-100), var(--g-200));
            color: var(--g-900);
            font-weight: 700;
            font-size: 10px;
            text-align: center;
            letter-spacing: 0.4px;
            border-bottom-color: var(--g-200);
        }

        tbody tr:nth-child(even) td {
            background: #fbfefc;
        }

        .form-label {
            background: var(--g-50) !important;
            color: var(--g-800);
            font-weight: 600;
            font-size: 10px;
            white-space: nowrap;
            border-right-color: var(--g-100) !important;
        }

        /* ─── CHECKBOXES ─── */
        .checkbox-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 13px;
            height: 13px;
            border: 1.5px solid var(--line);
            border-radius: 3.5px;
            background: #fff;
            margin-right: 5px;
            vertical-align: middle;
            font-size: 10px;
            font-weight: 700;
            color: var(--g-700);
            transition: all 0.15s ease;
        }

        .checkbox-checked {
            border-color: var(--g-500);
            background: var(--g-100);
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.12);
        }

        .checkbox-checked::before {
            content: "✓";
            line-height: 1;
        }

        /* ─── PILL TOGGLES ─── */
        .pill-group {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px;
            border-radius: 999px;
            background: #f1f5f9;
            border: 1px solid var(--line-soft);
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 9.5px;
            font-weight: 600;
            color: var(--muted);
            background: transparent;
            border: 1px solid transparent;
            line-height: 1;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .pill .dot {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #e2e8f0;
            font-size: 8px;
            font-weight: 700;
            color: #fff;
        }

        .pill-yes.active {
            background: linear-gradient(180deg, var(--g-500), var(--g-600));
            color: #fff;
            border-color: var(--g-600);
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.35);
        }

        .pill-yes.active .dot {
            background: #fff;
            color: var(--g-700);
        }

        .pill-no.active {
            background: linear-gradient(180deg, #ef4444, #b91c1c);
            color: #fff;
            border-color: #b91c1c;
            box-shadow: 0 2px 6px rgba(185, 28, 28, 0.35);
        }

        .pill-no.active .dot {
            background: #fff;
            color: var(--red-700);
        }

        /* Gender pill */
        .gender-pill-group {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px;
            border-radius: 999px;
            background: #f1f5f9;
            border: 1px solid var(--line-soft);
        }

        .gender-pill {
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 9.5px;
            font-weight: 600;
            color: var(--muted);
            background: transparent;
            border: 1px solid transparent;
            line-height: 1;
            white-space: nowrap;
        }

        .gender-pill.male.active {
            background: linear-gradient(180deg, #3b82f6, #1d4ed8);
            color: #fff;
            border-color: #1d4ed8;
            box-shadow: 0 2px 6px rgba(29, 78, 216, 0.35);
        }

        .gender-pill.female.active {
            background: linear-gradient(180deg, #ec4899, #be185d);
            color: #fff;
            border-color: #be185d;
            box-shadow: 0 2px 6px rgba(190, 24, 93, 0.35);
        }

        /* ─── SIGNATURES ─── */
        .signatures {
            display: flex;
            gap: 18px;
            margin-top: 28px;
            page-break-inside: avoid;
        }

        .signature-box {
            flex: 1;
            position: relative;
            padding: 18px 16px 14px;
            border-radius: 14px;
            background:
                radial-gradient(100% 100% at 0% 0%, rgba(16, 185, 129, 0.06) 0%, transparent 60%),
                linear-gradient(180deg, #ffffff 0%, #f6fef9 100%);
            border: 1px solid var(--g-100);
            box-shadow: 0 4px 16px rgba(5, 150, 105, 0.08);
        }

        .signature-box::before {
            content: "";
            position: absolute;
            top: 0;
            left: 18px;
            right: 18px;
            height: 3px;
            border-radius: 0 0 3px 3px;
            background: linear-gradient(90deg, var(--g-500), var(--g-700));
            opacity: 0.8;
        }

        .signature-title {
            text-align: center;
            font-size: 10.5px;
            font-weight: 700;
            color: var(--g-800);
            letter-spacing: 0.4px;
            margin-bottom: 14px;
            text-transform: uppercase;
        }

        .signature-details {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
        }

        .signature-col {
            flex: 1;
        }

        .signature-label {
            font-size: 8.5px;
            font-weight: 600;
            color: var(--muted);
            letter-spacing: 0.3px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .signature-line {
            height: 56px;
            border-bottom: 1.5px dashed var(--g-200);
            margin-bottom: 4px;
        }

        .fingerprint-box {
            height: 56px;
            border: 1.5px dashed var(--g-200);
            border-radius: 10px;
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--g-700);
            font-size: 8.5px;
            font-weight: 500;
            overflow: hidden;
        }

        .fingerprint-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .fingerprint-icon {
            font-size: 18px;
            color: var(--g-500);
            margin-bottom: 1px;
        }

        .signature-name {
            text-align: center;
            font-weight: 700;
            color: var(--g-900);
            font-size: 11px;
            margin-top: 4px;
        }

        .signature-date {
            text-align: center;
            font-size: 9.5px;
            color: var(--muted);
            margin-top: 2px;
        }

        /* ─── FOOTER ─── */
        .footer-note {
            margin-top: 20px;
            padding: 12px 16px;
            background: linear-gradient(180deg, #ffffff 0%, var(--g-50) 100%);
            border: 1px solid var(--g-100);
            border-left: 3px solid var(--g-500);
            border-radius: 0 10px 10px 0;
            font-size: 9.5px;
            line-height: 1.75;
            color: var(--ink-soft);
            text-align: justify;
        }

        .print-timestamp {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid var(--line-soft);
            font-family: 'Inter', sans-serif;
            font-size: 8.5px;
            letter-spacing: 0.4px;
            color: var(--muted);
            text-align: right;
        }

        /* ─── FLOATING TOOLBAR ─── */
        .toolbar {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border: 1px solid var(--g-100);
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(5, 150, 105, 0.18);
        }

        .toolbar .name {
            font-size: 12px;
            font-weight: 600;
            color: var(--g-800);
            padding-right: 6px;
            font-family: 'Inter', sans-serif;
        }

        .toolbar button,
        .toolbar a.btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            padding: 9px 14px;
            border-radius: 9px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 12.5px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .toolbar button svg,
        .toolbar a.btn svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .toolbar .btn-print {
            background: #ffffff;
            color: var(--g-700);
            border: 1px solid var(--g-200);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        }

        .toolbar .btn-print:hover {
            background: var(--g-50);
            border-color: var(--g-300);
            transform: translateY(-1px);
        }

        .toolbar .btn-download {
            background: linear-gradient(135deg, var(--g-500), var(--g-700));
            color: #fff;
            box-shadow: 0 3px 10px rgba(16, 185, 129, 0.4);
        }

        .toolbar .btn-download:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.5);
        }

        .toolbar .btn-close {
            background: var(--tint);
            color: var(--ink-soft);
            padding: 9px 12px;
        }

        .toolbar .btn-close:hover {
            background: var(--line-soft);
        }

        .center {
            text-align: center;
        }

        .nowrap {
            white-space: nowrap;
        }

        .muted {
            color: var(--muted);
        }
    </style>
</head>

<body>

    {{-- ═════════════════ FLOATING TOOLBAR ═════════════════ --}}
    <div class="toolbar no-print">
        <span class="name">{{ $employee->full_name }}</span>

        <button type="button" class="btn-print" onclick="window.print()" title="Print or Save as PDF">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659" />
            </svg>
            Print
        </button>

        <button type="button" class="btn-download" onclick="downloadPDF()" title="Download as PDF">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            Download PDF
        </button>

        <button type="button" class="btn-close" onclick="window.close()" title="Close">✕</button>
    </div>

    <div class="container">

        {{-- ═════════════════ HEADER ═════════════════ --}}
        <div class="header">
            <div class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="Company Logo">
            </div>
            <div class="title-wrap">
                <h1>ប្រវត្តិរូបដាក់ពាក្យ</h1>
                <div class="subtitle">Job Application Form</div>
            </div>
            <div class="meta">
                <div>ID</div>
                <div style="color: var(--g-800); font-weight: 700;">{{ $employee->employee_id }}</div>
            </div>
        </div>

        {{-- ═════════════════ PERSONAL INFO ═════════════════ --}}
        <div class="personal-header">
            <div class="section-title"><span class="num">01</span> ព័ត៌មានផ្ទាល់ខ្លួន</div>
            <div class="photo-box">
                @if ($employee->profile_photo)
                    <img src="{{ route('employees.photo', $employee) }}" alt="Photo">
                @else
                    រូបថត<br>៤x៦
                @endif
            </div>
        </div>

        <table>
            <tr>
                <td class="form-label">ឈ្មោះជាអក្សរខ្មែរ:</td>
                <td colspan="3">{{ $employee->khmer_name ?? $employee->full_name }}</td>
                <td class="form-label">ឈ្មោះជាអក្សរឡាតាំង:</td>
                <td colspan="3">{{ $employee->full_name }}</td>
            </tr>
            <tr>
                <td class="form-label">ភេទ:</td>
                <td>
                    <span class="checkbox-box {{ $employee->gender === 'male' ? 'checkbox-checked' : '' }}"></span>
                    ប្រុស
                    <span class="checkbox-box {{ $employee->gender === 'female' ? 'checkbox-checked' : '' }}"
                        style="margin-left: 10px;"></span> ស្រី
                </td>
                <td class="form-label">អាយុ:</td>
                <td>{{ $employee->date_of_birth ? $employee->date_of_birth->age : '' }}</td>
                <td class="form-label">ថ្ងៃខែឆ្នាំកំណើត:</td>
                <td colspan="3">{{ $employee->date_of_birth?->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="form-label">ទីកន្លែងកំណើត:</td>
                <td colspan="3">{{ $employee->place_of_birth ?: '—' }}</td>
                <td class="form-label">សញ្ជាតិ:</td>
                <td>{{ $employee->nationality === 'Cambodian' ? 'ខ្មែរ' : $employee->nationality ?? '—' }}</td>
                <td class="form-label">ជនជាតិ:</td>
                <td>
                    {{ match ($employee->ethnicity) {
                        'Khmer' => 'ខ្មែរ',
                        'Chinese' => 'ចិន',
                        'Vietnamese' => 'វៀតណាម',
                        'Cham' => 'ចាម',
                        'Indian' => 'ឥណ្ឌា',
                        default => $employee->ethnicity ?? '—',
                    } }}
                </td>
            </tr>
            <tr>
                <td class="form-label">កម្រិតសិក្សា:</td>
                <td colspan="3">
                    {{ $employee->primary_school_years ? 'បឋមសិក្សា: ' . $employee->primary_school_years : '' }}
                </td>
                <td class="form-label">សាសនា:</td>
                <td>
                    {{ match ($employee->religion) {
                        'Buddhism' => 'ពុទ្ធសាសនា',
                        'Christianity' => 'គ្រិស្តសាសនា',
                        'Islam' => 'អ៊ីស្លាម',
                        'Hinduism' => 'ហិណ្ឌូសាសនា',
                        'None' => 'គ្មាន',
                        default => $employee->religion ?? '—',
                    } }}
                </td>
                <td class="form-label">លេខអត្តសញ្ញាណ:</td>
                <td>
                    {{ auth()->user()->hasPermission('employees.view_national_id') ? $employee->national_id ?? '—' : '●●●●●●' }}
                </td>
            </tr>
            <tr>
                <td class="form-label">ទូរស័ព្ទ:</td>
                <td colspan="3">{{ $employee->primary_phone }}</td>
                <td class="form-label">អ៊ីមែល:</td>
                <td colspan="3">{{ $employee->personal_email ?: $employee->company_email }}</td>
            </tr>
            <tr>
                <td class="form-label">អាសយដ្ឋានបច្ចុប្បន្ន:</td>
                <td colspan="7">
                    {{ collect([
                        $employee->house_number ? 'ផ្ទះលេខ ' . $employee->house_number : null,
                        $employee->group_name ? 'ក្រុម ' . $employee->group_name : null,
                        $employee->village ? 'ភូមិ ' . $employee->village : null,
                        $employee->commune ? 'ឃុំ/សង្កាត់ ' . $employee->commune : null,
                        $employee->district ? 'ស្រុក/ខណ្ឌ ' . $employee->district : null,
                        $employee->province ? 'ខេត្ត/ក្រុង ' . $employee->province : null,
                    ])->filter()->join(', ') ?:
                        $employee->current_address ?? '—' }}
                </td>
            </tr>
            <tr>
                <td class="form-label">តួនាទី:</td>
                <td colspan="3">{{ $employee->position?->name ?? ($employee->job_title ?? '—') }}</td>
                <td class="form-label">ផ្នែក:</td>
                <td colspan="3">{{ $employee->department?->name ?? '—' }}</td>
            </tr>
            <tr>
                <td class="form-label">ប្រភេទធនាគារ:</td>
                <td colspan="7">
                    <span
                        class="checkbox-box {{ $employee->bank_name === 'ACLEDA Bank' ? 'checkbox-checked' : '' }}"></span>
                    ACLEDA Bank
                    <span class="checkbox-box {{ $employee->bank_name === 'Wing Bank' ? 'checkbox-checked' : '' }}"
                        style="margin-left: 15px;"></span> Wing Bank
                    <span
                        class="checkbox-box {{ in_array($employee->bank_name, ['ABA Bank', 'ABA']) ? 'checkbox-checked' : '' }}"
                        style="margin-left: 15px;"></span> ABA Bank
                    <span
                        class="checkbox-box {{ $employee->bank_name && !in_array($employee->bank_name, ['ACLEDA Bank', 'Wing Bank', 'ABA Bank', 'ABA']) ? 'checkbox-checked' : '' }}"
                        style="margin-left: 15px;"></span> Other: {{ $employee->bank_name ?: '__________' }}
                </td>
            </tr>
        </table>

        {{-- ═════════════════ EMERGENCY CONTACT ═════════════════ --}}
        <div class="section-title"><span class="num">02</span> ព័ត៌មានទាក់ទងសង្គ្រោះបន្ទាន់ / អ្នកធានា</div>
        <table>
            @php $contacts = $employee->emergencyContacts->take(2); @endphp
            @forelse ($contacts as $c)
                <tr>
                    <td class="form-label" style="width: 12%;">ឈ្មោះ:</td>
                    <td style="width: 30%;">{{ $c->contact_name }}</td>
                    <td class="form-label" style="width: 12%;">ត្រូវជា:</td>
                    <td style="width: 15%;">{{ ucfirst($c->relationship) }}</td>
                    <td class="form-label" style="width: 12%;">លេខទូរស័ព្ទ:</td>
                    <td colspan="3">{{ $c->phone_number }}</td>
                </tr>
            @empty
                @for ($i = 0; $i < 2; $i++)
                    <tr>
                        <td class="form-label">ឈ្មោះ:</td>
                        <td></td>
                        <td class="form-label">ត្រូវជា:</td>
                        <td></td>
                        <td class="form-label">លេខទូរស័ព្ទ:</td>
                        <td colspan="3"></td>
                    </tr>
                @endfor
            @endforelse
        </table>

        {{-- ═════════════════ EDUCATION ═════════════════ --}}
        <div class="section-title"><span class="num">03</span> ការសិក្សា</div>
        <table>
            <tr>
                <th style="width: 20%;">បឋមសិក្សា</th>
                <th style="width: 20%;">អនុវិទ្យាល័យ</th>
                <th style="width: 20%;">វិទ្យាល័យ</th>
                <th colspan="3">បរិញ្ញាបត្រ / ជំនាញ</th>
            </tr>
            <tr>
                <td class="center">
                    <span class="checkbox-box {{ $employee->primary_school_years ? 'checkbox-checked' : '' }}"></span>
                    {{ $employee->primary_school_years ?: '1 2 3 4 5 6' }}
                </td>
                <td class="center">
                    <span
                        class="checkbox-box {{ $employee->secondary_school_years ? 'checkbox-checked' : '' }}"></span>
                    {{ $employee->secondary_school_years ?: '7 8 9' }}
                </td>
                <td class="center">
                    <span class="checkbox-box {{ $employee->high_school_years ? 'checkbox-checked' : '' }}"></span>
                    {{ $employee->high_school_years ?: '10 11 12' }}
                </td>
                <td colspan="3" style="vertical-align: top;">
                    @php
                        $higherEdus = $employee->educations->filter(
                            fn($e) => !in_array($e->education_level, [
                                'Primary School',
                                'Secondary School',
                                'High School',
                            ]),
                        );
                    @endphp
                    @forelse ($higherEdus as $edu)
                        <div style="margin-bottom: 4px;">
                            <span class="checkbox-box checkbox-checked"></span>
                            {{ $edu->degree ?: $edu->education_level }}
                            ({{ $edu->school_name }}{{ $edu->graduation_year ? ', ' . $edu->graduation_year : '' }})
                        </div>
                    @empty
                        <div>&nbsp;</div>
                        <div>&nbsp;</div>
                    @endforelse
                </td>
            </tr>
        </table>

        {{-- ═════════════════ LANGUAGES ═════════════════ --}}
        <div class="section-title"><span class="num">04</span> អក្សរសាស្ត្រដែលអាចប្រើបាន</div>
        <table>
            <tr>
                <td class="form-label" style="width: 15%;">ភាសាកំណើត:</td>
                <td style="width: 35%;">{{ $employee->native_language ?: 'ខ្មែរ' }}</td>
                <td class="form-label" style="width: 15%;">ភាសាបរទេស:</td>
                <td style="width: 35%;">{{ $employee->foreign_language ?: '—' }}</td>
            </tr>
        </table>

        {{-- ═════════════════ WORK EXPERIENCE ═════════════════ --}}
        <div class="section-title"><span class="num">05</span> ការងារដែលធ្លាប់បំពេញកន្លងមក</div>
        <table>
            <tr>
                <th style="width: 5%;">ល.រ</th>
                <th style="width: 40%;">ឈ្មោះក្រុមហ៊ុន</th>
                <th style="width: 25%;">ដំណែង</th>
                <th style="width: 30%;">ចាប់ផ្តើម និង បញ្ចប់</th>
            </tr>
            @forelse ($employee->workExperiences->take(3) as $exp)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $exp->company_name }}</td>
                    <td>{{ $exp->position ?: '—' }}</td>
                    <td class="center nowrap">{{ $exp->start_date?->format('m/Y') ?? '—' }} —
                        {{ $exp->end_date?->format('m/Y') ?? 'បច្ចុប្បន្ន' }}</td>
                </tr>
            @empty
                @for ($i = 1; $i <= 3; $i++)
                    <tr>
                        <td class="center">{{ $i }}</td>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            @endforelse
        </table>

        {{-- ═════════════════ MARITAL STATUS ═════════════════ --}}
        <div class="section-title"><span class="num">06</span> ស្ថានភាពគ្រួសារ</div>
        <table>
            <tr>
                <td class="center" style="width: 25%;">
                    <span
                        class="checkbox-box {{ $employee->marital_status === 'single' ? 'checkbox-checked' : '' }}"></span>
                    នៅលីវ
                </td>
                <td class="center" style="width: 25%;">
                    <span
                        class="checkbox-box {{ $employee->marital_status === 'married' ? 'checkbox-checked' : '' }}"></span>
                    របៀបការ
                </td>
                <td class="center" style="width: 25%;">
                    <span
                        class="checkbox-box {{ in_array($employee->marital_status, ['widowed', 'divorced']) ? 'checkbox-checked' : '' }}"></span>
                    ពោះម៉ាយ/ម៉េម៉ាយ
                </td>
                <td class="center" style="width: 25%;">
                    <span
                        class="checkbox-box {{ $employee->marital_status === 'other' ? 'checkbox-checked' : '' }}"></span>
                    ផ្សេងៗ
                </td>
            </tr>
        </table>

        {{-- ═════════════════ DEPENDENTS ═════════════════ --}}
        <table style="margin-top: 0;">
            <tr>
                <th style="width: 20%;">ឈ្មោះពេញ</th>
                <th style="width: 15%;">ភេទ</th>
                <th style="width: 15%;">ថ្ងៃខែឆ្នាំកំណើត</th>
                <th style="width: 20%;">អាសយដ្ឋាន</th>
                <th style="width: 15%;">មុខរបរ</th>
                <th style="width: 15%;">ទំនាក់ទំនង</th>
            </tr>
            @forelse ($employee->dependents->take(5) as $index => $dep)
                <tr>
                    <td>{{ $index + 1 }}. {{ $dep->dependent_name }}</td>
                    <td class="center">
                        <div class="gender-pill-group">
                            <span class="gender-pill male {{ $dep->gender === 'male' ? 'active' : '' }}">ប្រុស</span>
                            <span
                                class="gender-pill female {{ $dep->gender === 'female' ? 'active' : '' }}">ស្រី</span>
                        </div>
                    </td>
                    <td class="center nowrap">{{ $dep->date_of_birth?->format('d/m/Y') }}</td>
                    <td>{{ $dep->address }}</td>
                    <td>{{ $dep->occupation ?: '—' }}</td>
                    <td class="center">
                        @php
                            $relationLabels = [
                                'spouse' => 'ប្រពន្ធ/ប្តី',
                                'husband' => 'ប្តី',
                                'wife' => 'ប្រពន្ធ',
                                'son' => 'កូនប្រុស',
                                'daughter' => 'កូនស្រី',
                                'child' => 'កូន',
                                'father' => 'ឪពុក',
                                'mother' => 'ម្តាយ',
                                'other' => 'ផ្សេងៗ',
                            ];
                            $rel = $dep->relationship ?? '';
                            $relLabel = $relationLabels[$rel] ?? ($rel ?: '—');
                        @endphp
                        <span
                            style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:9999px;font-size:9.5px;font-weight:600;background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;white-space:nowrap;">
                            {{ $relLabel }}
                        </span>
                    </td>
                </tr>
            @empty
                @for ($i = 1; $i <= 2; $i++)
                    <tr>
                        <td>{{ $i }}. ឈ្មោះ ៖</td>
                        <td class="center">
                            <div class="gender-pill-group">
                                <span class="gender-pill male">ប្រុស</span>
                                <span class="gender-pill female">ស្រី</span>
                            </div>
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="center">
                            <span
                                style="display:inline-flex;align-items:center;justify-content:center;padding:3px 10px;border-radius:9999px;font-size:9.5px;font-weight:600;background:#f1f5f9;color:#94a3b8;border:1px solid #e2e8f0;white-space:nowrap;">
                                —
                            </span>
                        </td>
                    </tr>
                @endfor
            @endforelse
            <tr>
                <td colspan="6" style="font-size: 9.5px; padding: 7px 11px;">
                    តើបុគ្គលនោះ មានចំណូលផ្ទាល់ខ្លួនឬទេ?
                    មាន <span
                        class="checkbox-box {{ optional($employee->dependents->first())->has_own_income ? 'checkbox-checked' : '' }}"></span>
                    មិនមាន <span
                        class="checkbox-box {{ optional($employee->dependents->first())->has_own_income === false ? 'checkbox-checked' : '' }}"></span>
                </td>
            </tr>
        </table>

        {{-- ═════════════════ CURRENT ADDRESS ═════════════════ --}}
        <div class="section-title"><span class="num">07</span> អាសយដ្ឋានបច្ចុប្បន្ន</div>
        <table>
            <tr>
                <td class="form-label" style="width: 10%;">ផ្ទះលេខ:</td>
                <td style="width: 15%;">{{ $employee->house_number }}</td>
                <td class="form-label" style="width: 10%;">ក្រុម/ភូមិ:</td>
                <td style="width: 15%;">{{ $employee->group_name ?? $employee->village }}</td>
                <td class="form-label" style="width: 12%;">សង្កាត់/ឃុំ:</td>
                <td style="width: 15%;">{{ $employee->commune }}</td>
                <td class="form-label" style="width: 10%;">ខណ្ឌ/ស្រុក:</td>
                <td style="width: 13%;">{{ $employee->district }}</td>
            </tr>
            <tr>
                <td class="form-label">ខេត្ត/ក្រុង:</td>
                <td colspan="3">{{ $employee->province }}</td>
                <td class="form-label">លេខទូរស័ព្ទ:</td>
                <td colspan="3">{{ $employee->primary_phone }}</td>
            </tr>
            <tr>
                <td class="form-label">ស្នាក់នៅ:</td>
                <td colspan="7">
                    <span
                        class="checkbox-box {{ $employee->accommodation === 'inside' ? 'checkbox-checked' : '' }}"></span>
                    ស្នាក់ក្នុងក្រុមហ៊ុន
                    <span class="checkbox-box {{ $employee->accommodation === 'outside' ? 'checkbox-checked' : '' }}"
                        style="margin-left: 15px;"></span> ស្នាក់ក្រៅក្រុមហ៊ុន
                </td>
            </tr>
        </table>

        {{-- ═════════════════ FOOTER NOTE ═════════════════ --}}
        <div class="footer-note">
            ប្រសិនបើការធានានេះ ពិតជាត្រឹមត្រូវ និងគោរពតាមលក្ខខណ្ឌរបស់ក្រុមហ៊ុន។
            ខ្ញុំបានព្រមព្រៀងដោយស្ម័គ្រចិត្តក្នុងការផ្តល់ព័ត៌មានខាងលើនេះ។
            សូមទទួលខុសត្រូវចំពោះព័ត៌មានទាំងអស់។
        </div>

        {{-- ═════════════════ SIGNATURES ═════════════════ --}}
        <div class="signatures">
            <div class="signature-box">
                <div class="signature-title">ហត្ថលេខា អ្នកសុំការងារ</div>
                <div class="signature-details">
                    <div class="signature-col">
                        <div class="signature-label">Signature</div>
                        <div class="signature-line"></div>
                    </div>
                    <div class="signature-col">
                        <div class="signature-label">Fingerprint</div>
                        <div class="fingerprint-box">
                            @if ($employee->fingerprint_image)
                                <img src="{{ route('employees.fingerprint', $employee) }}" alt="Fingerprint">
                            @else
                                <span class="fingerprint-icon">☝</span>
                                <span>សង្កត់មេដៃ</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="signature-name">{{ $employee->full_name }}</div>
                <div class="signature-date">ថ្ងៃទី........ ខែ........ ឆ្នាំ........</div>
            </div>

            <div class="signature-box">
                <div class="signature-title">ហត្ថលេខា អ្នកធានា</div>
                <div class="signature-details">
                    <div class="signature-col">
                        <div class="signature-label">Signature</div>
                        <div class="signature-line"></div>
                    </div>
                    <div class="signature-col">
                        <div class="signature-label">Fingerprint</div>
                        <div class="fingerprint-box">
                            @if ($employee->guarantor_fingerprint_image)
                                <img src="{{ route('employees.guarantor-fingerprint', $employee) }}"
                                    alt="Guarantor Fingerprint">
                            @else
                                <span class="fingerprint-icon">☝</span>
                                <span>សង្កត់មេដៃ</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="signature-name">
                    {{ $employee->guarantor_name ?: '........................................' }}</div>
                <div class="signature-date">ថ្ងៃទី........ ខែ........ ឆ្នាំ........</div>
            </div>
        </div>

        <div class="print-timestamp">
            Printed on {{ now()->format('d M Y H:i') }} — ID: {{ $employee->employee_id }}
        </div>
    </div>

    <script>
        function downloadPDF() {
            const originalTitle = document.title;
            document.title = 'Job Application - {{ $employee->employee_id }} - {{ $employee->full_name }}';
            window.print();
            setTimeout(() => {
                document.title = originalTitle;
            }, 1000);
        }
    </script>

</body>

</html>
