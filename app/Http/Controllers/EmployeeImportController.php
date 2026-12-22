<?php

namespace App\Http\Controllers;

use App\Imports\EmployeesImport;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeImportController extends Controller
{
    /** Allowed columns in the template (order matters for template download). */
    public const TEMPLATE_COLUMNS = [
        'employee_id',
        'first_name',
        'middle_name',
        'last_name',
        'khmer_name',
        'gender',
        'date_of_birth',
        'place_of_birth',
        'nationality',
        'ethnicity',
        'religion',
        'marital_status',
        'national_id',
        'passport_number',
        'tax_id',
        'personal_email',
        'company_email',
        'primary_phone',
        'secondary_phone',
        'house_number',
        'group_name',
        'village',
        'commune',
        'district',
        'province',
        'country',
        'current_address',
        'permanent_address',
        'job_title',
        'company_code',
        'office_code',
        'department_code',
        'position_code',
        'employment_type_code',
        'employment_status_code',
        'hire_date',
        'contract_start_date',
        'contract_end_date',
        'probation_start_date',
        'probation_end_date',
        'salary',
        'payment_method',
        'bank_name',
        'bank_account_number',
        'native_language',
        'foreign_language',
        'primary_school_years',
        'secondary_school_years',
        'high_school_years',
        'guarantor_name',
        'guarantor_phone',
    ];

    public function showForm()
    {
        return view('employees.import');
    }

    public function downloadTemplate()
    {
        $headers = self::TEMPLATE_COLUMNS;

        // Sample rows
        $sample = [
            [
                'EMP-2025-001',
                'Sophal',
                '',
                'Chan',
                'សុផល ច័ន្ទ',
                'male',
                '1990-05-15',
                'Phnom Penh',
                'Cambodian',
                'Khmer',
                'Buddhism',
                'married',
                'KH012345678',
                '',
                'TIN12345',
                'sophal.chan@example.com',
                'sophal@company.test',
                '+85512345678',
                '',
                '123',
                'Group A',
                'Village 1',
                'Wat Phnom',
                'Daun Penh',
                'Phnom Penh',
                'Cambodia',
                'Phnom Penh',
                'Kampong Cham',
                'HR Officer',
                'HQ',
                'PNP-HQ',
                'HR',
                'HR-OFF',
                'full_time',
                'active',
                '2025-01-15',
                '2025-01-15',
                '2027-01-15',
                '2025-01-15',
                '2025-04-15',
                800,
                'bank_transfer',
                'ACLEDA Bank',
                '000123456789',
                'Khmer',
                'English (Intermediate)',
                '1 2 3 4 5 6',
                '7 8 9',
                '10 11 12',
                'Guarantor Sok',
                '+85598765432',
            ],
        ];

        return Excel::download(
            new class($headers, $sample) implements
                \Maatwebsite\Excel\Concerns\FromArray,
                \Maatwebsite\Excel\Concerns\WithHeadings,
                \Maatwebsite\Excel\Concerns\WithColumnWidths,
                \Maatwebsite\Excel\Concerns\WithStyles
            {
                public function __construct(private array $headers, private array $sample) {}

                public function array(): array
                {
                    return $this->sample;
                }
                public function headings(): array
                {
                    return $this->headers;
                }

                public function columnWidths(): array
                {
                    $widths = [];
                    foreach (range('A', 'Z') as $c) {
                        $widths[$c] = 20;
                    }
                    foreach (['AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY'] as $c) {
                        $widths[$c] = 20;
                    }
                    return $widths;
                }

                public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet)
                {
                    return [
                        1 => [
                            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4338CA']]
                        ],
                    ];
                }
            },
            'employee-import-template.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $import = new EmployeesImport();

        try {
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to read file: ' . $e->getMessage());
        }

        if (!empty($import->errors)) {
            return back()
                ->with('import_errors', $import->errors)
                ->with('error', count($import->errors) . ' row(s) failed validation. Nothing was imported.');
        }

        if ($import->totalRows === 0) {
            return back()->with('error', 'The file contains no data rows.');
        }

        ActivityLogger::log(
            'employee.imported',
            'employees',
            null,
            "Imported {$import->totalRows} employees from file"
        );

        return back()->with(
            'success',
            "Imported {$import->totalRows} employee(s) successfully."
        );
    }
}
