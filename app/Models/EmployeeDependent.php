<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeDependent extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'employee_id',
        'dependent_name',
        'relationship',
        'gender',
        'date_of_birth',
        'national_id',
        'occupation',
        'phone_number',
        'address',
        'is_financially_dependent',
        'has_own_income',   // ← tambah
        'supporting_document_path',
        'remarks',
    ];

    protected $casts = [
        'date_of_birth'            => 'date',
        'is_financially_dependent' => 'boolean',
        'has_own_income'           => 'boolean',       // ← tambah
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
