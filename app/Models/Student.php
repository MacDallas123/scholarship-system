<?php
// app/Models/Student.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'date_of_birth',
        'nationality',
        'country_of_residence',
        'phone_number',
        'address',
        'academic_level',
        'field_of_study',
        'institution_name',
        'gpa',
        'academic_achievements',
        'professional_experience',
        'motivation_letter',
        'languages_spoken',
        'preferred_countries',
        'preferred_universities'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'languages_spoken' => 'array',
        'preferred_countries' => 'array',
        'preferred_universities' => 'array'
    ];

    /**
     * Get the user that owns the student.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the applications for the student.
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Get the documents for the student.
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Get the student's full name.
     */
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}