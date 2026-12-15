<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateEducation extends Model
{
    protected $table = 'candidate_educations';
    protected $fillable = ['candidate_id', 'education_level', 'institution', 'major', 'degree', 'graduation_year', 'certificate_path'];
    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
}
