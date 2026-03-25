<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Endpoint extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'url',
        'method',
        'headers',
        'body',
        'check_interval',
        'last_checked_at'
    ];

    protected $casts = [
        'headers' => 'array',
        'body' => 'array',
    ];
}
