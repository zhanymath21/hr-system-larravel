<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateWorkExperience extends Model
{
    protected $fillable = ['candidate_id', 'company_name', 'position', 'start_date', 'end_date', 'job_description', 'reason_for_leaving'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];
    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
}
