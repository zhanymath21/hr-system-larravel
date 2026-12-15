<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateInterview extends Model
{
    protected $fillable = ['candidate_id', 'scheduled_at', 'interview_type', 'location', 'interviewer_id', 'result', 'notes', 'score'];
    protected $casts = ['scheduled_at' => 'datetime'];
    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
    public function interviewer()
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }
}
