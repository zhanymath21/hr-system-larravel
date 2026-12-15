<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDependent;
use App\Services\DocumentStorage;
use Illuminate\Http\Request;

class EmployeeDependentController extends Controller
{
    public function store(Request $request, Employee $employee)
    {
        $this->authorize('update', $employee);

        $data = $request->validate([
            'dependent_name'           => ['required', 'string', 'max:255'],
            'relationship'             => ['required', 'in:spouse,son,daughter,father,mother,other'],
            'gender'                   => ['nullable', 'in:male,female,other'],
            'date_of_birth'            => ['nullable', 'date'],
            'national_id'              => ['nullable', 'string', 'max:100'],
            'occupation'               => ['nullable', 'string', 'max:255'],
            'phone_number'             => ['nullable', 'string', 'max:30'],
            'address'                  => ['nullable', 'string'],
            'is_financially_dependent' => ['nullable', 'boolean'],
            'has_own_income'           => ['nullable', 'boolean'],   // ← tambah
            'remarks'                  => ['nullable', 'string'],
            'supporting_document'      => ['nullable', 'file', 'max:10240'],
        ]);

        if ($request->hasFile('supporting_document')) {
            $data['supporting_document_path'] = DocumentStorage::store(
                $request->file('supporting_document'),
                "employees/{$employee->id}/dependents"
            );
        }
        unset($data['supporting_document']);

        $data['is_financially_dependent'] = (bool) ($data['is_financially_dependent'] ?? true);
        $data['has_own_income']           = (bool) ($data['has_own_income'] ?? false);

        $employee->dependents()->create($data);

        return back()->with('success', 'Dependent added.');
    }

    public function destroy(Employee $employee, EmployeeDependent $dependent)
    {
        $this->authorize('update', $employee);
        abort_unless($dependent->employee_id === $employee->id, 404);
        DocumentStorage::delete($dependent->supporting_document_path);
        $dependent->delete();

        return back()->with('success', 'Dependent removed.');
    }
}
