<?php
// app/Http/Controllers/University/DashboardController.php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show the university dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $university = Auth::user()->university;
        $today = Carbon::today();

        // Statistics
        $stats = [
            'total_applications' => Application::where('university_id', $university->id)->count(),
            'pending_applications' => Application::where('university_id', $university->id)
                ->where('status', 'pending_payment')
                ->count(),
            'processing_applications' => Application::where('university_id', $university->id)
                ->where('status', 'processing')
                ->count(),
            'reviewed_applications' => Application::where('university_id', $university->id)
                ->where('status', 'reviewed')
                ->count(),
            'accepted_applications' => Application::where('university_id', $university->id)
                ->where('status', 'accepted')
                ->count(),
            'rejected_applications' => Application::where('university_id', $university->id)
                ->where('status', 'rejected')
                ->count(),
            'new_applications_today' => Application::where('university_id', $university->id)
                ->whereDate('created_at', $today)
                ->count(),
            'new_applications_this_week' => Application::where('university_id', $university->id)
                ->whereDate('created_at', '>=', Carbon::now()->startOfWeek())
                ->count(),
        ];

        // Recent applications
        $recentApplications = Application::where('university_id', $university->id)
            ->with(['student', 'student.user', 'payment'])
            ->latest()
            ->limit(10)
            ->get();

        // Applications by status for chart
        $applicationsByStatus = Application::where('university_id', $university->id)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Monthly applications for chart
        $monthlyApplications = Application::where('university_id', $university->id)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('count(*) as total')
            )
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Applications by country
        $applicationsByCountry = Application::where('university_id', $university->id)
            ->join('students', 'applications.student_id', '=', 'students.id')
            ->select('students.nationality', DB::raw('count(*) as total'))
            ->groupBy('students.nationality')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        // Application timeline
        $applicationTimeline = $this->getApplicationTimeline($university->id);

        return view('university.dashboard', compact(
            'university',
            'stats',
            'recentApplications',
            'applicationsByStatus',
            'monthlyApplications',
            'applicationsByCountry',
            'applicationTimeline'
        ));
    }

    /**
     * Get application timeline for the university.
     *
     * @param  int  $universityId
     * @return \Illuminate\Support\Collection
     */
    private function getApplicationTimeline($universityId)
    {
        return Application::where('university_id', $universityId)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get()
            ->reverse()
            ->values();
    }
}