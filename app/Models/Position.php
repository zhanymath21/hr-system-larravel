<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Position extends Model
{
    use SoftDeletes;
    protected $fillable = ['department_id', 'job_grade_id', 'name', 'code', 'description', 'is_active'];
    protected $casts    = ['is_active' => 'boolean'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function jobGrade()
    {
        return $this->belongsTo(JobGrade::class);
    }
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
