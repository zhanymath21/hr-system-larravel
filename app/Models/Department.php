<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use SoftDeletes;
    protected $fillable = ['company_id', 'parent_id', 'name', 'code', 'description', 'is_active'];
    protected $casts    = ['is_active' => 'boolean'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function parent()
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }
    public function children()
    {
        return $this->hasMany(Department::class, 'parent_id');
    }
    public function positions()
    {
        return $this->hasMany(Position::class);
    }
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
