<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateStatusHistory extends Model
{
    protected $fillable = ['candidate_id', 'from_status', 'to_status', 'notes', 'changed_by'];
    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
