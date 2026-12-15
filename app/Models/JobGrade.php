<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobGrade extends Model
{
    protected $fillable = ['name', 'code', 'level', 'min_salary', 'max_salary', 'is_active'];
    protected $casts    = ['is_active' => 'boolean', 'min_salary' => 'decimal:2', 'max_salary' => 'decimal:2'];

    public function positions()
    {
        return $this->hasMany(Position::class);
    }
}
