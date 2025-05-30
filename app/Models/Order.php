<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{


    public function users():BelongsTo
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function courses():BelongsTo
    {
        return $this->belongsTo(Course::class,'course_id','id');
    }
}
