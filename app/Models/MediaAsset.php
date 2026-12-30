<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class MediaAsset extends Model
{
    protected $fillable = [
        'inspection_job_id',
        'station_id',
        'uploaded_by',
        'title',
        'media_type',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size',
        'captured_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'captured_at' => 'datetime',
            'file_size' => 'integer',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(InspectionJob::class, 'inspection_job_id');
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(InspectionStation::class, 'station_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function defects(): HasMany
    {
        return $this->hasMany(DefectObservation::class);
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1).' MB';
        }

        return number_format(max(1, $bytes / 1024), 0).' KB';
    }
}
