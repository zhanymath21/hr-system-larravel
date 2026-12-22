<?php

namespace App\Http\Controllers;

use App\Enums\CandidateStatus;
use App\Models\Candidate;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmploymentStatus;
use App\Models\EmploymentType;
use App\Services\ActivityLogger;
use App\Services\CandidateConversionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $query = Candidate::with(['department', 'convertedEmployee'])
            ->search($request->input('q'))
            ->filter([
                'status'        => $request->input('status'),
                'department_id' => $request->input('department_id'),
                'position'      => $request->input('position'),
                'from'          => $request->input('from'),
                'to'            => $request->input('to'),
            ]);

        return view('candidates.index', [
            'candidates'  => $query->orderByDesc('application_date')
                ->orderByDesc('id')
                ->paginate(20)
                ->withQueryString(),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'statuses'    => CandidateStatus::cases(),
        ]);
    }

    public function create()
    {
        return view('candidates.create', [
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'statuses'    => CandidateStatus::cases(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateCandidate($request);

        $data['status']     = $data['status'] ?? CandidateStatus::NEW->value;
        $data['created_by'] = auth()->id();

        $candidate = Candidate::create($data);

        // Log initial status
        $candidate->statusHistories()->create([
            'from_status' => null,
            'to_status'   => $candidate->status,
            'notes'       => 'Candidate created',
            'changed_by'  => auth()->id(),
        ]);

        ActivityLogger::log(
            'candidate.created',
            'candidates',
            $candidate->id,
            "Created candidate {$candidate->candidate_code} - {$candidate->full_name}"
        );

        return redirect()->route('candidates.show', $candidate)
            ->with('success', 'Candidate created successfully.');
    }

    public function show(Candidate $candidate)
    {
        $candidate->load([
            'department',
            'educations',
            'workExperiences',
            'documents.uploader',
            'interviews.interviewer',
            'statusHistories.changedBy',
            'convertedEmployee',
        ]);

        return view('candidates.show', [
            'candidate' => $candidate,
            'statuses'  => CandidateStatus::cases(),
        ]);
    }

    public function edit(Candidate $candidate)
    {
        return view('candidates.edit', [
            'candidate'   => $candidate,
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'statuses'    => CandidateStatus::cases(),
        ]);
    }

    public function update(Request $request, Candidate $candidate)
    {
        $data = $this->validateCandidate($request, $candidate);
        $oldStatus = $candidate->status;

        $candidate->update($data);

        // Record status change if different
        if (($data['status'] ?? $oldStatus) !== $oldStatus) {
            $candidate->statusHistories()->create([
                'from_status' => $oldStatus,
                'to_status'   => $candidate->status,
                'notes'       => 'Status changed via edit form',
                'changed_by'  => auth()->id(),
            ]);
        }

        ActivityLogger::log(
            'candidate.updated',
            'candidates',
            $candidate->id,
            "Updated candidate {$candidate->candidate_code}"
        );

        return redirect()->route('candidates.show', $candidate)
            ->with('success', 'Candidate updated successfully.');
    }

    public function destroy(Candidate $candidate)
    {
        ActivityLogger::log(
            'candidate.deleted',
            'candidates',
            $candidate->id,
            "Deleted candidate {$candidate->candidate_code}"
        );

        $candidate->delete();

        return redirect()->route('candidates.index')
            ->with('success', 'Candidate deleted successfully.');
    }

    /* ════════════════ CONVERT TO EMPLOYEE ════════════════ */

    public function convertForm(Candidate $candidate)
    {
        if ($candidate->converted_employee_id) {
            return redirect()->route('candidates.show', $candidate)
                ->with('error', 'This candidate has already been converted.');
        }

        return view('candidates.convert', [
            'candidate'   => $candidate->load('department', 'educations', 'workExperiences'),
            'companies'   => \App\Models\Company::orderBy('name')->get(['id', 'name']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'positions'   => \App\Models\Position::orderBy('name')->get(['id', 'name']),
            'statuses'    => EmploymentStatus::orderBy('name')->get(['id', 'name']),
            'types'       => EmploymentType::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function convert(Request $request, Candidate $candidate, CandidateConversionService $service)
    {
        $data = $request->validate([
            'employee_id'          => ['required', 'string', 'max:50', 'unique:employees,employee_id'],
            'company_id'           => ['required', 'exists:companies,id'],
            'department_id'        => ['required', 'exists:departments,id'],
            'position_id'          => ['nullable', 'exists:positions,id'],
            'employment_type_id'   => ['required', 'exists:employment_types,id'],
            'employment_status_id' => ['required', 'exists:employment_statuses,id'],
            'hire_date'            => ['required', 'date'],
            'salary'               => ['nullable', 'numeric', 'min:0'],
            'job_title'            => ['nullable', 'string', 'max:150'],
            'probation_end_date'   => ['nullable', 'date'],
            'contract_end_date'    => ['nullable', 'date'],
        ]);

        try {
            $employee = $service->convert($candidate, $data);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        ActivityLogger::log(
            'candidate.converted',
            'candidates',
            $candidate->id,
            "Converted candidate {$candidate->candidate_code} → employee {$employee->employee_id}"
        );

        return redirect()->route('employees.show', $employee)
            ->with('success', "Candidate converted to employee {$employee->employee_id}.");
    }

    /* ════════════════ VALIDATION HELPER ════════════════ */

    private function validateCandidate(Request $request, ?Candidate $candidate = null): array
    {
        $rules = [
            'full_name'             => ['required', 'string', 'max:255'],
            'khmer_name'            => ['nullable', 'string', 'max:255'],
            'gender'                => ['nullable', 'in:male,female,other'],
            'date_of_birth'         => ['nullable', 'date', 'before:today'],
            'nationality'           => ['nullable', 'string', 'max:100'],
            'phone_number'          => ['nullable', 'string', 'max:30'],
            'email'                 => ['nullable', 'email', 'max:255'],
            'current_address'       => ['nullable', 'string'],
            'province'              => ['nullable', 'string', 'max:100'],
            'position_applied'      => ['nullable', 'string', 'max:150'],
            'department_id'         => ['nullable', 'exists:departments,id'],
            'expected_salary'       => ['nullable', 'numeric', 'min:0'],
            'expected_start_date'   => ['nullable', 'date'],
            'source_of_application' => ['nullable', 'string', 'max:100'],
            'application_date'      => ['required', 'date'],
            'status'                => ['required', \Illuminate\Validation\Rule::in(
                array_column(CandidateStatus::cases(), 'value')
            )],
        ];

        return $request->validate($rules);
    }
}
