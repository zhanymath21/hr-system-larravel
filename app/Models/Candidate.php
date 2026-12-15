<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'candidate_code',
        'full_name',
        'khmer_name',
        'gender',
        'date_of_birth',
        'nationality',
        'phone_number',
        'email',
        'current_address',
        'province',
        'position_applied',
        'department_id',
        'expected_salary',
        'expected_start_date',
        'source_of_application',
        'application_date',
        'status',
        'converted_employee_id',
        'converted_at',
        'created_by',
    ];

    protected $casts = [
        'date_of_birth'      => 'date',
        'expected_start_date' => 'date',
        'application_date'   => 'date',
        'converted_at'       => 'datetime',
        'expected_salary'    => 'decimal:2',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function educations()
    {
        return $this->hasMany(CandidateEducation::class);
    }
    public function workExperiences()
    {
        return $this->hasMany(CandidateWorkExperience::class);
    }
    public function documents()
    {
        return $this->hasMany(CandidateDocument::class);
    }
    public function interviews()
    {
        return $this->hasMany(CandidateInterview::class);
    }
    public function statusHistories()
    {
        return $this->hasMany(CandidateStatusHistory::class);
    }
    public function convertedEmployee()
    {
        return $this->belongsTo(Employee::class, 'converted_employee_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeSearch($q, ?string $term)
    {
        if (!$term) return $q;
        return $q->where(function ($w) use ($term) {
            $w->where('full_name', 'like', "%{$term}%")
                ->orWhere('candidate_code', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('phone_number', 'like', "%{$term}%")
                ->orWhere('position_applied', 'like', "%{$term}%");
        });
    }

    public function scopeFilter($q, array $filters)
    {
        return $q
            ->when($filters['status']        ?? null, fn($x, $v) => $x->where('status', $v))
            ->when($filters['department_id'] ?? null, fn($x, $v) => $x->where('department_id', $v))
            ->when($filters['position']      ?? null, fn($x, $v) => $x->where('position_applied', 'like', "%{$v}%"))
            ->when($filters['from']          ?? null, fn($x, $v) => $x->whereDate('application_date', '>=', $v))
            ->when($filters['to']            ?? null, fn($x, $v) => $x->whereDate('application_date', '<=', $v));
    }

    protected static function booted(): void
    {
        static::creating(function (self $c) {
            if (!$c->candidate_code) {
                $prefix = 'CAN-' . now()->format('Ym') . '-';
                $last   = static::where('candidate_code', 'like', $prefix . '%')
                    ->orderByDesc('id')->value('candidate_code');
                $num    = $last ? ((int) substr($last, -4)) + 1 : 1;
                $c->candidate_code = $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
