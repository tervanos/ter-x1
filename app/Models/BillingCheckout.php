<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillingCheckout extends Model
{
    protected $fillable = [
        'user_id',
        'stripe_session_id',
        'plan_slug',
        'plan_name',
        'amount_cents',
        'currency',
        'customer_email',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_cents' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
