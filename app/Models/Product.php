<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['sku', 'name', 'category', 'specification'];

    public function batches(): HasMany
    {
        return $this->hasMany(ProductionBatch::class);
    }

    public function inspectionJobs(): HasMany
    {
        return $this->hasMany(InspectionJob::class);
    }
}
