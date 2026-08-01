<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Student;
use App\Models\University;
use App\Models\Course;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $universities = University::all();
        $courses = Course::all();

        if ($students->isEmpty()) {
            $this->command->warn('No students found. Run DatabaseSeeder first.');
            return;
        }

        // Application statuses and their distribution
        $statusDistribution = [
            'draft' => 5,
            'pending_payment' => 8,
            'processing' => 6,
            'reviewed' => 4,
            'accepted' => 3,
            'rejected' => 4,
        ];

        $applicationCount = 0;
        $paymentCount = 0;

        foreach ($statusDistribution as $status => $count) {
            for ($i = 0; $i < $count; $i++) {
                $student = $students->random();
                $university = $universities->isNotEmpty() ? $universities->random() : null;
                $course = $courses->isNotEmpty() ? $courses->random() : null;

                $createdAt = Carbon::now()->subDays(rand(1, 60));
                $submittedAt = $status !== 'draft' ? $createdAt->copy()->addMinutes(rand(5, 60)) : null;
                $paymentVerifiedAt = null;
                $processedAt = null;
                $paymentStatus = 'pending';
                $transactionRef = null;

                if (in_array($status, ['processing', 'reviewed', 'accepted', 'rejected'])) {
                    $paymentVerifiedAt = $submittedAt ? $submittedAt->copy()->addHours(rand(1, 24)) : null;
                    $paymentStatus = 'verified';
                    $transactionRef = 'TXN-' . strtoupper(Str::random(12)) . '-' . time();
                }

                if (in_array($status, ['reviewed', 'accepted', 'rejected'])) {
                    $processedAt = $paymentVerifiedAt ? $paymentVerifiedAt->copy()->addDays(rand(1, 14)) : null;
                }

                $application = Application::create([
                    'student_id' => $student->id,
                    'university_id' => $university ? $university->id : null,
                    'application_reference' => 'APP-' . strtoupper(Str::random(10)),
                    'status' => $status,
                    'selected_courses' => $course ? json_encode([$course->id]) : null,
                    'preferred_countries' => json_encode(['US', 'UK', 'CA', 'FR', 'DE']),
                    'is_priority' => (bool) rand(0, 1),
                    'is_anonymous' => false,
                    'additional_notes' => 'Sample application note for testing.',
                    'submitted_at' => $submittedAt,
                    'payment_status' => $paymentStatus,
                    'payment_method' => $paymentStatus === 'verified' ? 'cm.mobile' : null,
                    'transaction_reference' => $transactionRef,
                    'mobile_number' => '+2376' . rand(10000000, 99999999),
                    'payment_confirmed_at' => $paymentVerifiedAt,
                    'payment_verified_at' => $paymentVerifiedAt,
                    'processed_at' => $processedAt,
                    'university_viewed_at' => in_array($status, ['reviewed', 'accepted', 'rejected']) ? $processedAt : null,
                    'university_feedback' => $status === 'accepted' ? 'Congratulations! Your application has been accepted.' : ($status === 'rejected' ? 'Thank you for your interest. Unfortunately, we cannot offer you a place at this time.' : null),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $applicationCount++;

                // Create payment record for non-draft applications
                if ($status !== 'draft') {
                    $fee = 50.00;
                    $priorityFee = $application->is_priority ? 10.00 : 0;

                    $payment = Payment::create([
                        'application_id' => $application->id,
                        'amount' => $fee + $priorityFee,
                        'currency' => 'USD',
                        'payment_method' => ['cm.mobile', 'cm.card', 'cm.ussd', 'orange_money', 'mtn_money'][rand(0, 4)],
                        'transaction_id' => $transactionRef ?? 'TXN-' . strtoupper(Str::random(12)),
                        'status' => $paymentStatus === 'verified' ? 'completed' : 'pending',
                        'payment_details' => json_encode([
                            'channel' => 'cm.mobile',
                            'phone' => '+2376' . rand(10000000, 99999999),
                            'note' => 'Auto-generated test payment'
                        ]),
                        'paid_at' => $paymentVerifiedAt,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);

                    $paymentCount++;
                }
            }
        }

        $this->command->info("Seeded {$applicationCount} applications and {$paymentCount} payments across all statuses.");
    }
}

