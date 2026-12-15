<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmploymentStatus;
use App\Models\EmploymentType;
use App\Models\Office;
use App\Models\Position;
use App\Services\ActivityLogger;
use App\Services\DocumentStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['department', 'position', 'office', 'employmentStatus'])
            ->search($request->input('q'))
            ->filter([
                'department_id' => $request->input('department_id'),
                'position_id'   => $request->input('position_id'),
                'office_id'     => $request->input('office_id'),
                'status_id'     => $request->input('status_id'),
                'gender'        => $request->input('gender'),
            ]);

        $employees = $query->orderBy('full_name')->paginate(15)->withQueryString();

        return view('employees.index', [
            'employees'    => $employees,
            'departments'  => Department::orderBy('name')->get(),
            'positions'    => Position::orderBy('name')->get(),
            'offices'      => Office::orderBy('name')->get(),
            'statuses'     => EmploymentStatus::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('employees.create', $this->formOptions());
    }

    public function store(StoreEmployeeRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = DocumentStorage::store(
                $request->file('profile_photo'),
                'employees/photos'
            );
        }

        if ($request->hasFile('fingerprint_image')) {
            $data['fingerprint_image'] = DocumentStorage::store(
                $request->file('fingerprint_image'),
                'employees/fingerprints'
            );
        }

        // Guarantor fingerprint (baru)
        if ($request->hasFile('guarantor_fingerprint_image')) {
            $data['guarantor_fingerprint_image'] = DocumentStorage::store(
                $request->file('guarantor_fingerprint_image'),
                'employees/fingerprints'
            );
        }

        $data['fingerprint_collected']           = $request->boolean('fingerprint_collected');
        $data['guarantor_fingerprint_collected'] = $request->boolean('guarantor_fingerprint_collected');
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $employee = Employee::create($data);

        ActivityLogger::log(
            'employee.created',
            'employees',
            $employee->id,
            "Created employee {$employee->employee_id} - {$employee->full_name}"
        );

        if ($request->input('action') === 'save_and_new') {
            return redirect()->route('employees.create')
                ->with('success', "Employee {$employee->employee_id} created.");
        }

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        $employee->load([
            'company',
            'office',
            'department',
            'position',
            'employmentType',
            'employmentStatus',
            'supervisor.subordinates',
            'educations',
            'workExperiences',
            'emergencyContacts',
            'dependents',
            'documents.uploader',
        ]);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $options = $this->formOptions();
        $options['employee'] = $employee->load(['educations', 'workExperiences', 'emergencyContacts', 'dependents', 'documents']);
        $options['supervisors'] = Employee::where('id', '!=', $employee->id)
            ->orderBy('full_name')->get(['id', 'full_name', 'employee_id']);
        return view('employees.edit', $options);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $data = $request->validated();

        if ($request->hasFile('profile_photo')) {
            DocumentStorage::delete($employee->profile_photo);
            $data['profile_photo'] = DocumentStorage::store(
                $request->file('profile_photo'),
                'employees/photos'
            );
        }

        if ($request->hasFile('fingerprint_image')) {
            DocumentStorage::delete($employee->fingerprint_image);
            $data['fingerprint_image'] = DocumentStorage::store(
                $request->file('fingerprint_image'),
                'employees/fingerprints'
            );
        }

        if ($request->hasFile('guarantor_fingerprint_image')) {
            DocumentStorage::delete($employee->guarantor_fingerprint_image);
            $data['guarantor_fingerprint_image'] = DocumentStorage::store(
                $request->file('guarantor_fingerprint_image'),
                'employees/fingerprints'
            );
        }

        $data['fingerprint_collected']           = $request->boolean('fingerprint_collected');
        $data['guarantor_fingerprint_collected'] = $request->boolean('guarantor_fingerprint_collected');
        $data['updated_by'] = auth()->id();

        $employee->update($data);

        ActivityLogger::log(
            'employee.updated',
            'employees',
            $employee->id,
            "Updated employee {$employee->employee_id}"
        );

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $this->authorize('delete', $employee);

        ActivityLogger::log(
            'employee.deleted',
            'employees',
            $employee->id,
            "Deleted employee {$employee->employee_id} - {$employee->full_name}"
        );

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    public function directory(Request $request)
    {
        $employees = Employee::with(['department', 'position', 'office', 'employmentStatus'])
            ->search($request->input('q'))
            ->orderBy('full_name')
            ->paginate(24)
            ->withQueryString();

        return view('employees.directory', compact('employees'));
    }

    /* ---------- Photo stream (private disk) ---------- */

    public function photo(Employee $employee)
    {
        if (!$employee->profile_photo || !Storage::disk('private')->exists($employee->profile_photo)) {
            abort(404);
        }
        return Storage::disk('private')->response($employee->profile_photo);
    }

    /* ---------- Helpers ---------- */

    private function formOptions(): array
    {
        return [
            'companies'   => Company::orderBy('name')->get(['id', 'name']),
            'offices'     => Office::orderBy('name')->get(['id', 'name']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'positions'   => Position::orderBy('name')->get(['id', 'name']),
            'types'       => EmploymentType::orderBy('name')->get(['id', 'name']),
            'statuses'    => EmploymentStatus::orderBy('name')->get(['id', 'name']),
            'supervisors' => Employee::orderBy('full_name')->get(['id', 'full_name', 'employee_id']),
        ];
    }

    public function printApplication(Employee $employee)
    {
        $employee->load(['department', 'position', 'emergencyContacts', 'dependents']);

        // You can replace this with a Province Model later if you have one
        $provinces = [
            'Phnom Penh',
            'Banteay Meanchey',
            'Battambang',
            'Kampong Cham',
            'Kampong Chhnang',
            'Kampong Speu',
            'Kampong Thom',
            'Kampot',
            'Kandal',
            'Kep',
            'Koh Kong',
            'Kratie',
            'Mondulkiri',
            'Preah Vihear',
            'Prey Veng',
            'Pursat',
            'Ratanakiri',
            'Siem Reap',
            'Preah Sihanouk',
            'Stung Treng',
            'Svay Rieng',
            'Takeo',
            'Oddar Meanchey',
            'Pailin',
            'Tboung Khmum'
        ];

        $employee->load(['department', 'position', 'emergencyContacts', 'dependents', 'educations', 'workExperiences']);

        // Pisahkan data pendidikan untuk form (Primary, Secondary, High)
        $eduPrimary = $employee->educations->where('education_level', 'Primary School')->first();
        $eduSecondary = $employee->educations->where('education_level', 'Secondary School')->first();
        $eduHigh = $employee->educations->where('education_level', 'High School')->first();
        $eduHigher = $employee->educations->whereNotIn('education_level', ['Primary School', 'Secondary School', 'High School'])->first();

        return view('employees.print-application', compact('employee', 'provinces', 'eduPrimary', 'eduSecondary', 'eduHigh', 'eduHigher'));
    }

    public function fingerprintImage(Employee $employee)
    {
        abort_unless($employee->fingerprint_image, 404);
        abort_unless(
            \Illuminate\Support\Facades\Storage::disk('private')->exists($employee->fingerprint_image),
            404
        );

        return \Illuminate\Support\Facades\Storage::disk('private')->response($employee->fingerprint_image);
    }
    public function guarantorFingerprintImage(Employee $employee)
    {
        abort_unless($employee->guarantor_fingerprint_image, 404);
        abort_unless(
            \Illuminate\Support\Facades\Storage::disk('private')->exists($employee->guarantor_fingerprint_image),
            404
        );

        return \Illuminate\Support\Facades\Storage::disk('private')
            ->response($employee->guarantor_fingerprint_image);
    }
}
