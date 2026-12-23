<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetHistory extends Model
{
    protected $fillable = [
        'asset_id',
        'movement_date',
        'movement_category',
        'move_to_who',
        'return_to_date',
        'reason',
        'location',
        'current_user',
        'created_by',
    ];

    protected $casts = [
        'movement_date' => 'date',
        'return_to_date' => 'date',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
