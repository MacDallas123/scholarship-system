<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $university = Auth::user()->university;
        
        return view('university.reports.index', [
            'university' => $university,
            'reportTypes' => $this->getReportTypes()
        ]);
    }

    /**
     * Generate a specific report.
     */
    public function generate(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:applications,payments,students,performance,demographics',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'format' => 'nullable|in:csv,pdf,excel'
        ]);

        try {
            $university = Auth::user()->university;
            $type = $request->type;
            $dateFrom = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->subMonth();
            $dateTo = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();
            $format = $request->format ?? 'csv';

            switch ($type) {
                case 'applications':
                    return $this->exportApplicationsReport($university, $dateFrom, $dateTo, $format);
                case 'payments':
                    return $this->exportPaymentsReport($university, $dateFrom, $dateTo, $format);
                case 'students':
                    return $this->exportStudentsReport($university, $dateFrom, $dateTo, $format);
                case 'performance':
                    return $this->exportPerformanceReport($university, $dateFrom, $dateTo, $format);
                case 'demographics':
                    return $this->exportDemographicsReport($university, $dateFrom, $dateTo, $format);
                default:
                    return back()->with('error', 'Invalid report type.');
            }

        } catch (\Exception $e) {
            Log::error('Report generation failed: ' . $e->getMessage());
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
            'applications' => [
                'name' => 'Applications Report',
                'description' => 'Detailed report of all applications received',
                'icon' => 'fa-file-alt',
                'fields' => ['Reference', 'Student Name', 'Status', 'Submitted Date', 'Payment Status']
            ],
            'payments' => [
                'name' => 'Payments Report',
                'description' => 'Summary of all payments received',
                'icon' => 'fa-credit-card',
                'fields' => ['Transaction ID', 'Amount', 'Method', 'Status', 'Date']
            ],
            'students' => [
                'name' => 'Students Report',
                'description' => 'List of all students who applied',
                'icon' => 'fa-users',
                'fields' => ['Name', 'Email', 'Nationality', 'Academic Level', 'Applications Count']
            ],
            'performance' => [
                'name' => 'Performance Report',
                'description' => 'Application processing performance metrics',
                'icon' => 'fa-chart-line',
                'fields' => ['Metric', 'Value', 'Period', 'Trend']
            ],
            'demographics' => [
                'name' => 'Demographics Report',
                'description' => 'Student demographic analysis',
                'icon' => 'fa-globe',
                'fields' => ['Country', 'Total Students', 'Applications', 'Acceptance Rate']
            ]
        ];
    }

    /**
     * Export applications report.
     */
    private function exportApplicationsReport($university, $dateFrom, $dateTo, $format)
    {
        $applications = Application::where('university_id', $university->id)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->with(['student', 'student.user', 'payment'])
            ->get();

        $filename = "university_{$university->id}_applications_{$dateFrom->format('Ymd')}_to_{$dateTo->format('Ymd')}.{$format}";

        if ($format === 'csv') {
            return response()->stream(function () use ($applications) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['Reference', 'Student Name', 'Email', 'Status', 'Submitted Date', 'Payment Status', 'Amount']);
                
                foreach ($applications as $app) {
                    fputcsv($handle, [
                        $app->application_reference,
                        $app->student ? $app->student->first_name . ' ' . $app->student->last_name : 'N/A',
                        $app->student && $app->student->user ? $app->student->user->email : 'N/A',
                        $app->status,
                        $app->created_at->format('Y-m-d H:i'),
                        $app->payment_status ?? 'N/A',
                        $app->payment ? $app->payment->amount : '0.00'
                    ]);
                }
                fclose($handle);
            }, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ]);
        }

        return back()->with('info', 'Only CSV format is currently supported.');
    }

    /**
     * Export payments report.
     */
    private function exportPaymentsReport($university, $dateFrom, $dateTo, $format)
    {
        $payments = Payment::whereHas('application', function ($q) use ($university) {
            $q->where('university_id', $university->id);
        })->whereBetween('created_at', [$dateFrom, $dateTo])->get();

        $filename = "university_{$university->id}_payments_{$dateFrom->format('Ymd')}_to_{$dateTo->format('Ymd')}.{$format}";

        return response()->stream(function () use ($payments) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Transaction ID', 'Amount', 'Currency', 'Method', 'Status', 'Date']);
            
            foreach ($payments as $payment) {
                fputcsv($handle, [
                    $payment->transaction_id,
                    $payment->amount,
                    $payment->currency,
                    $payment->payment_method,
                    $payment->status,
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
     * Export students report.
     */
    private function exportStudentsReport($university, $dateFrom, $dateTo, $format)
    {
        $studentIds = Application::where('university_id', $university->id)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->pluck('student_id')
            ->unique();

        $students = Student::whereIn('id', $studentIds)->with('user')->get();

        $filename = "university_{$university->id}_students_{$dateFrom->format('Ymd')}_to_{$dateTo->format('Ymd')}.{$format}";

        return response()->stream(function () use ($students) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Nationality', 'Academic Level', 'Field', 'GPA']);
            
            foreach ($students as $student) {
                fputcsv($handle, [
                    $student->first_name . ' ' . $student->last_name,
                    $student->user ? $student->user->email : 'N/A',
                    $student->nationality,
                    $student->academic_level,
                    $student->field_of_study,
                    $student->gpa ?? 'N/A'
                ]);
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Export performance report.
     */
    private function exportPerformanceReport($university, $dateFrom, $dateTo, $format)
    {
        $metrics = [
            'Total Applications' => Application::where('university_id', $university->id)
                ->whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'Accepted' => Application::where('university_id', $university->id)
                ->where('status', 'accepted')
                ->whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'Rejected' => Application::where('university_id', $university->id)
                ->where('status', 'rejected')
                ->whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'Processing' => Application::where('university_id', $university->id)
                ->where('status', 'processing')
                ->whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'Avg Processing Time (days)' => $this->getAvgProcessingTime($university),
            'Acceptance Rate (%)' => $this->getAcceptanceRate($university),
        ];

        $filename = "university_{$university->id}_performance_{$dateFrom->format('Ymd')}_to_{$dateTo->format('Ymd')}.{$format}";

        return response()->stream(function () use ($metrics) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Metric', 'Value', 'Period']);
            
            foreach ($metrics as $metric => $value) {
                fputcsv($handle, [$metric, $value, 'Selected Period']);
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
    private function exportDemographicsReport($university, $dateFrom, $dateTo, $format)
    {
        $demographics = Application::where('university_id', $university->id)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->join('students', 'applications.student_id', '=', 'students.id')
            ->select('students.nationality', 
                DB::raw('COUNT(DISTINCT students.id) as total_students'),
                DB::raw('COUNT(*) as total_applications'),
                DB::raw('SUM(CASE WHEN applications.status = "accepted" THEN 1 ELSE 0 END) as accepted')
            )
            ->groupBy('students.nationality')
            ->get();

        $filename = "university_{$university->id}_demographics_{$dateFrom->format('Ymd')}_to_{$dateTo->format('Ymd')}.{$format}";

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

    /**
     * Get average processing time.
     */
    private function getAvgProcessingTime($university)
    {
        $avg = Application::where('university_id', $university->id)
            ->whereNotNull('submitted_at')
            ->whereNotNull('processed_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(DAY, submitted_at, processed_at)) as avg_days'))
            ->first();

        return $avg ? round($avg->avg_days, 1) : 0;
    }

    /**
     * Get acceptance rate.
     */
    private function getAcceptanceRate($university)
    {
        $total = Application::where('university_id', $university->id)->count();
        $accepted = Application::where('university_id', $university->id)
            ->where('status', 'accepted')
            ->count();

        return $total > 0 ? round(($accepted / $total) * 100, 2) : 0;
    }
}

