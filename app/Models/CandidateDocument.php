<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CandidateDocument extends Model
{
    use SoftDeletes;
    protected $fillable = ['candidate_id', 'category', 'title', 'description', 'file_path', 'original_filename', 'mime_type', 'file_size', 'uploaded_by'];
    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
