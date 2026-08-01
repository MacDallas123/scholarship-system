<?php
// app/Http/Controllers/Auth/RegisterController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\University;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/dashboard';

    // REMOVE the constructor - middleware is now applied in routes
    // public function __construct()
    // {
    //     $this->middleware('guest');
    // }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'in:student,university'],
        ]);
    }

    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => true,
        ]);

        if ($data['role'] === 'student') {
            Student::create([
                'user_id' => $user->id,
                'first_name' => $data['name'],
                'last_name' => '',
                'date_of_birth' => now()->subYears(18),
                'nationality' => 'US',
                'country_of_residence' => 'US',
                'phone_number' => '',
                'address' => '',
                'academic_level' => 'bachelor',
                'field_of_study' => '',
                'institution_name' => '',
            ]);
        } elseif ($data['role'] === 'university') {
            University::create([
                'user_id' => $user->id,
                'university_name' => $data['name'],
                'country' => 'US',
                'city' => '',
            ]);
        }

        return $user;
    }

    public function redirectTo()
    {
        $user = auth()->user();
        
        if ($user->isStudent()) {
            return route('student.dashboard');
        } elseif ($user->isUniversity()) {
            return route('university.dashboard');
        } elseif ($user->isAdmin()) {
            return route('admin.dashboard');
        }
        
        return '/home';
    }
}