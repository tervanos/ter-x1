<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionBatch extends Model
{
    protected $fillable = ['product_id', 'facility_id', 'batch_number', 'quantity', 'manufactured_at', 'status'];

    protected function casts(): array
    {
        return [
            'manufactured_at' => 'date',
            'quantity' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function inspectionJobs(): HasMany
    {
        return $this->hasMany(InspectionJob::class, 'batch_id');
    }
}
