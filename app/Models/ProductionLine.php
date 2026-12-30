<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionLine extends Model
{
    protected $fillable = ['facility_id', 'code', 'name', 'shift_pattern', 'status'];

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function stations(): HasMany
    {
        return $this->hasMany(InspectionStation::class);
    }
}
