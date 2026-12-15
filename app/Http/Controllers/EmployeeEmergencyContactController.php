<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeEmergencyContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmployeeEmergencyContactController extends Controller
{
    public function store(Request $request, Employee $employee)
    {
        // 1. Authorization
        if (! auth()->user()->hasPermission('employees.edit')) {
            abort(403, 'You do not have permission to edit employees.');
        }

        // 2. Validate
        $data = $request->validate([
            'contact_name'    => ['required', 'string', 'max:255'],
            'relationship'    => ['required', 'string', 'max:100'],
            'phone_number'    => ['required', 'string', 'max:30'],
            'secondary_phone' => ['nullable', 'string', 'max:30'],
            'email'           => ['nullable', 'email', 'max:255'],
            'address'         => ['nullable', 'string'],
            'is_primary'      => ['nullable', 'boolean'],
            'remarks'         => ['nullable', 'string'],
        ], [
            'contact_name.required' => 'Contact name is required.',
            'relationship.required' => 'Relationship is required.',
            'phone_number.required' => 'Phone number is required.',
        ]);

        // 3. Normalise boolean
        $data['is_primary'] = $request->boolean('is_primary');

        // 4. Transaction — ensure only one primary
        DB::transaction(function () use ($employee, $data) {
            if ($data['is_primary']) {
                $employee->emergencyContacts()
                    ->where('is_primary', true)
                    ->update(['is_primary' => false]);
            }

            $employee->emergencyContacts()->create($data);
        });

        return back()->with('success', 'Emergency contact added successfully.');
    }

    public function destroy(Employee $employee, EmployeeEmergencyContact $contact)
    {
        if (! auth()->user()->hasPermission('employees.edit')) {
            abort(403);
        }

        abort_unless($contact->employee_id === $employee->id, 404);

        $contact->delete();

        return back()->with('success', 'Emergency contact removed.');
    }
}
