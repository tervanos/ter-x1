<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facility extends Model
{
    protected $fillable = ['code', 'name', 'location', 'country', 'manager_name', 'status', 'notes'];

    public function productionLines(): HasMany
    {
        return $this->hasMany(ProductionLine::class);
    }

    public function stations(): HasMany
    {
        return $this->hasMany(InspectionStation::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(ProductionBatch::class);
    }

    public function inspectionJobs(): HasMany
    {
        return $this->hasMany(InspectionJob::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
