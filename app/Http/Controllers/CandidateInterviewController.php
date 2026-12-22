<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\CandidateInterview;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class CandidateInterviewController extends Controller
{
    public function indexAll()
    {
        $interviews = CandidateInterview::with(['candidate', 'interviewer'])
            ->orderBy('scheduled_at')
            ->paginate(20);

        return view('candidates.interviews.index', compact('interviews'));
    }

    public function store(Request $request, Candidate $candidate)
    {
        $data = $request->validate([
            'scheduled_at'    => ['required', 'date'],
            'interview_type'  => ['required', 'in:in_person,video,phone'],
            'location'        => ['nullable', 'string', 'max:255'],
            'interviewer_id'  => ['nullable', 'exists:users,id'],
            'notes'           => ['nullable', 'string'],
        ]);

        $candidate->interviews()->create($data + ['result' => 'pending']);

        // Auto-move status to "Interview Scheduled" if still early stage
        if (in_array($candidate->status, ['new', 'cv_screening', 'shortlisted'])) {
            $old = $candidate->status;
            $candidate->update(['status' => 'interview_scheduled']);
            $candidate->statusHistories()->create([
                'from_status' => $old,
                'to_status'   => 'interview_scheduled',
                'notes'       => 'Interview scheduled',
                'changed_by'  => auth()->id(),
            ]);
        }

        ActivityLogger::log(
            'candidate_interview.scheduled',
            'candidates',
            $candidate->id,
            "Interview scheduled for {$data['scheduled_at']}"
        );

        return back()->with('success', 'Interview scheduled.');
    }

    public function updateResult(Request $request, Candidate $candidate, CandidateInterview $interview)
    {
        abort_unless($interview->candidate_id === $candidate->id, 404);

        $data = $request->validate([
            'result' => ['required', 'in:pending,passed,failed,no_show,cancelled'],
            'score'  => ['nullable', 'integer', 'min:0', 'max:100'],
            'notes'  => ['nullable', 'string'],
        ]);

        $interview->update($data);

        // Auto-advance candidate status based on result
        if (in_array($data['result'], ['passed', 'failed'])) {
            $newStatus = $data['result'] === 'passed' ? 'passed' : 'failed';
            if ($candidate->status !== $newStatus) {
                $old = $candidate->status;
                $candidate->update(['status' => $newStatus]);
                $candidate->statusHistories()->create([
                    'from_status' => $old,
                    'to_status'   => $newStatus,
                    'notes'       => "Interview result: {$data['result']}",
                    'changed_by'  => auth()->id(),
                ]);
            }
        }

        return back()->with('success', 'Interview result recorded.');
    }

    public function destroy(Candidate $candidate, CandidateInterview $interview)
    {
        abort_unless($interview->candidate_id === $candidate->id, 404);
        $interview->delete();

        return back()->with('success', 'Interview removed.');
    }
}
