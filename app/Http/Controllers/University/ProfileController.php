<?php
// app/Http/Controllers/University/ProfileController.php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Show the university profile.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        $user = Auth::user();
        $university = $user->university;
        
        return view('university.profile.show', compact('user', 'university'));
    }

    /**
     * Show the profile edit form.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        $user = Auth::user();
        $university = $user->university;
        
        return view('university.profile.edit', compact('user', 'university'));
    }

    /**
     * Update the university profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $university = $user->university;

        $validated = $request->validate([
            'university_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'website' => 'nullable|url',
            'description' => 'nullable|string|max:1000',
            'programs_offered' => 'nullable|array',
        ]);

        $user->update([
            'name' => $validated['university_name'],
        ]);

        $university->update($validated);

        return redirect()->route('university.profile.show')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Update the user password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password updated successfully!');
    }
}