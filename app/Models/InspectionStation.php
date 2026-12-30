<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InspectionStation extends Model
{
    protected $fillable = [
        'facility_id',
        'production_line_id',
        'code',
        'name',
        'equipment_type',
        'camera_model',
        'lighting_setup',
        'responsible_user_id',
        'status',
        'last_calibrated_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'last_calibrated_at' => 'date',
        ];
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function productionLine(): BelongsTo
    {
        return $this->belongsTo(ProductionLine::class);
    }

    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    public function inspectionJobs(): HasMany
    {
        return $this->hasMany(InspectionJob::class, 'station_id');
    }

    public function mediaAssets(): HasMany
    {
        return $this->hasMany(MediaAsset::class, 'station_id');
    }
}
