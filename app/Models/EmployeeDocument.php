<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeDocument extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'employee_id',
        'category',
        'title',
        'description',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size',
        'document_date',
        'expiration_date',
        'is_confidential',
        'uploaded_by',
        'replaced_document_id',
    ];
    protected $casts = [
        'document_date'   => 'date',
        'expiration_date' => 'date',
        'is_confidential' => 'boolean',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
    public function replacedBy()
    {
        return $this->belongsTo(EmployeeDocument::class, 'replaced_document_id');
    }
}
