<?php

namespace App\Http\Controllers;

use App\Enums\CandidateStatus;
use App\Models\Candidate;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class CandidatePipelineController extends Controller
{
    public function index(Request $request)
    {
        $columns = [];
        foreach (CandidateStatus::cases() as $status) {
            $columns[$status->value] = [
                'label' => $status->label(),
                'color' => $status->badge(),
                'items' => Candidate::where('status', $status->value)
                    ->orderByDesc('application_date')
                    ->with('department')
                    ->limit(50)
                    ->get(),
                'count' => Candidate::where('status', $status->value)->count(),
            ];
        }

        return view('candidates.pipeline', compact('columns'));
    }

    public function updateStatus(Request $request, Candidate $candidate)
    {
        $data = $request->validate([
            'status' => ['required', 'string', \Illuminate\Validation\Rule::in(
                array_column(CandidateStatus::cases(), 'value')
            )],
            'notes'  => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['status'] === $candidate->status) {
            return back()->with('info', 'Status unchanged.');
        }

        $old = $candidate->status;
        $candidate->update(['status' => $data['status']]);

        $candidate->statusHistories()->create([
            'from_status' => $old,
            'to_status'   => $data['status'],
            'notes'       => $data['notes'] ?? null,
            'changed_by'  => auth()->id(),
        ]);

        ActivityLogger::log(
            'candidate.status_changed',
            'candidates',
            $candidate->id,
            "Status: {$old} → {$data['status']}"
        );

        return back()->with('success', 'Candidate status updated.');
    }
}
