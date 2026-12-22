<?php

namespace App\Http\Controllers;

use App\Exports\EmployeesExport;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmploymentStatus;
use App\Models\Office;
use App\Models\Position;
use App\Services\ActivityLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeExportController extends Controller
{
    /**
     * Show export form (filters + format choice).
     */
    public function form()
    {
        return view('employees.export', [
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'statuses'    => EmploymentStatus::orderBy('name')->get(['id', 'name']),
            'offices'     => Office::orderBy('name')->get(['id', 'name']),
            'positions'   => Position::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Handle export. Format = xlsx | csv | pdf.
     */
    public function export(Request $request)
    {
        $request->validate([
            'format'        => ['required', 'in:xlsx,csv,pdf'],
            'status_id'     => ['nullable', 'exists:employment_statuses,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'office_id'     => ['nullable', 'exists:offices,id'],
            'position_id'   => ['nullable', 'exists:positions,id'],
            'date_from'     => ['nullable', 'date'],
            'date_to'       => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $query = $this->buildQuery($request);
        $filename = 'employees-' . now()->format('Ymd-His');

        ActivityLogger::log(
            'employees.exported',
            'employees',
            null,
            "Exported employees ({$request->format}) " .
                $this->describeFilters($request)
        );

        switch ($request->format) {
            case 'xlsx':
                return Excel::download(new EmployeesExport($query), $filename . '.xlsx');

            case 'csv':
                return Excel::download(
                    new EmployeesExport($query),
                    $filename . '.csv',
                    \Maatwebsite\Excel\Excel::CSV
                );

            case 'pdf':
                $employees = $query->with([
                    'department',
                    'position',
                    'employmentStatus',
                    'office',
                ])->orderBy('full_name')->get();

                $pdf = Pdf::loadView('employees.export-pdf', [
                    'employees' => $employees,
                    'filters'   => $this->filterSummary($request),
                ])->setPaper('a4', 'landscape');

                return $pdf->download($filename . '.pdf');
        }

        abort(400);
    }

    /* ───────────────────────── helpers ───────────────────────── */

    private function buildQuery(Request $request)
    {
        return Employee::query()
            ->when($request->status_id,     fn($q, $v) => $q->where('employment_status_id', $v))
            ->when($request->department_id, fn($q, $v) => $q->where('department_id', $v))
            ->when($request->office_id,     fn($q, $v) => $q->where('office_id', $v))
            ->when($request->position_id,   fn($q, $v) => $q->where('position_id', $v))
            ->when($request->date_from,     fn($q, $v) => $q->whereDate('hire_date', '>=', $v))
            ->when($request->date_to,       fn($q, $v) => $q->whereDate('hire_date', '<=', $v))
            ->orderBy('full_name');
    }

    private function describeFilters(Request $request): string
    {
        $parts = [];
        if ($request->status_id)     $parts[] = 'status=' . optional(EmploymentStatus::find($request->status_id))->name;
        if ($request->department_id) $parts[] = 'dept=' . optional(Department::find($request->department_id))->name;
        if ($request->office_id)     $parts[] = 'office=' . optional(Office::find($request->office_id))->name;
        if ($request->position_id)   $parts[] = 'pos=' . optional(Position::find($request->position_id))->name;
        if ($request->date_from)     $parts[] = 'from=' . $request->date_from;
        if ($request->date_to)       $parts[] = 'to=' . $request->date_to;
        return $parts ? implode(', ', $parts) : 'all employees';
    }

    private function filterSummary(Request $request): array
    {
        return [
            'status'     => $request->status_id     ? EmploymentStatus::find($request->status_id)?->name : 'All',
            'department' => $request->department_id ? Department::find($request->department_id)?->name : 'All',
            'office'     => $request->office_id     ? Office::find($request->office_id)?->name : 'All',
            'position'   => $request->position_id   ? Position::find($request->position_id)?->name : 'All',
            'date_from'  => $request->date_from,
            'date_to'    => $request->date_to,
        ];
    }
}
