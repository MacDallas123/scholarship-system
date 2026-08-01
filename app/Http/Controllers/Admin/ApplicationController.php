<?php
// app/Http/Controllers/Admin/ApplicationController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Notification;
use App\Models\Payment;
use App\Mail\ApplicationConfirmation;
use App\Mail\PaymentPending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Application::with(['student', 'student.user', 'university', 'payment']);

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status') && $request->payment_status != 'all') {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('application_reference', 'LIKE', "%{$search}%")
                  ->orWhereHas('student', function($s) use ($search) {
                      $s->where('first_name', 'LIKE', "%{$search}%")
                        ->orWhere('last_name', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('student.user', function($u) use ($search) {
                      $u->where('email', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('university', function($u) use ($search) {
                      $u->where('university_name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $applications = $query->latest()->paginate(20);

        // Status counts for filter
        $statusCounts = Application::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $paymentStatusCounts = Application::select('payment_status', DB::raw('count(*) as total'))
            ->groupBy('payment_status')
            ->pluck('total', 'payment_status')
            ->toArray();

        return view('admin.applications.index', compact('applications', 'statusCounts', 'paymentStatusCounts'));
    }

    /**
     * Display the specified application.
     *
     * @param  Application  $application
     * @return \Illuminate\View\View
     */
    public function show(Application $application)
    {
        $application->load(['student', 'student.user', 'university', 'documents', 'payment']);
        
        // Get application timeline
        $timeline = $this->getApplicationTimeline($application);

        return view('admin.applications.show', compact('application', 'timeline'));
    }

    /**
     * Show payment verification form.
     *
     * @param  Application  $application
     * @return \Illuminate\View\View
     */
    public function showPaymentVerification(Application $application)
    {
        return view('admin.applications.verify-payment', compact('application'));
    }

    /**
     * Verify payment for an application.
     *
     * @param  Request  $request
     * @param  Application  $application
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verifyPayment(Request $request, Application $application)
    {
        $request->validate([
            'transaction_reference' => 'required|string',
            'payment_status' => 'required|in:verified,failed'
        ]);

        try {
            DB::beginTransaction();

            $application->update([
                'transaction_reference' => $request->transaction_reference,
                'payment_status' => $request->payment_status,
                'payment_confirmed_at' => $request->payment_status === 'verified' ? now() : null,
                'status' => $request->payment_status === 'verified' ? 'processing' : 'rejected'
            ]);

            // Update or create payment record
            $payment = Payment::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'amount' => 50.00,
                    'currency' => 'USD',
                    'payment_method' => $application->payment_method ?? 'manual',
                    'transaction_id' => $request->transaction_reference,
                    'status' => $request->payment_status === 'verified' ? 'completed' : 'failed',
                    'paid_at' => $request->payment_status === 'verified' ? now() : null
                ]
            );

            if ($request->payment_status === 'verified') {
                // Send confirmation email
                try {
                    Mail::to($application->student->user->email)
                        ->send(new ApplicationConfirmation($application));
                } catch (\Exception $e) {
                    // Log error but continue
                }

                // Create notification
                Notification::send(
                    $application->student->user_id,
                    'Payment Verified',
                    'Your payment for application ' . $application->application_reference . ' has been verified.',
                    'payment',
                    ['application_id' => $application->id]
                );

                $message = '✅ Payment verified and confirmation email sent!';
            } else {
                $message = '❌ Payment marked as failed.';
            }

            DB::commit();

            return redirect()->route('admin.applications.show', $application)
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }

    /**
     * Update application status.
     *
     * @param  Request  $request
     * @param  Application  $application
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:processing,reviewed,accepted,rejected',
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        try {
            $application->update([
                'status' => $request->status,
                'admin_notes' => $request->admin_notes,
                'processed_at' => now()
            ]);

            // Send notification to student
            Notification::send(
                $application->student->user_id,
                'Application Status Updated',
                'Your application ' . $application->application_reference . ' status has been updated to ' . ucfirst($request->status),
                'status',
                ['application_id' => $application->id]
            );

            return redirect()->route('admin.applications.show', $application)
                ->with('success', 'Application status updated successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update status: ' . $e->getMessage());
        }
    }

    /**
     * Bulk update application status.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function bulkStatusUpdate(Request $request)
    {
        $request->validate([
            'application_ids' => 'required|array',
            'status' => 'required|string|in:processing,reviewed,accepted,rejected'
        ]);

        try {
            Application::whereIn('id', $request->application_ids)->update([
                'status' => $request->status,
                'processed_at' => now()
            ]);

            return redirect()->route('admin.applications.index')
                ->with('success', count($request->application_ids) . ' applications updated successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update applications: ' . $e->getMessage());
        }
    }

    /**
     * Export applications.
     *
     * @param  Request  $request
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function export(Request $request)
    {
        $query = Application::with(['student', 'student.user', 'university', 'payment']);

        // Apply filters
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $applications = $query->get();

        $filename = 'applications_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($applications) {
            $handle = fopen('php://output', 'w');

            // Headers
            fputcsv($handle, [
                'Reference',
                'Student Name',
                'Email',
                'Phone',
                'University',
                'Status',
                'Payment Status',
                'Amount',
                'Submitted Date',
                'Payment Date'
            ]);

            // Data
            foreach ($applications as $application) {
                fputcsv($handle, [
                    $application->application_reference,
                    $application->student->first_name . ' ' . $application->student->last_name,
                    $application->student->user->email,
                    $application->student->phone_number,
                    $application->university->university_name ?? 'N/A',
                    $application->status,
                    $application->payment_status,
                    $application->payment->amount ?? '0.00',
                    $application->submitted_at ? $application->submitted_at->format('Y-m-d H:i') : 'N/A',
                    $application->payment->paid_at ?? 'N/A'
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Download a document.
     *
     * @param  \App\Models\Document  $document
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadDocument(\App\Models\Document $document)
    {
        try {
            $path = storage_path('app/public/' . $document->path);
            
            if (!file_exists($path)) {
                return back()->with('error', 'File not found.');
            }

            return response()->download($path, $document->name . '.' . pathinfo($document->path, PATHINFO_EXTENSION));

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Admin document download error: ' . $e->getMessage());
            return back()->with('error', 'Unable to download document.');
        }
    }

    /**
     * Get application timeline.
     *
     * @param  Application  $application
     * @return \Illuminate\Support\Collection
     */
    private function getApplicationTimeline($application)
    {
        $timeline = [];

        // Application submitted
        if ($application->submitted_at) {
            $timeline[] = [
                'date' => $application->submitted_at,
                'title' => 'Application Submitted',
                'description' => 'Student submitted the application.',
                'icon' => 'fa-paper-plane',
                'color' => 'primary'
            ];
        }

        // Payment verified
        if ($application->payment_verified_at) {
            $timeline[] = [
                'date' => $application->payment_verified_at,
                'title' => 'Payment Verified',
                'description' => 'Payment has been confirmed.',
                'icon' => 'fa-check-circle',
                'color' => 'success'
            ];
        }

        // Application reviewed
        if ($application->university_viewed_at) {
            $timeline[] = [
                'date' => $application->university_viewed_at,
                'title' => 'Application Reviewed',
                'description' => 'University has reviewed the application.',
                'icon' => 'fa-eye',
                'color' => 'info'
            ];
        }

        // Decision made
        if ($application->processed_at) {
            $status = $application->status;
            $timeline[] = [
                'date' => $application->processed_at,
                'title' => 'Decision Made: ' . ucfirst($status),
                'description' => $application->university_feedback ?? 'No additional feedback provided.',
                'icon' => $status === 'accepted' ? 'fa-check' : 'fa-times',
                'color' => $status === 'accepted' ? 'success' : 'danger'
            ];
        }

        return collect($timeline)->sortBy('date')->values();
    }
}