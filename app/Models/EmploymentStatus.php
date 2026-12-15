<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmploymentStatus extends Model
{
    protected $fillable = ['name', 'code', 'color', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
