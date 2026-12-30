<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DefectObservation extends Model
{
    protected $fillable = [
        'inspection_job_id',
        'defect_category_id',
        'media_asset_id',
        'reported_by',
        'severity',
        'quantity',
        'location_note',
        'observation_notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(InspectionJob::class, 'inspection_job_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DefectCategory::class, 'defect_category_id');
    }

    public function mediaAsset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
