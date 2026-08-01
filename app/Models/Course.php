<?php
// app/Models/Course.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'field_of_study',
        'description',
        'requirements',
        'is_active'
    ];

    protected $casts = [
        'requirements' => 'array',
        'is_active' => 'boolean'
    ];

    /**
     * Get the universities offering this course.
     */
    public function universities()
    {
        return $this->belongsToMany(University::class, 'course_university');
    }
}