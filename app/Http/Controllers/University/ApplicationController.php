<?php
// app/Http/Controllers/University/ApplicationController.php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApplicationStatusUpdate;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications for the university.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $university = Auth::user()->university;
        
        $query = Application::where('university_id', $university->id)
            ->with(['student', 'student.user', 'documents', 'payment']);

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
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
                  });
            });
        }

        // Sort
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $applications = $query->paginate(15);

        // Status counts
        $statusCounts = Application::where('university_id', $university->id)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('university.applications.index', compact('applications', 'statusCounts'));
    }

    /**
     * Display the specified application.
     *
     * @param  Application  $application
     * @return \Illuminate\View\View
     */
    public function show(Application $application)
    {
        $this->authorize('view', $application);
        
        $application->load(['student', 'student.user', 'documents', 'payment']);
        
        // Get application timeline
        $timeline = $this->getApplicationTimeline($application);

        return view('university.applications.show', compact('application', 'timeline'));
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
        $this->authorize('update', $application);

        $request->validate([
            'status' => 'required|in:reviewed,accepted,rejected',
            'university_feedback' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $application->update([
                'status' => $request->status,
                'university_feedback' => $request->university_feedback,
                'processed_at' => now(),
                'university_viewed_at' => now()
            ]);

            // Send email notification
            try {
                Mail::to($application->student->user->email)
                    ->send(new ApplicationStatusUpdate($application));
            } catch (\Exception $e) {
                // Log error but continue
            }

            DB::commit();

            return redirect()->route('university.applications.show', $application)
                ->with('success', 'Application status updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Update failed: ' . $e->getMessage());
        }
    }

    /**
     * Download document.
     *
     * @param  Document  $document
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadDocument(Document $document)
    {
        $this->authorize('view', $document->application);
        
        $path = storage_path('app/public/' . $document->path);
        
        if (!file_exists($path)) {
            return back()->with('error', 'File not found.');
        }

        return response()->download($path);
    }

    /**
     * Export applications to CSV.
     *
     * @param  Request  $request
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function exportApplications(Request $request)
    {
        $university = Auth::user()->university;
        
        $query = Application::where('university_id', $university->id)
            ->with(['student', 'student.user', 'payment']);

        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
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
                'Student',
                'Email',
                'Nationality',
                'Academic Level',
                'Field of Study',
                'Status',
                'Submitted Date',
                'Payment Status'
            ]);

            // Data
            foreach ($applications as $application) {
                fputcsv($handle, [
                    $application->application_reference,
                    $application->student->first_name . ' ' . $application->student->last_name,
                    $application->student->user->email,
                    $application->student->nationality,
                    $application->student->academic_level,
                    $application->student->field_of_study,
                    $application->status,
                    $application->submitted_at ? $application->submitted_at->format('Y-m-d H:i') : 'N/A',
                    $application->payment_status
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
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

        if ($application->submitted_at) {
            $timeline[] = [
                'date' => $application->submitted_at,
                'title' => 'Application Submitted',
                'description' => 'Student submitted the application.',
                'icon' => 'fa-paper-plane',
                'color' => 'primary'
            ];
        }

        if ($application->payment_verified_at) {
            $timeline[] = [
                'date' => $application->payment_verified_at,
                'title' => 'Payment Verified',
                'description' => 'Payment has been confirmed.',
                'icon' => 'fa-check-circle',
                'color' => 'success'
            ];
        }

        if ($application->university_viewed_at) {
            $timeline[] = [
                'date' => $application->university_viewed_at,
                'title' => 'Application Reviewed',
                'description' => 'University has reviewed the application.',
                'icon' => 'fa-eye',
                'color' => 'info'
            ];
        }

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