<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'asset_code',
        'asset_class',
        'date_of_capitalization',
        'ref_no',
        'description',
        'kratie_protocol',
        'depreciation_method',
        'depreciation_rate',
        'cost_of_asset',
        'accumulated_depreciation_py',
        'additions_current_purchase',
        'depreciation_base',
        'company_id',
        'office_id',
        'department_id',
        'current_user_name',
        'current_location',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date_of_capitalization'    => 'date',
        'kratie_protocol'           => 'boolean',
        'depreciation_rate'         => 'decimal:4',
        'cost_of_asset'             => 'decimal:2',
        'accumulated_depreciation_py' => 'decimal:2',
        'additions_current_purchase' => 'decimal:2',
        'depreciation_base'         => 'decimal:2',
    ];

    public function histories()
    {
        return $this->hasMany(AssetHistory::class);
    }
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
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeSearch($q, ?string $term)
    {
        if (!$term) return $q;
        return $q->where(function ($w) use ($term) {
            $w->where('asset_code', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")
                ->orWhere('ref_no', 'like', "%{$term}%")
                ->orWhere('current_user_name', 'like', "%{$term}%")
                ->orWhere('current_location', 'like', "%{$term}%");
        });
    }

    public function scopeFilter($q, array $f)
    {
        return $q
            ->when($f['asset_class'] ?? null, fn($x, $v) => $x->where('asset_class', $v))
            ->when($f['depreciation_method'] ?? null, fn($x, $v) => $x->where('depreciation_method', $v))
            ->when(
                isset($f['kratie_protocol']) && $f['kratie_protocol'] !== '',
                fn($x) => $x->where('kratie_protocol', filter_var($f['kratie_protocol'], FILTER_VALIDATE_BOOLEAN))
            )
            ->when($f['date_from'] ?? null, fn($x, $v) => $x->whereDate('date_of_capitalization', '>=', $v))
            ->when($f['date_to'] ?? null,   fn($x, $v) => $x->whereDate('date_of_capitalization', '<=', $v))
            ->when($f['office_id'] ?? null, fn($x, $v) => $x->where('office_id', $v))
            ->when($f['department_id'] ?? null, fn($x, $v) => $x->where('department_id', $v));
    }

    /**
     * Auto-compute depreciation base on save.
     */
    protected static function booted(): void
    {
        static::saving(function (self $asset) {
            $asset->depreciation_base =
                (float) $asset->cost_of_asset
                + (float) $asset->additions_current_purchase
                - (float) $asset->accumulated_depreciation_py;
        });
    }
}
