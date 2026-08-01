<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Artisan inspire command
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Quick status check
Artisan::command('app:status', function () {
    $this->newLine();
    $this->info('╔══════════════════════════════════════╗');
    $this->info('║   Scholarship System - Status        ║');
    $this->info('╚══════════════════════════════════════╝');
    $this->newLine();
    
    $this->line('📊 <fg=white>Application Status</>');
    $this->table(
        ['Metric', 'Value'],
        [
            ['Total Users', \App\Models\User::count()],
            ['Total Applications', \App\Models\Application::count()],
            ['Total Payments', \App\Models\Payment::count()],
            ['Total Revenue', '$' . number_format(\App\Models\Payment::where('status', 'completed')->sum('amount'), 2)],
            ['Pending Applications', \App\Models\Application::where('status', 'pending_payment')->count()],
            ['Accepted', \App\Models\Application::where('status', 'accepted')->count()],
        ]
    );
    
    $this->newLine();
    $this->line('🛠️  <fg=white>Available Commands</>');
    $this->line('  • <fg=yellow>php artisan app:status</>             - Show system status');
    $this->line('  • <fg=yellow>php artisan session:clean</>          - Clean expired sessions');
    $this->line('  • <fg=yellow>php artisan app:cleanup-expired-applications</> - Clean expired drafts');
    $this->line('  • <fg=yellow>php artisan app:send-application-reminders</>  - Send reminders');
    $this->line('  • <fg=yellow>php artisan app:process-pending-applications</> - Process pending');
    $this->line('  • <fg=yellow>php artisan app:sync-university-data</>    - Sync university data');
    $this->line('  • <fg=yellow>php artisan app:generate-monthly-report</>  - Generate monthly report');
    $this->newLine();
})->purpose('Show system status and available commands');

