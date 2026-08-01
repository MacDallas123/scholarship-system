<?php
// app/Http/Controllers/Admin/AdminController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\University;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Notification;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        // Get today's date
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        // Statistics
        $stats = [
            // User Statistics
            'total_users' => User::count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_universities' => User::where('role', 'university')->count(),
            'new_users_today' => User::whereDate('created_at', $today)->count(),
            'new_users_this_week' => User::whereDate('created_at', '>=', $thisWeek)->count(),
            'new_users_this_month' => User::whereDate('created_at', '>=', $thisMonth)->count(),

            // Application Statistics
            'total_applications' => Application::count(),
            'pending_applications' => Application::where('status', 'pending_payment')->count(),
            'processing_applications' => Application::where('status', 'processing')->count(),
            'reviewed_applications' => Application::where('status', 'reviewed')->count(),
            'accepted_applications' => Application::where('status', 'accepted')->count(),
            'rejected_applications' => Application::where('status', 'rejected')->count(),
            'new_applications_today' => Application::whereDate('created_at', $today)->count(),
            'new_applications_this_week' => Application::whereDate('created_at', '>=', $thisWeek)->count(),

            // Payment Statistics
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'total_payments' => Payment::where('status', 'completed')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'failed_payments' => Payment::where('status', 'failed')->count(),
            'revenue_today' => Payment::where('status', 'completed')->whereDate('paid_at', $today)->sum('amount'),
            'revenue_this_week' => Payment::where('status', 'completed')->whereDate('paid_at', '>=', $thisWeek)->sum('amount'),
            'revenue_this_month' => Payment::where('status', 'completed')->whereDate('paid_at', '>=', $thisMonth)->sum('amount'),

            // Application by status for chart
            'applications_by_status' => Application::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray(),

            // Monthly applications for chart
            'monthly_applications' => Application::select(
                    DB::raw('MONTH(created_at) as month'),
                    DB::raw('YEAR(created_at) as year'),
                    DB::raw('count(*) as total')
                )
                ->whereYear('created_at', Carbon::now()->year)
                ->groupBy('year', 'month')
                ->orderBy('year')
                ->orderBy('month')
                ->get(),

            // Monthly revenue for chart
            'monthly_revenue' => Payment::where('status', 'completed')
                ->select(
                    DB::raw('MONTH(paid_at) as month'),
                    DB::raw('YEAR(paid_at) as year'),
                    DB::raw('SUM(amount) as total')
                )
                ->whereYear('paid_at', Carbon::now()->year)
                ->groupBy('year', 'month')
                ->orderBy('year')
                ->orderBy('month')
                ->get(),

            // Top universities by applications
            'top_universities' => University::withCount('applications')
                ->orderBy('applications_count', 'desc')
                ->limit(5)
                ->get(),

            // Recent applications
            'recent_applications' => Application::with(['student', 'university', 'payment'])
                ->latest()
                ->limit(10)
                ->get(),

            // Recent payments
            'recent_payments' => Payment::with(['application', 'application.student'])
                ->latest()
                ->limit(10)
                ->get(),

            // Recent registrations
            'recent_registrations' => User::with('student')
                ->where('role', 'student')
                ->latest()
                ->limit(10)
                ->get(),

            // Payment method distribution
            'payment_methods' => Payment::where('status', 'completed')
                ->select('payment_method', DB::raw('count(*) as total'))
                ->groupBy('payment_method')
                ->pluck('total', 'payment_method')
                ->toArray(),

            // Country distribution
            'country_distribution' => Student::select('country_of_residence', DB::raw('count(*) as total'))
                ->groupBy('country_of_residence')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Get analytics data for charts (AJAX).
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAnalyticsData(Request $request)
    {
        $period = $request->get('period', 'month');
        $end = Carbon::now();
        $start = Carbon::now();

        switch ($period) {
            case 'week':
                $start = $start->subWeek();
                break;
            case 'month':
                $start = $start->subMonth();
                break;
            case 'quarter':
                $start = $start->subQuarter();
                break;
            case 'year':
                $start = $start->subYear();
                break;
        }

        $data = [
            'applications' => Application::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('count(*) as total')
                )
                ->whereBetween('created_at', [$start, $end])
                ->groupBy('date')
                ->orderBy('date')
                ->get(),

            'revenue' => Payment::where('status', 'completed')
                ->select(
                    DB::raw('DATE(paid_at) as date'),
                    DB::raw('SUM(amount) as total')
                )
                ->whereBetween('paid_at', [$start, $end])
                ->groupBy('date')
                ->orderBy('date')
                ->get(),

            'status_distribution' => Application::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray(),

            'payment_methods' => Payment::where('status', 'completed')
                ->select('payment_method', DB::raw('count(*) as total'))
                ->groupBy('payment_method')
                ->pluck('total', 'payment_method')
                ->toArray(),
        ];

        return response()->json($data);
    }

    /**
     * Show settings page.
     *
     * @return \Illuminate\View\View
     */
    public function settings()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update application settings.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'application_fee' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'payment_methods' => 'nullable|string',
            'max_applications_per_student' => 'nullable|integer|min:1',
            'maintenance_mode' => 'nullable|boolean',
        ]);

        foreach ($request->except('_token') as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully!');
    }

    /**
     * Create a database backup.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function backup()
    {
        try {
            $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
            $path = storage_path('app/backups/' . $filename);
            
            if (!is_dir(storage_path('app/backups'))) {
                mkdir(storage_path('app/backups'), 0755, true);
            }
            
            $command = sprintf(
                'mysqldump -u%s -p%s %s > %s',
                config('database.connections.mysql.username'),
                config('database.connections.mysql.password'),
                config('database.connections.mysql.database'),
                $path
            );
            
            exec($command);
            
            return redirect()->route('admin.settings.index')
                ->with('success', 'Backup created successfully: ' . $filename);
        } catch (\Exception $e) {
            return back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    /**
     * Restore from a backup file.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:sql|max:102400',
        ]);

        try {
            $file = $request->file('backup_file');
            $path = $file->store('backups');
            $fullPath = storage_path('app/' . $path);
            
            $command = sprintf(
                'mysql -u%s -p%s %s < %s',
                config('database.connections.mysql.username'),
                config('database.connections.mysql.password'),
                config('database.connections.mysql.database'),
                $fullPath
            );
            
            exec($command);
            
            return redirect()->route('admin.settings.index')
                ->with('success', 'Database restored successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }

    /**
     * Show log files.
     *
     * @return \Illuminate\View\View
     */
    public function logs()
    {
        $logPath = storage_path('logs');
        $logFiles = [];
        
        if (is_dir($logPath)) {
            $files = File::files($logPath);
            foreach ($files as $file) {
                $logFiles[] = [
                    'name' => $file->getFilename(),
                    'size' => $file->getSize(),
                    'modified' => Carbon::createFromTimestamp($file->getMTime()),
                ];
            }
        }
        
        // Sort by modified time descending
        usort($logFiles, function($a, $b) {
            return $b['modified']->timestamp - $a['modified']->timestamp;
        });
        
        return view('admin.logs.index', compact('logFiles'));
    }

    /**
     * Download a log file.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadLog()
    {
        $logPath = storage_path('logs/laravel.log');
        
        if (!file_exists($logPath)) {
            return back()->with('error', 'Log file not found.');
        }
        
        return response()->download($logPath, 'laravel-' . date('Y-m-d') . '.log');
    }

    /**
     * Clear all log files.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function clearLog()
    {
        $logPath = storage_path('logs');
        
        if (is_dir($logPath)) {
            File::cleanDirectory($logPath);
        }
        
        return redirect()->route('admin.logs.index')
            ->with('success', 'Log files cleared successfully!');
    }
}
