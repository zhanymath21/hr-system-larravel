<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\CandidateWorkExperience;
use Illuminate\Http\Request;

class CandidateWorkExperienceController extends Controller
{
    public function store(Request $request, Candidate $candidate)
    {
        $data = $request->validate([
            'company_name'       => ['required', 'string', 'max:255'],
            'position'           => ['nullable', 'string', 'max:255'],
            'start_date'         => ['nullable', 'date'],
            'end_date'           => ['nullable', 'date', 'after_or_equal:start_date'],
            'job_description'    => ['nullable', 'string'],
            'reason_for_leaving' => ['nullable', 'string'],
        ]);

        $candidate->workExperiences()->create($data);

        return back()->with('success', 'Work experience added.');
    }

    public function destroy(Candidate $candidate, CandidateWorkExperience $experience)
    {
        abort_unless($experience->candidate_id === $candidate->id, 404);
        $experience->delete();

        return back()->with('success', 'Work experience removed.');
    }
}
