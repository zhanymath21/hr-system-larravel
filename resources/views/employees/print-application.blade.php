<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application Form - {{ $employee->full_name }}</title>

    <!-- Menggunakan Google Font untuk Tampilan Lebih Profesional (Noto Sans Khmer) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;700&family=Battambang:wght@400;700&display=swap"
        rel="stylesheet">

    <style>
        @page {
            margin: 15mm 15mm;
            size: A4;
        }

        body {
            font-family: 'Battambang', 'Noto Sans Khmer', Arial, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            background: #fff;
            margin: 0;
            padding: 0;
            line-height: 1.5;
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
                page-break-after: auto;
            }
        }

        .container {
            max-width: 210mm;
            margin: 0 auto;
            padding: 10px;
        }

        /* ── Header ── */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 22px;
            margin: 0;
            text-align: center;
            flex-grow: 1;
            font-family: 'Khmer M1', 'Noto Sans Khmer', Arial, sans-serif;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .logo {
            width: 60px;
            height: 60px;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* ── Personal Header (Title + Photo) ── */
        .personal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 20px;
            margin-bottom: 0;
        }

        .personal-header .section-title {
            margin: 0;
            border-bottom: 2px solid #000;
            flex-grow: 1;
            padding-bottom: 5px;
            font-size: 14px;
        }

        .photo-box {
            width: 85px;
            height: 110px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            text-align: center;
            color: #666;
            background: #fafafa;
            margin-left: 15px;
            position: relative;
            top: 1px;
            /* Menyatu dengan garis border tabel */
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ── Tables ── */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 11px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: middle;
        }

        th {
            background-color: #f2f2f2;
            font-weight: 700;
            text-align: center;
        }

        .form-label {
            font-weight: 700;
            background-color: #fafafa;
            white-space: nowrap;
            width: 15%;
        }

        /* ── Section Titles ── */
        .section-title {
            font-weight: 700;
            font-size: 13px;
            margin: 20px 0 8px 0;
            padding: 4px 0;
            border-bottom: 2px solid #000;
            text-transform: uppercase;
        }

        /* ── Checkboxes ── */
        .checkbox-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 13px;
            height: 13px;
            border: 1px solid #000;
            margin-right: 5px;
            vertical-align: middle;
            font-size: 11px;
            font-weight: bold;
            background: #fff;
        }

        .checkbox-checked::before {
            content: "✓";
            line-height: 1;
        }

        /* ── Signatures ── */
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            page-break-inside: avoid;
            padding: 0 20px;
        }

        .signature-box {
            width: 40%;
            text-align: center;
        }

        .signature-title {
            font-weight: 700;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .signature-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .signature-col {
            width: 48%;
        }

        .signature-label {
            font-size: 10px;
            margin-bottom: 5px;
            color: #444;
        }

        .signature-line {
            border-bottom: 1px dotted #000;
            height: 60px;
            margin-bottom: 5px;
        }

        .fingerprint-box {
            border: 1.5px dashed #000;
            height: 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #fafafa;
            border-radius: 4px;
            overflow: hidden;
        }

        .fingerprint-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .fingerprint-icon {
            font-size: 24px;
            color: #888;
            margin-bottom: 2px;
        }

        /* ── Footer ── */
        .footer-note {
            font-size: 10px;
            margin-top: 25px;
            text-align: justify;
            color: #333;
            line-height: 1.6;
        }

        .print-timestamp {
            margin-top: 30px;
            font-size: 9px;
            color: #999;
            text-align: right;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>

<body>

    <!-- Floating Print Button -->
    <div class="no-print"
        style="position: fixed; top: 20px; right: 20px; z-index: 1000; background: #fff; padding: 12px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: flex; gap: 10px; align-items: center;">
        <span style="font-size: 13px; font-weight: bold; color: #333;">{{ $employee->full_name }}</span>
        <button onclick="window.print()"
            style="background: #16a34a; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 14px;">
            🖨️ Print / PDF
        </button>
        <button onclick="window.close()"
            style="background: #e5e7eb; color: #333; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 14px;">
            ✕
        </button>
    </div>

    <div class="container">

        {{-- ═══════════════════════ HEADER ═══════════════════════ --}}
        <div class="header">
            <div class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="Company Logo">
            </div>
            <h1>ប្រវត្តិរូបដាក់ពាក្យ</h1>
            <div style="width: 60px;"></div> {{-- Spacer --}}
        </div>

        {{-- ═══════════════════════ PERSONAL INFO ═══════════════════════ --}}
        <div class="personal-header">
            <div class="section-title">ព័ត៌មានផ្ទាល់ខ្លួន</div>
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
                <td class="form-label">កម្រិតគោត្រស:</td>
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

        {{-- ═══════════════════════ EMERGENCY CONTACT ═══════════════════════ --}}
        <div class="section-title">ព័ត៌មានទាក់ទងសង្គ្រោះបន្ទាន់ / អ្នកធានា</div>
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
                <tr>
                    <td class="form-label">ឈ្មោះ:</td>
                    <td></td>
                    <td class="form-label">ត្រូវជា:</td>
                    <td></td>
                    <td class="form-label">លេខទូរស័ព្ទ:</td>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="form-label">ឈ្មោះ:</td>
                    <td></td>
                    <td class="form-label">ត្រូវជា:</td>
                    <td></td>
                    <td class="form-label">លេខទូរស័ព្ទ:</td>
                    <td colspan="3"></td>
                </tr>
            @endforelse
        </table>

        {{-- ═══════════════════════ EDUCATION ═══════════════════════ --}}
        <div class="section-title">ការសិក្សា</div>
        <table>
            <tr>
                <th style="width: 20%;">បឋមសិក្សា</th>
                <th style="width: 20%;">អនុវិទ្យាល័យ</th>
                <th style="width: 20%;">វិទ្យាល័យ</th>
                <th colspan="3">បរិញ្ញាបត្រ / ជំនាញ</th>
            </tr>
            <tr>
                <td style="text-align: center;">
                    <span class="checkbox-box {{ $employee->primary_school_years ? 'checkbox-checked' : '' }}"></span>
                    {{ $employee->primary_school_years ?: '1 2 3 4 5 6' }}
                </td>
                <td style="text-align: center;">
                    <span
                        class="checkbox-box {{ $employee->secondary_school_years ? 'checkbox-checked' : '' }}"></span>
                    {{ $employee->secondary_school_years ?: '7 8 9' }}
                </td>
                <td style="text-align: center;">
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

        {{-- ═══════════════════════ LANGUAGES ═══════════════════════ --}}
        <div class="section-title">អក្សរសាស្ត្រដែលអាចប្រើបាន</div>
        <table>
            <tr>
                <td class="form-label" style="width: 15%;">ភាសាកំណើត:</td>
                <td style="width: 35%;">{{ $employee->native_language ?: 'ខ្មែរ' }}</td>
                <td class="form-label" style="width: 15%;">ភាសាបរទេស:</td>
                <td style="width: 35%;">{{ $employee->foreign_language ?: '—' }}</td>
            </tr>
        </table>

        {{-- ═══════════════════════ WORK EXPERIENCE ═══════════════════════ --}}
        <div class="section-title">ការងារដែលធ្លាប់បំពេញកន្លងមក</div>
        <table>
            <tr>
                <th style="width: 5%;">ល.រ</th>
                <th style="width: 40%;">ឈ្មោះក្រុមហ៊ុន</th>
                <th style="width: 25%;">ដំណែង</th>
                <th style="width: 30%;">ចាប់ផ្តើម និង បញ្ចប់</th>
            </tr>
            @forelse ($employee->workExperiences->take(3) as $exp)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $exp->company_name }}</td>
                    <td>{{ $exp->position ?: '—' }}</td>
                    <td style="text-align: center;">{{ $exp->start_date?->format('m/Y') ?? '—' }} -
                        {{ $exp->end_date?->format('m/Y') ?? 'បច្ចុប្បន្ន' }}</td>
                </tr>
            @empty
                @for ($i = 1; $i <= 3; $i++)
                    <tr>
                        <td style="text-align: center;">{{ $i }}</td>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            @endforelse
        </table>

        {{-- ═══════════════════════ MARITAL STATUS ═══════════════════════ --}}
        <div class="section-title">ស្ថានភាពគ្រួសារ</div>
        <table>
            <tr>
                <td style="width: 25%; text-align: center;">
                    <span
                        class="checkbox-box {{ $employee->marital_status === 'single' ? 'checkbox-checked' : '' }}"></span>
                    នៅលីវ
                </td>
                <td style="width: 25%; text-align: center;">
                    <span
                        class="checkbox-box {{ $employee->marital_status === 'married' ? 'checkbox-checked' : '' }}"></span>
                    លោក/លោកស្រី
                </td>
                <td style="width: 25%; text-align: center;">
                    <span
                        class="checkbox-box {{ in_array($employee->marital_status, ['widowed', 'divorced']) ? 'checkbox-checked' : '' }}"></span>
                    ពោះម៉ាយ
                </td>
                <td style="width: 25%; text-align: center;">
                    <span
                        class="checkbox-box {{ $employee->marital_status === 'other' ? 'checkbox-checked' : '' }}"></span>
                    ផ្សេងៗ
                </td>
            </tr>
        </table>

        {{-- ═══════════════════════ DEPENDENTS ═══════════════════════ --}}
        <table style="margin-top: 0;">
            <tr>
                <th style="width: 20%;">ឈ្មោះពេញ</th>
                <th style="width: 15%;">ភេទ</th>
                <th style="width: 15%;">ថ្ងៃខែឆ្នាំកំណើត</th>
                <th style="width: 20%;">អាសយដ្ឋាន</th>
                <th style="width: 15%;">មុខរបរ</th>
                <th style="width: 15%;">ការគាំទ្រ</th>
            </tr>
            @forelse ($employee->dependents->take(5) as $index => $dep)
                <tr>
                    <td>{{ $index + 1 }}. {{ $dep->dependent_name }}</td>
                    <td style="text-align: center;">
                        <span class="checkbox-box {{ $dep->gender === 'male' ? 'checkbox-checked' : '' }}"></span>
                        ប្រុស
                        <span class="checkbox-box {{ $dep->gender === 'female' ? 'checkbox-checked' : '' }}"
                            style="margin-left: 5px;"></span> ស្រី
                    </td>
                    <td style="text-align: center;">{{ $dep->date_of_birth?->format('d/m/Y') }}</td>
                    <td>{{ $dep->address }}</td>
                    <td>{{ $dep->occupation ?: '—' }}</td>
                    <td style="text-align: center;">
                        <span
                            class="checkbox-box {{ $dep->is_financially_dependent ? 'checkbox-checked' : '' }}"></span>
                        គាំទ្រ
                        <span class="checkbox-box {{ !$dep->is_financially_dependent ? 'checkbox-checked' : '' }}"
                            style="margin-left: 5px;"></span> មិនគាំទ្រ
                    </td>
                </tr>
            @empty
                @for ($i = 1; $i <= 2; $i++)
                    <tr>
                        <td>{{ $i }}. ឈ្មោះ ៖</td>
                        <td style="text-align: center;"><span class="checkbox-box"></span> ប្រុស <span
                                class="checkbox-box" style="margin-left: 5px;"></span> ស្រី</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="text-align: center;"><span class="checkbox-box"></span> គាំទ្រ <span
                                class="checkbox-box" style="margin-left: 5px;"></span> មិនគាំទ្រ</td>
                    </tr>
                @endfor
            @endforelse
            <tr>
                <td colspan="6" style="font-size: 10px; padding: 6px;">
                    តើបុគ្គលនោះ មានចំណូលផ្ទាល់ខ្លួនឬទេ?
                    មាន <span
                        class="checkbox-box {{ optional($employee->dependents->first())->has_own_income ? 'checkbox-checked' : '' }}"></span>
                    មិនមាន <span
                        class="checkbox-box {{ optional($employee->dependents->first())->has_own_income === false ? 'checkbox-checked' : '' }}"></span>
                </td>
            </tr>
        </table>

        {{-- ═══════════════════════ CURRENT ADDRESS ═══════════════════════ --}}
        <div class="section-title">អាសយដ្ឋានបច្ចុប្បន្ន</div>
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
        </table>

        {{-- ═══════════════════════ FOOTER NOTE ═══════════════════════ --}}
        <div class="footer-note">
            ប្រសិនបើការធានានេះ ពិតជាត្រឹមត្រូវ និងគោរពតាមលក្ខខណ្ឌរបស់ក្រុមហ៊ុន។
            ខ្ញុំបានព្រមព្រៀងដោយស្ម័គ្រចិត្តក្នុងការផ្តល់ព័ត៌មានខាងលើនេះ។
            សូមទទួលខុសត្រូវចំពោះព័ត៌មានទាំងអស់។
        </div>

        {{-- ═══════════════════════ SIGNATURES ═══════════════════════ --}}
        <div class="signatures">
            {{-- Applicant --}}
            <div class="signature-box">
                <div class="signature-title">ហត្ថលេខា និង ឈ្មោះអ្នកសុំការងារ</div>
                <div class="signature-details">
                    <div class="signature-col">
                        <div class="signature-label">ហត្ថលេខា (Signature)</div>
                        <div class="signature-line"></div>
                    </div>
                    <div class="signature-col">
                        <div class="signature-label">ស្នាមមេដៃ (Fingerprint)</div>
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
                <div style="font-weight: bold; margin-bottom: 4px;">{{ $employee->full_name }}</div>
                <div>ថ្ងៃទី........ ខែ........ ឆ្នាំ........</div>
            </div>

            {{-- Guarantor --}}
            <div class="signature-box">
                <div class="signature-title">ហត្ថលេខា និង ឈ្មោះអ្នកធានា</div>
                <div class="signature-details">
                    <div class="signature-col">
                        <div class="signature-label">ហត្ថលេខា (Signature)</div>
                        <div class="signature-line"></div>
                    </div>
                    <div class="signature-col">
                        <div class="signature-label">ស្នាមមេដៃ (Fingerprint)</div>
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
                <div style="font-weight: bold; margin-bottom: 4px;">
                    {{ $employee->guarantor_name ?: '........................................' }}</div>
                <div>ថ្ងៃទី........ ខែ........ ឆ្នាំ........</div>
            </div>
        </div>

        {{-- Print timestamp --}}
        <div class="print-timestamp">
            Printed on {{ now()->format('d M Y H:i') }} — ID: {{ $employee->employee_id }}
        </div>
    </div>

</body>

</html>
