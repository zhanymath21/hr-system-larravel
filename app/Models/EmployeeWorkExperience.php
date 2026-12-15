<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeWorkExperience extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'employee_id',
        'company_name',
        'industry',
        'position',
        'department',
        'employment_type',
        'start_date',
        'end_date',
        'last_salary',
        'reason_for_leaving',
        'supervisor_name',
        'supervisor_contact',
        'job_description',
        'document_path',
    ];
    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'last_salary' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
