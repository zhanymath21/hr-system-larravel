<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeWorkExperience;
use App\Services\DocumentStorage;
use Illuminate\Http\Request;

class EmployeeWorkExperienceController extends Controller
{
    public function store(Request $request, Employee $employee)
    {
        $this->authorize('update', $employee);

        $data = $request->validate([
            'company_name'       => ['required', 'string', 'max:255'],
            'industry'           => ['nullable', 'string', 'max:100'],
            'position'           => ['nullable', 'string', 'max:255'],
            'department'         => ['nullable', 'string', 'max:255'],
            'employment_type'    => ['nullable', 'string', 'max:100'],
            'start_date'         => ['nullable', 'date'],
            'end_date'           => ['nullable', 'date', 'after_or_equal:start_date'],
            'last_salary'        => ['nullable', 'numeric', 'min:0'],
            'reason_for_leaving' => ['nullable', 'string'],
            'supervisor_name'    => ['nullable', 'string', 'max:255'],
            'supervisor_contact' => ['nullable', 'string', 'max:50'],
            'job_description'    => ['nullable', 'string'],
            'document'           => ['nullable', 'file', 'max:10240'],
        ]);

        if ($request->hasFile('document')) {
            $data['document_path'] = DocumentStorage::store($request->file('document'), "employees/{$employee->id}/experience");
        }
        unset($data['document']);

        $employee->workExperiences()->create($data);

        return back()->with('success', 'Work experience added.');
    }

    public function destroy(Employee $employee, EmployeeWorkExperience $experience)
    {
        $this->authorize('update', $employee);
        abort_unless($experience->employee_id === $employee->id, 404);

        DocumentStorage::delete($experience->document_path);
        $experience->delete();

        return back()->with('success', 'Work experience removed.');
    }
}
