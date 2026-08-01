<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Application;
use App\Models\Notification;
use Carbon\Carbon;

class ProcessPendingApplications extends Command
{
    protected $signature = 'app:process-pending-applications
                            {--auto-accept : Automatically accept reviewed applications}
                            {--days=14 : Days threshold for auto-processing}';
    protected $description = 'Process pending applications by triggering actions based on status';

    public function handle()
    {
        $days = $this->option('days');
        $autoAccept = $this->option('auto-accept');
        $cutoff = Carbon::now()->subDays($days);

        $this->info('Processing pending applications...');

        // 1. Move reviewed applications to processed
        $reviewedApps = Application::where('status', 'reviewed')
            ->where('processed_at', '<', $cutoff)
            ->get();

        foreach ($reviewedApps as $app) {
            if ($autoAccept) {
                $app->update([
                    'status' => 'accepted',
                    'university_feedback' => 'Application auto-accepted due to processing timeout.',
                ]);
            } else {
                Notification::send(
                    $app->student->user_id,
                    'Application Pending Decision',
                    "Your application {$app->application_reference} has been reviewed and awaits a decision.",
                    'status',
                    ['application_id' => $app->id]
                );
            }
        }

        $this->info("Processed {$reviewedApps->count()} reviewed applications.");

        // 2. Verify pending payments older than cutoff
        $pendingPayments = Application::where('payment_status', 'pending')
            ->where('status', 'pending_payment')
            ->where('created_at', '<', $cutoff)
            ->update(['status' => 'rejected', 'payment_status' => 'failed']);

        $this->info("Marked {$pendingPayments} expired pending payments as failed.");

        // 3. Check for stale payment verifications
        $staleProcessing = Application::where('status', 'processing')
            ->whereNull('processed_at')
            ->where('payment_verified_at', '<', Carbon::now()->subDays(3))
            ->get();

        foreach ($staleProcessing as $app) {
            $app->update(['status' => 'reviewed']);
            Notification::send(
                $app->student->user_id,
                'Application Ready for Review',
                "Your application {$app->application_reference} is now in review.",
                'status',
                ['application_id' => $app->id]
            );
        }

        $this->info("Updated {$staleProcessing->count()} stale processing applications.");

        $this->info('Pending applications processing completed.');

        return Command::SUCCESS;
    }
}

