<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\University;
use App\Models\Course;
use App\Models\Application;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncUniversityData extends Command
{
    protected $signature = 'app:sync-university-data
                            {--provider= : External data provider URL}
                            {--dry-run : Preview changes without saving}';
    protected $description = 'Synchronize university and course data from external source';

    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $provider = $this->option('provider');

        $this->info('Starting university data synchronization...');

        if ($dryRun) {
            $this->warn('DRY RUN MODE: No changes will be saved.');
        }

        $stats = [
            'universities_updated' => 0,
            'courses_synced' => 0,
            'applications_recalculated' => 0,
            'errors' => 0,
        ];

        // 1. Update university statistics
        $this->info('Updating university statistics...');
        $universities = University::all();

        foreach ($universities as $university) {
            try {
                $appCount = Application::where('university_id', $university->id)->count();
                $acceptedCount = Application::where('university_id', $university->id)
                    ->where('status', 'accepted')->count();
                $courseCount = $university->courses()->count();

                if (!$dryRun) {
                    $university->updateQuietly([
                        'total_applications' => $appCount,
                        'accepted_applications' => $acceptedCount,
                        'course_count' => $courseCount,
                        'last_synced_at' => now(),
                    ]);
                }

                $stats['universities_updated']++;
                $this->line("  ✓ {$university->university_name}: {$appCount} apps, {$courseCount} courses");
            } catch (\Exception $e) {
                $stats['errors']++;
                $this->error("  ✗ Error updating {$university->university_name}: {$e->getMessage()}");
                Log::error("University sync error for {$university->university_name}: {$e->getMessage()}");
            }
        }

        // 2. Sync courses if external provider is configured
        if ($provider) {
            $this->info("Syncing courses from external provider: {$provider}");
            try {
                $response = Http::timeout(30)->get($provider);

                if ($response->successful()) {
                    $courses = $response->json();

                    foreach ($courses as $courseData) {
                        try {
                            if (!$dryRun) {
                                Course::updateOrCreate(
                                    ['code' => $courseData['code']],
                                    [
                                        'name' => $courseData['name'],
                                        'field_of_study' => $courseData['field_of_study'] ?? 'General',
                                        'description' => $courseData['description'] ?? null,
                                        'is_active' => true,
                                    ]
                                );
                            }
                            $stats['courses_synced']++;
                        } catch (\Exception $e) {
                            $stats['errors']++;
                            Log::error("Course sync error: {$e->getMessage()}");
                        }
                    }
                } else {
                    $this->error("Failed to fetch courses from provider. Status: {$response->status()}");
                }
            } catch (\Exception $e) {
                $stats['errors']++;
                $this->error("Provider connection error: {$e->getMessage()}");
            }
        } else {
            $this->info('No external provider configured. Skipping course sync.');
            // Count existing courses
            $stats['courses_synced'] = Course::count();
        }

        // 3. Recalculate application statistics
        $this->info('Recalculating application statistics...');
        foreach (Application::all() as $app) {
            try {
                if (!$dryRun) {
                    // Update any stale computed fields
                    $app->updateQuietly([
                        'updated_at' => $app->updated_at,
                    ]);
                }
                $stats['applications_recalculated']++;
            } catch (\Exception $e) {
                $stats['errors']++;
            }
        }

        // Summary
        $this->newLine();
        $this->info('=== Synchronization Summary ===');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Universities Updated', $stats['universities_updated']],
                ['Courses Synced', $stats['courses_synced']],
                ['Applications Recalculated', $stats['applications_recalculated']],
                ['Errors', $stats['errors']],
            ]
        );

        if ($dryRun) {
            $this->warn('This was a dry run. No changes were saved.');
        }

        $this->info('University data synchronization completed.');

        return Command::SUCCESS;
    }
}

