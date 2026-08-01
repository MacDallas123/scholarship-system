<?php
// app/Models/University.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'university_name',
        'country',
        'city',
        'website',
        'description',
        'programs_offered',
        'total_applications',
        'accepted_applications',
        'course_count',
        'last_synced_at',
    ];

    protected $casts = [
        'programs_offered' => 'array',
        'last_synced_at' => 'datetime',
    ];

    /**
     * Get the user that owns the university.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the applications for the university.
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Get the courses for the university.
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_university');
    }

    /**
     * Get the university logo.
     */
    public function getLogoAttribute()
    {
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->university_name) . '&background=667eea&color=fff&size=100';
    }
}