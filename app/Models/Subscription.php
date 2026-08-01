<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan',
        'status',
        'start_date',
        'end_date',
        'auto_renew',
        'payment_method',
        'transaction_id'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'auto_renew' => 'boolean'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                    ->where('end_date', '>', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired')
                    ->orWhere('end_date', '<=', now());
    }

    // Methods
    public function isActive()
    {
        return $this->status === 'active' && $this->end_date > now();
    }

    public function isExpired()
    {
        return !$this->isActive();
    }

    public function getDaysRemainingAttribute()
    {
        if ($this->isExpired()) {
            return 0;
        }
        return now()->diffInDays($this->end_date);
    }

    public function cancel()
    {
        $this->update([
            'status' => 'cancelled',
            'auto_renew' => false
        ]);
    }

    public function renew()
    {
        $this->update([
            'status' => 'active',
            'start_date' => now(),
            'end_date' => now()->addYear()
        ]);
    }
}