<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'company',
        'phone',
        'team_size',
        'topic',
        'preferred_date',
        'preferred_time',
        'message',
        'consent',
        'ip_address',
    ];

    protected $casts = [
        'consent' => 'boolean',
    ];
}
