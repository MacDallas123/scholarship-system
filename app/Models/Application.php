<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'university_id',
        'application_reference',
        'status',
        'documents_uploaded',
        'selected_courses',
        'preferred_countries',
        'is_priority',
        'additional_requirements',
        'additional_notes',
        'submitted_at',
        'payment_verified_at',
        'payment_confirmed_at',
        'payment_status',
        'payment_method',
        'mobile_number',
        'processed_at',
        'transaction_reference',
        'is_anonymous',
        'university_viewed_at',
        'university_feedback',
    ];


    protected $casts = [
        'documents_uploaded' => 'array',
        'selected_courses' => 'array',
        'preferred_countries' => 'array',
        'submitted_at' => 'datetime',
        'payment_verified_at' => 'datetime',
        'processed_at' => 'datetime',
        'payment_confirmed_at' => 'datetime',
        'university_viewed_at' => 'datetime',
        'is_priority' => 'boolean',
        'is_anonymous' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->application_reference)) {
                $model->application_reference = 'APP-' . Str::upper(Str::random(10));
            }
        });
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function documents()
    {
        return $this->hasMany(\App\Models\Document::class);
    }
}
