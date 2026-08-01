<?php
// app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/dashboard';

    // REMOVE the constructor - middleware is now applied in routes
    // public function __construct()
    // {
    //     $this->middleware('guest')->except('logout');
    // }

    protected function authenticated(Request $request, $user)
    {
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        if ($user->isStudent()) {
            return redirect()->route('student.dashboard');
        } elseif ($user->isUniversity()) {
            return redirect()->route('university.dashboard');
        } elseif ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');
    }

    protected function loggedOut(Request $request)
    {
        return redirect()->route('login');
    }

    public function username()
    {
        return 'email';
    }
}