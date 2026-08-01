<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Schema;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'email_verified_at',
        'last_login_at',
        'last_login_ip',
        'session_id',
        'last_activity_at',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'avatar',
        'preferences',
        'stripe_customer_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'last_activity_at' => 'datetime',
        'is_active' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'preferences' => 'array',
        'two_factor_recovery_codes' => 'array'
    ];

    // Relationships
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function university()
    {
        return $this->hasOne(University::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // Methods
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUniversity()
    {
        return $this->role === 'university';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    public function getFullNameAttribute()
    {
        if ($this->student) {
            return $this->student->first_name . ' ' . $this->student->last_name;
        }
        return $this->name;
    }

    public function getAvatarAttribute($value)
    {
        if ($value) {
            return asset('storage/' . $value);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=667eea&color=fff&size=150';
    }

    /**
     * Check if the user's session is valid.
     *
     * @return bool
     */
    public function isValidSession()
    {
        // Check if session_id column exists
        if (!Schema::hasColumn('users', 'session_id')) {
            return true; // If column doesn't exist, consider session valid
        }
        
        return $this->session_id === session()->getId();
    }
}