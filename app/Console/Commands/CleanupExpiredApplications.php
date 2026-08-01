<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Application;
use Carbon\Carbon;

class CleanupExpiredApplications extends Command
{
    protected $signature = 'app:cleanup-expired-applications
                            {--days=30 : Number of days after which draft applications expire}';
    protected $description = 'Clean up expired/pending applications that exceed the time limit';

    public function handle()
    {
        $days = $this->option('days');
        $cutoff = Carbon::now()->subDays($days);

        $this->info("Cleaning up applications not updated since {$cutoff->format('Y-m-d')}...");

        // Delete draft applications older than cutoff
        $expiredDrafts = Application::where('status', 'draft')
            ->where('created_at', '<', $cutoff)
            ->get();

        $draftCount = $expiredDrafts->count();
        foreach ($expiredDrafts as $application) {
            $application->delete();
        }
        $this->info("Deleted {$draftCount} expired draft applications.");

        // Mark pending_payment applications as failed if older than cutoff
        $expiredPayments = Application::where('status', 'pending_payment')
            ->where('created_at', '<', $cutoff)
            ->update([
                'status' => 'rejected',
                'payment_status' => 'failed',
                'processed_at' => now(),
                'university_feedback' => 'Application expired due to payment timeout.'
            ]);
        $this->info("Marked {$expiredPayments} pending payment applications as expired/rejected.");

        $this->info('Expired applications cleanup completed successfully.');

        return Command::SUCCESS;
    }
}

