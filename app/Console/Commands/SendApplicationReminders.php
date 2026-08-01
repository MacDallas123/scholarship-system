<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Application;
use App\Models\Notification;
use Carbon\Carbon;

class SendApplicationReminders extends Command
{
    protected $signature = 'app:send-application-reminders
                            {--days=3 : Days after which to send reminder for pending applications}
                            {--channel=notification : Channel to send (notification/email/both)}';
    protected $description = 'Send reminders to students with incomplete or pending applications';

    public function handle()
    {
        $days = (int) $this->option('days');
        $channel = $this->option('channel');
        $cutoff = Carbon::now()->subDays($days);

        $this->info("Sending reminders for applications pending for more than {$days} days...");

        $remindersSent = 0;

        // 1. Remind students with draft applications
        $draftApps = Application::where('status', 'draft')
            ->where('created_at', '<', $cutoff)
            ->with('student.user')
            ->get();

        foreach ($draftApps as $app) {
            $this->sendReminder($app, 'incomplete', $channel);
            $remindersSent++;
        }

        $this->info("Sent {$remindersSent} draft application reminders.");

        // 2. Remind students with pending payment
        $pendingPayment = Application::where('status', 'pending_payment')
            ->where('created_at', '<', $cutoff)
            ->with('student.user')
            ->get();

        $paymentReminders = 0;
        foreach ($pendingPayment as $app) {
            $this->sendReminder($app, 'payment', $channel);
            $paymentReminders++;
        }

        $this->info("Sent {$paymentReminders} payment reminders.");

        $this->info("Total reminders sent: " . ($remindersSent + $paymentReminders));

        return Command::SUCCESS;
    }

    /**
     * Send a reminder for the given application.
     */
    protected function sendReminder(Application $app, string $type, string $channel): void
    {
        $userId = $app->student->user_id;

        if ($type === 'incomplete') {
            $title = 'Complete Your Application';
            $message = "Your application {$app->application_reference} is still incomplete. Complete it now to be considered for scholarships.";
        } else {
            $title = 'Pending Payment Reminder';
            $message = "Your application {$app->application_reference} requires payment to be processed. Please complete the payment to proceed.";
        }

        // Send notification (always)
        if (in_array($channel, ['notification', 'both'])) {
            Notification::send($userId, $title, $message, 'reminder', [
                'application_id' => $app->id,
                'reminder_type' => $type,
            ]);
        }

        // Send email
        if (in_array($channel, ['email', 'both'])) {
            try {
                // \Mail::to($app->student->user->email)->send(new ApplicationReminder($app, $type));
                // Email sending logic - implement if needed
                \Illuminate\Support\Facades\Log::info("Reminder email would be sent to {$app->student->user->email} for application {$app->application_reference}");
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to send reminder email: " . $e->getMessage());
            }
        }
    }
}

