<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZoomToken extends Model
{

    protected $guarded = [];

    protected $casts = [
        'zoom_token_expires_at' => 'datetime',
    ];
}
