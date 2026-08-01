<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Payment;
use App\Models\User;
use App\Models\Student;
use App\Models\University;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Get dashboard summary statistics.
     */
    public function getDashboardSummary(): array
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        return [
            'total_users' => User::count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_universities' => User::where('role', 'university')->count(),
            'total_applications' => Application::count(),
            'new_users_today' => User::whereDate('created_at', $today)->count(),
            'new_applications_today' => Application::whereDate('created_at', $today)->count(),
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'revenue_this_month' => Payment::where('status', 'completed')
                ->whereDate('paid_at', '>=', $thisMonth)->sum('amount'),
            'applications_by_status' => $this->getApplicationsByStatus(),
            'monthly_trend' => $this->getMonthlyTrend(),
        ];
    }

    /**
     * Get application status distribution.
     */
    public function getApplicationsByStatus(): array
    {
        return Application::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    /**
     * Get monthly application and revenue trend.
     */
    public function getMonthlyTrend($months = 12): array
    {
        $data = [];
        $start = Carbon::now()->subMonths($months);

        for ($i = 0; $i < $months; $i++) {
            $date = $start->copy()->addMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();

            $data[] = [
                'month' => $date->format('Y-m'),
                'applications' => Application::whereBetween('created_at', [$monthStart, $monthEnd])->count(),
                'revenue' => Payment::where('status', 'completed')
                    ->whereBetween('paid_at', [$monthStart, $monthEnd])
                    ->sum('amount'),
                'registrations' => User::whereBetween('created_at', [$monthStart, $monthEnd])->count(),
            ];
        }

        return $data;
    }

    /**
     * Get student demographics data.
     */
    public function getStudentDemographics(): array
    {
        return [
            'by_country' => Student::select('country_of_residence', DB::raw('count(*) as total'))
                ->groupBy('country_of_residence')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get()
                ->toArray(),
            'by_academic_level' => Student::select('academic_level', DB::raw('count(*) as total'))
                ->groupBy('academic_level')
                ->pluck('total', 'academic_level')
                ->toArray(),
            'by_field' => Student::select('field_of_study', DB::raw('count(*) as total'))
                ->groupBy('field_of_study')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get()
                ->toArray(),
        ];
    }

    /**
     * Get application processing times.
     */
    public function getProcessingTimes(): array
    {
        $apps = Application::whereNotNull('submitted_at')
            ->whereNotNull('processed_at')
            ->select('id', 'submitted_at', 'processed_at', 'status')
            ->get();

        $times = $apps->map(function ($app) {
            return [
                'id' => $app->id,
                'hours' => $app->submitted_at->diffInHours($app->processed_at),
                'status' => $app->status,
            ];
        });

        return [
            'average_hours' => $times->avg('hours'),
            'min_hours' => $times->min('hours'),
            'max_hours' => $times->max('hours'),
            'by_status' => $times->groupBy('status')->map->avg('hours')->toArray(),
        ];
    }

    /**
     * Get payment method analytics.
     */
    public function getPaymentAnalytics(): array
    {
        $completedPayments = Payment::where('status', 'completed');

        return [
            'by_method' => $completedPayments->select('payment_method', DB::raw('count(*) as total'))
                ->groupBy('payment_method')
                ->pluck('total', 'payment_method')
                ->toArray(),
            'total_collected' => $completedPayments->sum('amount'),
            'average_amount' => $completedPayments->avg('amount'),
            'success_rate' => $this->getPaymentSuccessRate(),
        ];
    }

    /**
     * Get payment success rate.
     */
    public function getPaymentSuccessRate(): float
    {
        $total = Payment::count();
        if ($total === 0) return 0;

        $successful = Payment::where('status', 'completed')->count();
        return round(($successful / $total) * 100, 2);
    }

    /**
     * Get time-based analytics data for charts.
     */
    public function getTimeSeriesData(string $period = '30d'): array
    {
        $end = Carbon::now();
        $start = match ($period) {
            '7d' => Carbon::now()->subDays(7),
            '30d' => Carbon::now()->subDays(30),
            '90d' => Carbon::now()->subDays(90),
            '1y' => Carbon::now()->subYear(),
            default => Carbon::now()->subDays(30),
        };

        return [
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
            'registrations' => User::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('count(*) as total')
                )
                ->whereBetween('created_at', [$start, $end])
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
        ];
    }

    /**
     * Get top universities by application volume.
     */
    public function getTopUniversities(int $limit = 5): array
    {
        return University::withCount('applications')
            ->orderBy('applications_count', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    /**
     * Export analytics report as array.
     */
    public function generateReport(string $type = 'summary', $startDate = null, $endDate = null): array
    {
        $start = $startDate ? Carbon::parse($startDate) : Carbon::now()->startOfMonth();
        $end = $endDate ? Carbon::parse($endDate) : Carbon::now()->endOfMonth();

        return match ($type) {
            'summary' => $this->getDashboardSummary(),
            'applications' => $this->getApplicationReport($start, $end),
            'financial' => $this->getFinancialReport($start, $end),
            default => $this->getDashboardSummary(),
        };
    }

    /**
     * Get detailed application report.
     */
    protected function getApplicationReport(Carbon $start, Carbon $end): array
    {
        $applications = Application::whereBetween('created_at', [$start, $end]);

        return [
            'total' => $applications->count(),
            'submitted' => $applications->whereNotNull('submitted_at')->count(),
            'by_status' => $applications->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray(),
            'average_processing_time' => $applications->whereNotNull('processed_at')
                ->get()
                ->avg(fn($app) => $app->submitted_at?->diffInHours($app->processed_at)),
        ];
    }

    /**
     * Get financial report.
     */
    protected function getFinancialReport(Carbon $start, Carbon $end): array
    {
        $payments = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$start, $end]);

        return [
            'total_revenue' => $payments->sum('amount'),
            'total_transactions' => $payments->count(),
            'average_transaction' => $payments->avg('amount'),
            'by_method' => $payments->select('payment_method', DB::raw('count(*) as count'), DB::raw('SUM(amount) as total'))
                ->groupBy('payment_method')
                ->get()
                ->toArray(),
            'daily_average' => $payments->sum('amount') / max($start->diffInDays($end), 1),
        ];
    }

    /**
     * Cache analytics data for performance.
     */
    public function getCachedAnalytics(string $key, int $minutes = 60): mixed
    {
        return cache()->remember("analytics.{$key}", $minutes, function () use ($key) {
            return match ($key) {
                'summary' => $this->getDashboardSummary(),
                'demographics' => $this->getStudentDemographics(),
                'processing' => $this->getProcessingTimes(),
                'payment_analytics' => $this->getPaymentAnalytics(),
                default => null,
            };
        });
    }
}

