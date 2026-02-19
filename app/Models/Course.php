<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'instructor_id',
        'course_code',
        'course_name',
        'units'
    ];

    // A course belongs to one instructor
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    // A course has many enrollments
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    // A course has many students (many-to-many)
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments')
            ->withPivot('enrolled_at')
            ->withTimestamps();
    }
}
