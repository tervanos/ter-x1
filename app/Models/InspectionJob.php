<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InspectionJob extends Model
{
    protected $fillable = [
        'job_code',
        'facility_id',
        'station_id',
        'product_id',
        'batch_id',
        'assigned_inspector_id',
        'created_by',
        'scheduled_at',
        'started_at',
        'completed_at',
        'stage',
        'disposition',
        'sample_size',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'sample_size' => 'integer',
        ];
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(InspectionStation::class, 'station_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductionBatch::class, 'batch_id');
    }

    public function assignedInspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_inspector_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function mediaAssets(): HasMany
    {
        return $this->hasMany(MediaAsset::class);
    }

    public function defects(): HasMany
    {
        return $this->hasMany(DefectObservation::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(QualityReview::class)->latest('reviewed_at');
    }

    public function correctiveActions(): HasMany
    {
        return $this->hasMany(CorrectiveAction::class)->latest();
    }
}
