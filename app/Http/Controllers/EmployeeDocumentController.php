<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Services\ActivityLogger;
use App\Services\DocumentStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeDocumentController extends Controller
{
    public function store(Request $request, Employee $employee)
    {
        $this->authorize('update', $employee);
        abort_unless(auth()->user()->hasPermission('documents.upload'), 403);

        $data = $request->validate([
            'category'        => ['required', 'in:employment_contract,national_id,passport,cv,education_certificate,training_certificate,warning_letter,promotion_letter,salary_adjustment_letter,resignation_letter,termination_letter,other'],
            'title'           => ['required', 'string', 'max:255'],
            'description'     => ['nullable', 'string'],
            'document_date'   => ['nullable', 'date'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:document_date'],
            'is_confidential' => ['nullable', 'boolean'],
            'file'            => ['required', 'file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png,xls,xlsx,zip'],
        ]);

        $file = $request->file('file');
        $path = DocumentStorage::store($file, "employees/{$employee->id}/documents");

        $employee->documents()->create([
            'category'          => $data['category'],
            'title'             => $data['title'],
            'description'       => $data['description'] ?? null,
            'document_date'     => $data['document_date'] ?? null,
            'expiration_date'   => $data['expiration_date'] ?? null,
            'is_confidential'   => (bool) ($data['is_confidential'] ?? true),
            'file_path'         => $path,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type'         => $file->getClientMimeType(),
            'file_size'         => $file->getSize(),
            'uploaded_by'       => auth()->id(),
        ]);

        ActivityLogger::log(
            'document.uploaded',
            'employees',
            $employee->id,
            "Uploaded '{$data['title']}' ({$data['category']})"
        );

        return back()->with('success', 'Document uploaded.');
    }

    public function download(Employee $employee, EmployeeDocument $document)
    {
        $this->authorize('view', $employee);
        abort_unless($document->employee_id === $employee->id, 404);
        abort_unless(auth()->user()->hasPermission('documents.download'), 403);
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        ActivityLogger::log(
            'document.downloaded',
            'employees',
            $employee->id,
            "Downloaded '{$document->title}'"
        );

        return Storage::disk('private')->download($document->file_path, $document->original_filename);
    }

    public function preview(Employee $employee, EmployeeDocument $document)
    {
        $this->authorize('view', $employee);
        abort_unless($document->employee_id === $employee->id, 404);

        $mime = $document->mime_type ?? 'application/octet-stream';
        abort_unless(
            in_array($mime, ['application/pdf', 'image/jpeg', 'image/png']),
            415,
            'Preview is only supported for PDF and images.'
        );

        return response()->file(
            Storage::disk('private')->path($document->file_path),
            ['Content-Type' => $mime]
        );
    }

    public function destroy(Employee $employee, EmployeeDocument $document)
    {
        $this->authorize('update', $employee);
        abort_unless($document->employee_id === $employee->id, 404);
        abort_unless(auth()->user()->hasPermission('documents.delete'), 403);

        DocumentStorage::delete($document->file_path);
        ActivityLogger::log(
            'document.deleted',
            'employees',
            $employee->id,
            "Deleted '{$document->title}'"
        );
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }
}
