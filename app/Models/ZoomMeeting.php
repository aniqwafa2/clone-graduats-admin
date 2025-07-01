<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZoomMeeting extends Model
{
    protected $guarded =[];

    protected $casts = [
        'start_time' => 'datetime',
        'settings' => 'array',
        'duration' => 'integer',
        'type' => 'integer',
    ];
}
