<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseModule extends Model
{
    protected $guarded = [];

    public function moduleResources():HasMany
    {
        return $this->hasMany(ModuleResource::class);
    }
}
