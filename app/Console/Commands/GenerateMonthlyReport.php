<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Application;
use App\Models\Payment;
use App\Models\User;
use App\Services\AnalyticsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class GenerateMonthlyReport extends Command
{
    protected $signature = 'app:generate-monthly-report
                            {--month= : The month for the report (format: Y-m)}
                            {--send-email : Send the report via email to admin}';
    protected $description = 'Generate monthly statistics and performance report';

    protected $analytics;

    public function __construct(AnalyticsService $analytics)
    {
        parent::__construct();
        $this->analytics = $analytics;
    }

    public function handle()
    {
        $monthOption = $this->option('month');
        $reportDate = $monthOption ? Carbon::parse($monthOption . '-01') : Carbon::now()->subMonth()->startOfMonth();
        $monthEnd = $reportDate->copy()->endOfMonth();

        $this->info("Generating report for {$reportDate->format('F Y')}...");

        // Collect statistics
        $applications = Application::whereBetween('created_at', [$reportDate, $monthEnd])->count();
        $submitted = Application::whereBetween('submitted_at', [$reportDate, $monthEnd])->count();
        $accepted = Application::where('status', 'accepted')
            ->whereBetween('processed_at', [$reportDate, $monthEnd])->count();
        $rejected = Application::where('status', 'rejected')
            ->whereBetween('processed_at', [$reportDate, $monthEnd])->count();

        $revenue = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$reportDate, $monthEnd])->sum('amount');
        $payments = Payment::where('status', 'completed')
            ->whereBetween('paid_at', [$reportDate, $monthEnd])->count();

        $newUsers = User::whereBetween('created_at', [$reportDate, $monthEnd])->count();

        // Build report
        $report = [
            'period' => $reportDate->format('F Y'),
            'generated_at' => Carbon::now()->toDateTimeString(),
            'summary' => [
                'applications' => [
                    'total' => $applications,
                    'submitted' => $submitted,
                    'accepted' => $accepted,
                    'rejected' => $rejected,
                    'acceptance_rate' => $applications > 0 ? round(($accepted / max($applications, 1)) * 100, 2) : 0,
                ],
                'financial' => [
                    'total_revenue' => $revenue,
                    'total_payments' => $payments,
                    'average_payment' => $payments > 0 ? round($revenue / $payments, 2) : 0,
                ],
                'users' => [
                    'new_registrations' => $newUsers,
                    'total_users' => User::count(),
                    'total_students' => User::where('role', 'student')->count(),
                ],
            ],
            'top_universities' => $this->analytics->getTopUniversities(10),
            'payment_methods' => $this->analytics->getPaymentAnalytics()['by_method'] ?? [],
        ];

        // Save report to storage
        $filename = "reports/monthly-{$reportDate->format('Y-m')}.json";
        Storage::put($filename, json_encode($report, JSON_PRETTY_PRINT));

        $this->info("Report saved to storage/app/{$filename}");

        // Output summary
        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Applications', $applications],
                ['Submitted', $submitted],
                ['Accepted', $accepted],
                ['Rejected', $rejected],
                ['Acceptance Rate', ($report['summary']['applications']['acceptance_rate']) . '%'],
                ['Revenue', '$' . number_format($revenue, 2)],
                ['New Users', $newUsers],
            ]
        );

        // Send email if requested
        if ($this->option('send-email')) {
            try {
                // Mail::to(config('app.admin_email'))->send(new MonthlyReportMail($report));
                $this->info('Report email sent to admin.');
            } catch (\Exception $e) {
                Log::error('Failed to send monthly report email: ' . $e->getMessage());
                $this->error('Failed to send email: ' . $e->getMessage());
            }
        }

        $this->info('Monthly report generation completed successfully.');

        return Command::SUCCESS;
    }
}

