<?php

namespace App\Http\Controllers\Admin;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\University;
use App\Models\User;
use App\Models\Course;
use App\Models\Country;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class UniversityManagementController extends Controller
{
    public function dashboard()
    {
        $university = Auth::user()->university;
        $applications = Application::where('university_id', $university->id)
            ->with(['student', 'student.user'])
            ->latest()
            ->paginate(20);
            
        return view('university.dashboard', compact('university', 'applications'));
    }

       public function index(Request $request)
    {
        $query = University::with(['user', 'courses']);
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('university_name', 'LIKE', "%{$search}%")
                  ->orWhere('country', 'LIKE', "%{$search}%")
                  ->orWhere('city', 'LIKE', "%{$search}%");
        }
        
        $universities = $query->paginate(20);
        $countries = Country::where('is_active', true)->get();
        
        return view('admin.universities.index', compact('universities', 'countries'));
    }

    public function create()
    {
        $countries = Country::where('is_active', true)->get();
        $courses = Course::where('is_active', true)->get();
        return view('admin.universities.create', compact('countries', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'university_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'country' => 'required|string',
            'city' => 'required|string',
            'website' => 'nullable|url',
            'description' => 'nullable|string',
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id'
        ]);
        
        DB::transaction(function() use ($validated) {
            $user = User::create([
                'name' => $validated['university_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'university',
                'is_active' => true
            ]);
            
            $university = University::create([
                'user_id' => $user->id,
                'university_name' => $validated['university_name'],
                'country' => $validated['country'],
                'city' => $validated['city'],
                'website' => $validated['website'] ?? null,
                'description' => $validated['description'] ?? null,
            ]);
            
            if (!empty($validated['courses'])) {
                $university->courses()->attach($validated['courses']);
            }
        });
        
        return redirect()->route('admin.universities.index')
            ->with('success', 'University created successfully!');
    }

    public function show(University $university)
    {
        $university->load(['user', 'courses']);
        return view('admin.universities.show', compact('university'));
    }

    public function edit(University $university)
    {
        $countries = Country::where('is_active', true)->get();
        $courses = Course::where('is_active', true)->get();
        $selectedCourses = $university->courses->pluck('id')->toArray();
        
        return view('admin.universities.edit', compact('university', 'countries', 'courses', 'selectedCourses'));
    }

    public function update(Request $request, University $university)
    {
        $validated = $request->validate([
            'university_name' => 'required|string|max:255',
            'country' => 'required|string',
            'city' => 'required|string',
            'website' => 'nullable|url',
            'description' => 'nullable|string',
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id'
        ]);
        
        DB::transaction(function() use ($validated, $university) {
            $university->update([
                'university_name' => $validated['university_name'],
                'country' => $validated['country'],
                'city' => $validated['city'],
                'website' => $validated['website'] ?? null,
                'description' => $validated['description'] ?? null,
            ]);
            
            if (isset($validated['courses'])) {
                $university->courses()->sync($validated['courses']);
            }
        });
        
        return redirect()->route('admin.universities.index')
            ->with('success', 'University updated successfully!');
    }

    public function destroy(University $university)
    {
        DB::transaction(function() use ($university) {
            $user = $university->user;
            $university->delete();
            $user->delete();
        });
        
        return redirect()->route('admin.universities.index')
            ->with('success', 'University deleted successfully!');
    }

    public function toggleStatus(University $university)
    {
        $user = $university->user;
        $user->update(['is_active' => !$user->is_active]);
        
        return back()->with('success', 'University status updated successfully!');
    }

    public function getCourses(University $university)
    {
        return response()->json($university->courses);
    }
}