<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\CandidateEducation;
use App\Services\DocumentStorage;
use Illuminate\Http\Request;

class CandidateEducationController extends Controller
{
    public function store(Request $request, Candidate $candidate)
    {
        $data = $request->validate([
            'education_level'  => ['required', 'string', 'max:100'],
            'institution'      => ['required', 'string', 'max:255'],
            'major'            => ['nullable', 'string', 'max:255'],
            'degree'           => ['nullable', 'string', 'max:255'],
            'graduation_year'  => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 10)],
            'certificate'      => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png'],
        ]);

        if ($request->hasFile('certificate')) {
            $data['certificate_path'] = DocumentStorage::store(
                $request->file('certificate'),
                "candidates/{$candidate->id}/education"
            );
        }
        unset($data['certificate']);

        $candidate->educations()->create($data);

        return back()->with('success', 'Education added.');
    }

    public function destroy(Candidate $candidate, CandidateEducation $education)
    {
        abort_unless($education->candidate_id === $candidate->id, 404);
        DocumentStorage::delete($education->certificate_path);
        $education->delete();

        return back()->with('success', 'Education removed.');
    }
}
