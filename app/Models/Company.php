<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'code', 'tax_number', 'phone', 'email', 'address', 'logo_path', 'is_active'];
    protected $casts    = ['is_active' => 'boolean'];

    public function offices()
    {
        return $this->hasMany(Office::class);
    }
    public function departments()
    {
        return $this->hasMany(Department::class);
    }
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
