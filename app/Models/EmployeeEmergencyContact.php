<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeEmergencyContact extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'employee_id',
        'contact_name',
        'relationship',
        'phone_number',
        'secondary_phone',
        'email',
        'address',
        'is_primary',
        'remarks',
    ];
    protected $casts = ['is_primary' => 'boolean'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
