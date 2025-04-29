<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModuleResource extends Model
{
    protected $guarded = [];

    public function files(): HasMany
    {
        return $this->hasMany(ResourceFile::class);
    }

    public function videoSegments(): HasMany
    {
        return $this->hasMany(VideoSegment::class);
    }


    public function quizQuestions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class);
    }
}
