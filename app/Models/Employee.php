<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Employee extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'employee_id',
        'first_name',
        'middle_name',
        'last_name',
        'full_name',
        'khmer_name',
        'gender',
        'date_of_birth',
        'place_of_birth',
        'nationality',
        'ethnicity',    // ← tambah
        'religion',     // ← tambah
        'marital_status',
        'national_id',
        'passport_number',
        'tax_id',
        'profile_photo',
        'fingerprint_collected',
        'fingerprint_date',
        'fingerprint_image',
        'guarantor_name',
        'guarantor_phone',
        'guarantor_fingerprint_collected',   // ← baru
        'guarantor_fingerprint_date',        // ← baru
        'guarantor_fingerprint_image',       // ← baru

        // Field baru untuk Form Lamaran
        'marital_status_detail',
        'primary_school_years',
        'secondary_school_years',
        'high_school_years',
        'native_language',
        'foreign_language',
        'house_number',
        'group_name',

        'personal_email',
        'company_email',
        'primary_phone',
        'secondary_phone',
        'current_address',
        'accommodation',
        'permanent_address',
        'province',
        'district',
        'commune',
        'village',
        'country',
        'company_id',
        'office_id',
        'department_id',
        'position_id',
        'job_title',
        'employment_type_id',
        'employment_status_id',
        'hire_date',
        'contract_start_date',
        'contract_end_date',
        'probation_start_date',
        'probation_end_date',
        'supervisor_id',
        'salary',
        'payment_method',
        'bank_name',
        'bank_account_number',
        'resignation_date',
        'termination_date',
        'employment_remarks',
        'user_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date_of_birth'        => 'date',
        'hire_date'            => 'date',
        'contract_start_date'  => 'date',
        'contract_end_date'    => 'date',
        'probation_start_date' => 'date',
        'probation_end_date'   => 'date',
        'resignation_date'     => 'date',
        'termination_date'     => 'date',
        'salary'               => 'decimal:2',
        'fingerprint_collected' => 'boolean',
        'fingerprint_date'      => 'date',
        'guarantor_fingerprint_collected' => 'boolean',
        'guarantor_fingerprint_date'      => 'date',
    ];

    /* ---- Relationships ---- */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function office()
    {
        return $this->belongsTo(Office::class);
    }
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function position()
    {
        return $this->belongsTo(Position::class);
    }
    public function employmentType()
    {
        return $this->belongsTo(EmploymentType::class);
    }
    public function employmentStatus()
    {
        return $this->belongsTo(EmploymentStatus::class);
    }
    public function supervisor()
    {
        return $this->belongsTo(Employee::class, 'supervisor_id');
    }
    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'supervisor_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function educations()
    {
        return $this->hasMany(EmployeeEducation::class);
    }
    public function workExperiences()
    {
        return $this->hasMany(EmployeeWorkExperience::class);
    }
    public function emergencyContacts()
    {
        return $this->hasMany(EmployeeEmergencyContact::class);
    }
    public function dependents()
    {
        return $this->hasMany(EmployeeDependent::class);
    }
    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class);
    }

    /* ---- Accessors / helpers ---- */
    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }

    public function scopeSearch($query, ?string $term)
    {
        if (!$term) return $query;
        return $query->where(function ($q) use ($term) {
            $q->where('employee_id', 'like', "%{$term}%")
                ->orWhere('full_name', 'like', "%{$term}%")
                ->orWhere('khmer_name', 'like', "%{$term}%")
                ->orWhere('company_email', 'like', "%{$term}%")
                ->orWhere('primary_phone', 'like', "%{$term}%");
        });
    }

    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['department_id'] ?? null, fn($q, $v) => $q->where('department_id', $v))
            ->when($filters['position_id'] ?? null,   fn($q, $v) => $q->where('position_id', $v))
            ->when($filters['office_id'] ?? null,     fn($q, $v) => $q->where('office_id', $v))
            ->when($filters['status_id'] ?? null,     fn($q, $v) => $q->where('employment_status_id', $v))
            ->when($filters['gender'] ?? null,        fn($q, $v) => $q->where('gender', $v))
            ->when($filters['company_id'] ?? null,    fn($q, $v) => $q->where('company_id', $v));
    }

    public function getAccommodationLabelAttribute(): string
    {
        return match ($this->accommodation) {
            'inside'  => 'ស្នាក់ក្នុងក្រុមហ៊ុន',
            'outside' => 'ស្នាក់ក្រៅក្រុមហ៊ុន',
            default   => '—',
        };
    }

    protected static function booted(): void
    {
        static::saving(function (self $emp) {
            $emp->full_name = trim(
                implode(' ', array_filter([$emp->first_name, $emp->middle_name, $emp->last_name]))
            );
        });
    }
}
