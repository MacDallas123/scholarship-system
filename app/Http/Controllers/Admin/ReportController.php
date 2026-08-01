<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Payment;
use App\Models\User;
use App\Models\Student;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    /**
     * Display reports page.
     */
    public function index()
    {
        return view('admin.reports.index', [
            'reportTypes' => $this->getReportTypes(),
            'stats' => $this->getQuickStats()
        ]);
    }

    /**
     * Generate a specific report.
     */
    public function generate(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:system,users,applications,payments,universities,demographics',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'format' => 'nullable|in:csv,pdf,excel'
        ]);

        try {
            $type = $request->type;
            $dateFrom = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->subMonth();
            $dateTo = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();
            $format = $request->format ?? 'csv';

            switch ($type) {
                case 'system':
                    return $this->exportSystemReport($dateFrom, $dateTo, $format);
                case 'users':
                    return $this->exportUsersReport($dateFrom, $dateTo, $format);
                case 'applications':
                    return $this->exportApplicationsReport($dateFrom, $dateTo, $format);
                case 'payments':
                    return $this->exportPaymentsReport($dateFrom, $dateTo, $format);
                case 'universities':
                    return $this->exportUniversitiesReport($dateFrom, $dateTo, $format);
                case 'demographics':
                    return $this->exportDemographicsReport($dateFrom, $dateTo, $format);
                default:
                    return back()->with('error', 'Invalid report type.');
            }

        } catch (\Exception $e) {
            Log::error('Admin report generation failed: ' . $e->getMessage());
            return back()->with('error', 'Report generation failed: ' . $e->getMessage());
        }
    }

    /**
     * Download a previously generated report.
     */
    public function download($report)
    {
        $path = storage_path("app/reports/{$report}");
        
        if (!file_exists($path)) {
            return back()->with('error', 'Report file not found.');
        }

        return response()->download($path);
    }

    /**
     * Get available report types.
     */
    private function getReportTypes()
    {
        return [
            'system' => [
                'name' => 'System Overview Report',
                'description' => 'Complete system-wide statistics and metrics',
                'icon' => 'fa-server',
                'fields' => ['Metric', 'Value', 'Period', 'Change (%)']
            ],
            'users' => [
                'name' => 'Users Report',
                'description' => 'All registered users with roles and activity',
                'icon' => 'fa-users',
                'fields' => ['Name', 'Email', 'Role', 'Status', 'Joined Date', 'Last Login']
            ],
            'applications' => [
                'name' => 'Applications Report',
                'description' => 'All applications across all universities',
                'icon' => 'fa-file-alt',
                'fields' => ['Reference', 'Student', 'University', 'Status', 'Date', 'Payment']
            ],
            'payments' => [
                'name' => 'Payments Report',
                'description' => 'All payment transactions across the platform',
                'icon' => 'fa-credit-card',
                'fields' => ['Transaction ID', 'Amount', 'Method', 'Status', 'Student', 'Date']
            ],
            'universities' => [
                'name' => 'Universities Report',
                'description' => 'All registered universities and their statistics',
                'icon' => 'fa-university',
                'fields' => ['Name', 'Country', 'Total Applications', 'Accepted', 'Revenue']
            ],
            'demographics' => [
                'name' => 'Demographics Report',
                'description' => 'Student demographics across the platform',
                'icon' => 'fa-globe',
                'fields' => ['Country', 'Students', 'Applications', 'Acceptance Rate']
            ]
        ];
    }

    /**
     * Get quick statistics for the reports page.
     */
    private function getQuickStats()
    {
        return [
            'total_users' => User::count(),
            'total_applications' => Application::count(),
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'total_universities' => University::count(),
        ];
    }

    /**
     * Export system overview report.
     */
    private function exportSystemReport($dateFrom, $dateTo, $format)
    {
        $now = Carbon::now();
        $lastMonth = Carbon::now()->subMonth();

        $currentApps = Application::whereBetween('created_at', [$dateFrom, $dateTo])->count();
        $previousApps = Application::whereBetween('created_at', [$lastMonth, $dateFrom])->count();
        $appChange = $previousApps > 0 ? round((($currentApps - $previousApps) / $previousApps) * 100, 2) : 0;

        $currentRevenue = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$dateFrom, $dateTo])->sum('amount');
        $previousRevenue = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$lastMonth, $dateFrom])->sum('amount');
        $revChange = $previousRevenue > 0 ? round((($currentRevenue - $previousRevenue) / $previousRevenue) * 100, 2) : 0;

        $metrics = [
            'Total Users' => [User::count(), 'all-time', 0],
            'Total Students' => [User::where('role', 'student')->count(), 'all-time', 0],
            'Total Universities' => [User::where('role', 'university')->count(), 'all-time', 0],
            'Active Users' => [User::where('is_active', true)->count(), 'all-time', 0],
            'New Applications' => [$currentApps, date_range($dateFrom, $dateTo), $appChange],
            'Total Revenue' => [$currentRevenue, date_range($dateFrom, $dateTo), $revChange],
            'Pending Payments' => [Payment::where('status', 'pending')->count(), 'current', 0],
            'Accepted Applications' => [Application::where('status', 'accepted')->count(), 'all-time', 0],
        ];

        $filename = "system_report_{$dateFrom->format('Ymd')}_to_{$dateTo->format('Ymd')}.{$format}";

        return response()->stream(function () use ($metrics) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Metric', 'Value', 'Period', 'Change (%)']);
            
            foreach ($metrics as $metric => $data) {
                fputcsv($handle, [$metric, $data[0], $data[1], $data[2]]);
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Export users report.
     */
    private function exportUsersReport($dateFrom, $dateTo, $format)
    {
        $users = User::whereBetween('created_at', [$dateFrom, $dateTo])->get();

        $filename = "users_report_{$dateFrom->format('Ymd')}_to_{$dateTo->format('Ymd')}.{$format}";

        return response()->stream(function () use ($users) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Role', 'Active', 'Verified', 'Joined Date', 'Last Login']);
            
            foreach ($users as $user) {
                fputcsv($handle, [
                    $user->name,
                    $user->email,
                    $user->role,
                    $user->is_active ? 'Yes' : 'No',
                    $user->email_verified_at ? 'Yes' : 'No',
                    $user->created_at->format('Y-m-d H:i'),
                    $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i') : 'Never'
                ]);
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Export applications report.
     */
    private function exportApplicationsReport($dateFrom, $dateTo, $format)
    {
        $applications = Application::whereBetween('created_at', [$dateFrom, $dateTo])
            ->with(['student', 'student.user', 'university', 'payment'])
            ->get();

        $filename = "applications_report_{$dateFrom->format('Ymd')}_to_{$dateTo->format('Ymd')}.{$format}";

        return response()->stream(function () use ($applications) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Reference', 'Student', 'Email', 'University', 'Status', 'Payment Status', 'Amount', 'Date']);
            
            foreach ($applications as $app) {
                fputcsv($handle, [
                    $app->application_reference,
                    $app->student ? $app->student->first_name . ' ' . $app->student->last_name : 'N/A',
                    $app->student && $app->student->user ? $app->student->user->email : 'N/A',
                    $app->university ? $app->university->university_name : 'N/A',
                    $app->status,
                    $app->payment_status ?? 'N/A',
                    $app->payment ? $app->payment->amount : '0.00',
                    $app->created_at->format('Y-m-d H:i')
                ]);
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Export payments report.
     */
    private function exportPaymentsReport($dateFrom, $dateTo, $format)
    {
        $payments = Payment::whereBetween('created_at', [$dateFrom, $dateTo])
            ->with(['application', 'application.student', 'application.student.user'])
            ->get();

        $filename = "payments_report_{$dateFrom->format('Ymd')}_to_{$dateTo->format('Ymd')}.{$format}";

        return response()->stream(function () use ($payments) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Transaction ID', 'Amount', 'Currency', 'Method', 'Status', 'Student', 'Date']);
            
            foreach ($payments as $payment) {
                fputcsv($handle, [
                    $payment->transaction_id,
                    $payment->amount,
                    $payment->currency,
                    $payment->payment_method,
                    $payment->status,
                    $payment->application && $payment->application->student 
                        ? $payment->application->student->first_name . ' ' . $payment->application->student->last_name 
                        : 'N/A',
                    $payment->created_at->format('Y-m-d H:i')
                ]);
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Export universities report.
     */
    private function exportUniversitiesReport($dateFrom, $dateTo, $format)
    {
        $universities = University::withCount(['applications' => function ($q) use ($dateFrom, $dateTo) {
            $q->whereBetween('created_at', [$dateFrom, $dateTo]);
        }])->with(['user'])->get();

        $filename = "universities_report_{$dateFrom->format('Ymd')}_to_{$dateTo->format('Ymd')}.{$format}";

        return response()->stream(function () use ($universities) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Country', 'City', 'Email', 'Total Applications', 'Status']);
            
            foreach ($universities as $uni) {
                fputcsv($handle, [
                    $uni->university_name,
                    $uni->country,
                    $uni->city,
                    $uni->user ? $uni->user->email : 'N/A',
                    $uni->applications_count,
                    $uni->user && $uni->user->is_active ? 'Active' : 'Inactive'
                ]);
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Export demographics report.
     */
    private function exportDemographicsReport($dateFrom, $dateTo, $format)
    {
        $demographics = Student::select('nationality',
                DB::raw('COUNT(DISTINCT id) as total_students'),
                DB::raw('COUNT(DISTINCT (SELECT id FROM applications WHERE applications.student_id = students.id AND applications.created_at BETWEEN ? AND ?)) as total_applications'),
                DB::raw('COUNT(DISTINCT (SELECT id FROM applications WHERE applications.student_id = students.id AND applications.status = "accepted" AND applications.created_at BETWEEN ? AND ?)) as accepted')
            )
            ->groupBy('nationality')
            ->setBindings([$dateFrom, $dateTo, $dateFrom, $dateTo])
            ->get();

        $filename = "demographics_report_{$dateFrom->format('Ymd')}_to_{$dateTo->format('Ymd')}.{$format}";

        return response()->stream(function () use ($demographics) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Country', 'Total Students', 'Total Applications', 'Accepted', 'Acceptance Rate (%)']);
            
            foreach ($demographics as $row) {
                $rate = $row->total_applications > 0 
                    ? round(($row->accepted / $row->total_applications) * 100, 2) 
                    : 0;
                fputcsv($handle, [
                    $row->nationality,
                    $row->total_students,
                    $row->total_applications,
                    $row->accepted,
                    $rate
                ]);
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}

