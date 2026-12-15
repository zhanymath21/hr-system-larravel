<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeEducation extends Model
{
    use SoftDeletes;
    protected $table = 'employee_educations';
    protected $fillable = [
        'employee_id',
        'education_level',
        'school_name',
        'faculty',
        'major',
        'degree',
        'country',
        'start_year',
        'graduation_year',
        'status',
        'document_path',
        'remarks',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
