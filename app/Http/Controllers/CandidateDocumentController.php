<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Services\ActivityLogger;
use App\Services\DocumentStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidateDocumentController extends Controller
{
    public function store(Request $request, Candidate $candidate)
    {
        abort_unless(auth()->user()->hasPermission('documents.upload'), 403);

        $data = $request->validate([
            'category'    => ['required', 'in:cv_resume,cover_letter,national_id,passport,education_certificate,training_certificate,employment_certificate,recommendation_letter,portfolio,other'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file'        => ['required', 'file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png,xls,xlsx,zip'],
        ]);

        $file = $request->file('file');
        $path = DocumentStorage::store($file, "candidates/{$candidate->id}/documents");

        $candidate->documents()->create([
            'category'          => $data['category'],
            'title'             => $data['title'],
            'description'       => $data['description'] ?? null,
            'file_path'         => $path,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type'         => $file->getClientMimeType(),
            'file_size'         => $file->getSize(),
            'uploaded_by'       => auth()->id(),
        ]);

        ActivityLogger::log(
            'candidate_document.uploaded',
            'candidates',
            $candidate->id,
            "Uploaded '{$data['title']}'"
        );

        return back()->with('success', 'Document uploaded.');
    }

    public function download(Candidate $candidate, CandidateDocument $document)
    {
        abort_unless($document->candidate_id === $candidate->id, 404);
        abort_unless(auth()->user()->hasPermission('documents.download'), 403);
        abort_unless(Storage::disk('private')->exists($document->file_path), 404);

        ActivityLogger::log(
            'candidate_document.downloaded',
            'candidates',
            $candidate->id,
            "Downloaded '{$document->title}'"
        );

        return Storage::disk('private')->download($document->file_path, $document->original_filename);
    }

    public function preview(Candidate $candidate, CandidateDocument $document)
    {
        abort_unless($document->candidate_id === $candidate->id, 404);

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

    public function destroy(Candidate $candidate, CandidateDocument $document)
    {
        abort_unless($document->candidate_id === $candidate->id, 404);
        abort_unless(auth()->user()->hasPermission('documents.delete'), 403);

        DocumentStorage::delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }
}
