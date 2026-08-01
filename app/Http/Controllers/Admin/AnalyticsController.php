<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Student;
use App\Models\University;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    protected $analyticsService;
    
    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }
    
    public function index(Request $request)
    {
        $period = $request->get('period', 'month');
        $dateRange = $this->getDateRange($period);
        
        $data = [
            'overview' => $this->getOverview($dateRange),
            'applications' => $this->getApplicationAnalytics($dateRange),
            'payments' => $this->getPaymentAnalytics($dateRange),
            'demographics' => $this->getDemographicAnalytics(),
            'performance' => $this->getPerformanceMetrics($dateRange),
            'trends' => $this->getTrendData($dateRange)
        ];
        
        return view('admin.analytics.index', compact('data', 'period'));
    }
    
    private function getDateRange($period)
    {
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
        
        return ['start' => $start, 'end' => $end];
    }
    
    private function getOverview($dateRange)
    {
        return [
            'total_applications' => Application::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])->count(),
            'total_revenue' => Payment::where('status', 'completed')
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                ->sum('amount'),
            'active_students' => Student::whereHas('user', function($q) {
                $q->where('is_active', true);
            })->count(),
            'active_universities' => University::whereHas('user', function($q) {
                $q->where('is_active', true);
            })->count(),
            'conversion_rate' => $this->calculateConversionRate($dateRange),
            'average_processing_time' => $this->calculateAverageProcessingTime($dateRange)
        ];
    }
    
    private function calculateConversionRate($dateRange)
    {
        $applications = Application::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])->count();
        $approved = Application::where('status', 'accepted')
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->count();
            
        return $applications > 0 ? round(($approved / $applications) * 100, 2) : 0;
    }
    
    private function calculateAverageProcessingTime($dateRange)
    {
        $avg = Application::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->whereNotNull('processed_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, processed_at)) as avg_hours')
            ->first();
            
        return $avg ? round($avg->avg_hours, 1) : 0;
    }
    
    private function getApplicationAnalytics($dateRange)
    {
        return [
            'by_status' => Application::select('status', \DB::raw('count(*) as total'))
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray(),
            'by_month' => Application::select(
                    \DB::raw('MONTH(created_at) as month'),
                    \DB::raw('YEAR(created_at) as year'),
                    \DB::raw('count(*) as total')
                )
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                ->groupBy('year', 'month')
                ->orderBy('year')
                ->orderBy('month')
                ->get(),
            'by_country' => Application::join('students', 'applications.student_id', '=', 'students.id')
                ->select('students.nationality', \DB::raw('count(*) as total'))
                ->whereBetween('applications.created_at', [$dateRange['start'], $dateRange['end']])
                ->groupBy('students.nationality')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get()
        ];
    }
    
    private function getPaymentAnalytics($dateRange)
    {
        return [
            'total_revenue' => Payment::where('status', 'completed')
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                ->sum('amount'),
            'average_payment' => Payment::where('status', 'completed')
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                ->avg('amount'),
            'by_method' => Payment::select('payment_method', \DB::raw('count(*) as total'))
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                ->groupBy('payment_method')
                ->pluck('total', 'payment_method')
                ->toArray(),
            'daily_revenue' => Payment::select(
                    \DB::raw('DATE(created_at) as date'),
                    \DB::raw('SUM(amount) as total')
                )
                ->where('status', 'completed')
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                ->groupBy('date')
                ->orderBy('date')
                ->get()
        ];
    }
    
    private function getDemographicAnalytics()
    {
        return [
            'nationalities' => Student::select('nationality', \DB::raw('count(*) as total'))
                ->groupBy('nationality')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get(),
            'academic_levels' => Student::select('academic_level', \DB::raw('count(*) as total'))
                ->groupBy('academic_level')
                ->pluck('total', 'academic_level')
                ->toArray(),
            'age_distribution' => Student::select(
                    \DB::raw('FLOOR(DATEDIFF(NOW(), date_of_birth) / 365.25) as age'),
                    \DB::raw('count(*) as total')
                )
                ->groupBy('age')
                ->orderBy('age')
                ->get()
        ];
    }
    
    private function getPerformanceMetrics($dateRange)
    {
        $total = Application::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])->count();
        $processed = Application::whereNotNull('processed_at')
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->count();
            
        return [
            'processing_rate' => $total > 0 ? round(($processed / $total) * 100, 2) : 0,
            'university_engagement' => $this->getUniversityEngagement($dateRange),
            'student_retention' => $this->getStudentRetention($dateRange)
        ];
    }
    
    private function getUniversityEngagement($dateRange)
    {
        return University::withCount(['applications' => function($q) use ($dateRange) {
            $q->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
        }])
        ->having('applications_count', '>', 0)
        ->orderBy('applications_count', 'desc')
        ->limit(10)
        ->get();
    }
    
    private function getStudentRetention($dateRange)
    {
        // Students who submitted more than one application
        $activeStudents = Student::has('applications', '>', 1)->count();
        $totalStudents = Student::count();
        
        return $totalStudents > 0 ? round(($activeStudents / $totalStudents) * 100, 2) : 0;
    }
    
    private function getTrendData($dateRange)
    {
        return [
            'applications_trend' => Application::select(
                    \DB::raw('DATE(created_at) as date'),
                    \DB::raw('count(*) as total')
                )
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'revenue_trend' => Payment::select(
                    \DB::raw('DATE(created_at) as date'),
                    \DB::raw('SUM(amount) as total')
                )
                ->where('status', 'completed')
                ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                ->groupBy('date')
                ->orderBy('date')
                ->get()
        ];
    }
}