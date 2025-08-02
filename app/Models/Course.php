<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    public function learningMode(): BelongsTo
    {
        return $this->belongsTo(LearningMode::class);
    }

    public function benefits(): BelongsToMany
    {
        return $this->belongsToMany(Benefit::class, 'course_benefits');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class,'course_categories');
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class);
    }

    public function mentors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_mentors');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(ModuleResource::class);
    }

    public function userEnrollments(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments');
    }
}
