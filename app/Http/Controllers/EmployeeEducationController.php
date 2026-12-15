<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeEducation;
use App\Services\DocumentStorage;
use Illuminate\Http\Request;

class EmployeeEducationController extends Controller
{
    public function store(Request $request, Employee $employee)
    {
        $this->authorize('update', $employee);

        $data = $request->validate([
            'education_level' => ['required', 'string', 'max:100'],
            'school_name'     => ['required', 'string', 'max:255'],
            'faculty'         => ['nullable', 'string', 'max:255'],
            'major'           => ['nullable', 'string', 'max:255'],
            'degree'          => ['nullable', 'string', 'max:255'],
            'country'         => ['nullable', 'string', 'max:100'],
            'start_year'      => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'graduation_year' => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 10)],
            'status'          => ['required', 'in:graduated,studying,incomplete'],
            'remarks'         => ['nullable', 'string'],
            'document'        => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png'],
        ]);

        if ($request->hasFile('document')) {
            $data['document_path'] = DocumentStorage::store($request->file('document'), "employees/{$employee->id}/education");
        }
        unset($data['document']);

        $employee->educations()->create($data);

        return back()->with('success', 'Education record added.');
    }

    public function destroy(Employee $employee, EmployeeEducation $education)
    {
        $this->authorize('update', $employee);
        abort_unless($education->employee_id === $employee->id, 404);

        DocumentStorage::delete($education->document_path);
        $education->delete();

        return back()->with('success', 'Education record removed.');
    }
}
