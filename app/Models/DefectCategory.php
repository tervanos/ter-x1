<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DefectCategory extends Model
{
    protected $fillable = ['code', 'name', 'default_severity', 'description', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function observations(): HasMany
    {
        return $this->hasMany(DefectObservation::class);
    }
}
