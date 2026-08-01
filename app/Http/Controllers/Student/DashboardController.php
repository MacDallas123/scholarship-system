<?php
// app/Http/Controllers/Student/DashboardController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Notification;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * Show the student dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        $student = $user->student;

        // Statistics
        $stats = [
            'total_applications' => Application::where('student_id', $student->id)->count(),
            'pending_applications' => Application::where('student_id', $student->id)
                ->whereIn('status', ['pending_payment', 'processing'])
                ->count(),
            'accepted_applications' => Application::where('student_id', $student->id)
                ->where('status', 'accepted')
                ->count(),
            'rejected_applications' => Application::where('student_id', $student->id)
                ->where('status', 'rejected')
                ->count(),
        ];

        // Recent applications
        $recentApplications = Application::where('student_id', $student->id)
            ->with(['university', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        // Unread notifications - with fallback if table doesn't exist
        $unreadNotifications = collect();
        if (Schema::hasTable('notifications')) {
            try {
                $unreadNotifications = Notification::where('user_id', $user->id)
                    ->unread()
                    ->latest()
                    ->take(5)
                    ->get();
            } catch (\Exception $e) {
                $unreadNotifications = collect();
            }
        }

        // Recent activity - with fallback
        $recentActivity = collect();
        if (Schema::hasTable('activity_logs')) {
            try {
                $recentActivity = ActivityLog::where('user_id', $user->id)
                    ->recent(5)
                    ->get();
            } catch (\Exception $e) {
                $recentActivity = collect();
            }
        }

        // Application timeline
        $applicationTimeline = $this->getApplicationTimeline($student->id);

        // Greeting based on time of day
        $hour = now()->hour;
        if ($hour < 12) {
            $greeting = 'Morning';
        } elseif ($hour < 17) {
            $greeting = 'Afternoon';
        } else {
            $greeting = 'Evening';
        }

        // Quick actions
        $quickActions = $this->getQuickActions($student);

        return view('student.dashboard', compact(
            'stats',
            'recentApplications',
            'unreadNotifications',
            'recentActivity',
            'applicationTimeline',
            'quickActions',
            'greeting'
        ));
    }

    private function getApplicationTimeline($studentId)
    {
        $applications = Application::where('student_id', $studentId)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        return $applications->reverse()->values();
    }

    private function getQuickActions($student)
    {
        return [
            [
                'title' => 'New Application',
                'icon' => 'fas fa-plus-circle',
                'url' => route('student.applications.create'),
                'color' => 'primary'
            ],
            [
                'title' => 'View Applications',
                'icon' => 'fas fa-list',
                'url' => route('student.applications.index'),
                'color' => 'info'
            ],
            [
                'title' => 'Upload Documents',
                'icon' => 'fas fa-upload',
                'url' => route('student.documents.index'),
                'color' => 'success'
            ],
            [
                'title' => 'Edit Profile',
                'icon' => 'fas fa-user-edit',
                'url' => route('student.profile.edit'),
                'color' => 'warning'
            ]
        ];
    }
}