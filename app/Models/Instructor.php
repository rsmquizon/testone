<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instructor extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email'
    ];

    // An instructor can teach many courses
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}
