<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application)
    {
        if ($user->role === 'student') {
            return $user->id === $application->student->user_id;
        }
        
        if ($user->role === 'university') {
            return $user->id === $application->university?->user_id;
        }
        
        return $user->role === 'admin';
    }

    public function update(User $user, Application $application)
    {
        if ($user->role === 'university') {
            return $user->id === $application->university?->user_id;
        }
        
        return $user->role === 'admin';
    }
}