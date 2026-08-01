<?php
// app/Http/Controllers/Student/ApplicationController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Student;
use App\Models\University;
use App\Models\Course;
use App\Models\Country;
use App\Models\Document;
use App\Models\Payment;
use App\Services\NotchPayService;
use App\Services\FileUploadService;
use App\Services\NotificationService;
use App\Mail\ApplicationConfirmation;
use App\Mail\PaymentPending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class ApplicationController extends Controller
{
    protected $fileUploadService;
    protected $notificationService;
    protected $notchPayService;

    public function __construct(
        FileUploadService $fileUploadService,
        NotificationService $notificationService,
        NotchPayService $notchPayService
    ) {
        $this->fileUploadService = $fileUploadService;
        $this->notificationService = $notificationService;
        $this->notchPayService = $notchPayService;
    }

    /**
     * Display a listing of the student's applications.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request = null)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('student.dashboard')
                ->with('info', 'Please complete your profile first.');
        }

        $query = Application::where('student_id', $student->id)
            ->with(['university', 'payment', 'documents']);

        if ($request) {
            if ($request->has('status') && $request->status != 'all') {
                $query->where('status', $request->status);
            }

            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('application_reference', 'LIKE', "%{$search}%")
                    ->orWhereHas('university', function($u) use ($search) {
                        $u->where('university_name', 'LIKE', "%{$search}%");
                    });
                });
            }
        }

        $applications = $query->latest()->paginate(10);
        
        $statusCounts = Application::where('student_id', $student->id)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return view('student.applications.index', compact('applications', 'statusCounts'));
    }

    /**
     * Show the application create form.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        try {
            $universities = University::with('user', 'courses')
                ->whereHas('user', function($q) {
                    $q->where('is_active', true);
                })
                ->get();
            
            $courses = Course::where('is_active', true)->get();
            $countries = Country::where('is_active', true)->get();
            
            $applicationFee = \App\Models\Setting::where('key', 'application_fee')->first();
            $fee = $applicationFee ? $applicationFee->value : 50;

            $student = Auth::user()->student;
            $previousApplication = null;
            if ($student) {
                $previousApplication = Application::where('student_id', $student->id)
                    ->latest()
                    ->first();
            }

            return view('student.applications.create', compact(
                'universities',
                'courses',
                'countries',
                'fee',
                'previousApplication'
            ));

        } catch (\Exception $e) {
            Log::error('Application create error: ' . $e->getMessage());
            return redirect()->route('student.dashboard')
                ->with('error', 'Unable to load application form. Please try again.');
        }
    }

    /**
     * Store a newly created application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->validateApplication($request);
            
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            DB::beginTransaction();

            // Create or update student profile
            $student = $this->getOrCreateStudent($request);

            // Save languages_spoken as JSON array if it's a scalar string
            $languagesSpoken = $request->languages_spoken;
            if ($languagesSpoken && !is_array($languagesSpoken)) {
                $languagesSpoken = [$languagesSpoken];
            }
            
            // Update student with array fields properly handled
            $student->update([
                'languages_spoken' => $languagesSpoken,
            ]);

            // Create application - wrap scalar values for JSON columns
            $selectedCourses = $request->selected_courses;
            $preferredCountries = $request->preferred_countries;

            $application = Application::create([
                'student_id' => $student->id,
                'university_id' => $request->university_id,
                'selected_courses' => $selectedCourses ? (is_array($selectedCourses) ? $selectedCourses : [$selectedCourses]) : null,
                'preferred_countries' => $preferredCountries ? (is_array($preferredCountries) ? $preferredCountries : [$preferredCountries]) : null,
                'is_priority' => $request->is_priority ?? false,
                'additional_requirements' => $request->additional_requirements,
                'is_anonymous' => $request->is_anonymous ?? false,
                'additional_notes' => $request->additional_notes,
                'submitted_at' => now()
            ]);

            // Handle document uploads
            if ($request->hasFile('documents')) {
                $this->uploadDocuments($request, $application);
            }

            // Get application fee
            $fee = \App\Models\Setting::where('key', 'application_fee')->first();
            $amount = $fee ? (float) $fee->value : 50;

            // Apply priority fee if selected
            if ($request->is_priority) {
                $amount += 10;
            }

            // Store payment method and mobile number on application
            $paymentMethod = $request->payment_method ?? 'cm.mobile';
            $mobileNumber = $request->mobile_number;

            if (in_array($paymentMethod, ['cm.mobile', 'cm.ussd', 'orange_money', 'mtn_money'])) {
                $application->update([
                    'payment_method' => $paymentMethod,
                    'mobile_number' => $mobileNumber
                ]);
            } else {
                $application->update([
                    'payment_method' => $paymentMethod
                ]);
            }

            // Determine payment channel based on selected method
            $channel = $this->getPaymentChannel($paymentMethod);
            
            // Initialize Notch Pay payment
            $paymentOptions = [];

            // Add phone number for mobile money or USSD
            if (in_array($paymentMethod, ['cm.mobile', 'cm.ussd', 'orange_money', 'mtn_money']) && $mobileNumber) {
                $paymentOptions['phone_number'] = $mobileNumber;
            }

            // Add return URL for callback
            $paymentOptions['return_url'] = route('payment.callback');

            $paymentResult = $this->notchPayService->initializePayment(
                $application,
                $amount,
                $channel,
                $paymentOptions
            );

            if (!$paymentResult['success']) {
                throw new \Exception('Payment initialization failed: ' . ($paymentResult['error'] ?? 'Unknown error'));
            }

            // Update application with payment reference
            $application->update([
                'transaction_reference' => $paymentResult['reference'],
                'payment_status' => 'pending',
                'status' => 'pending_payment'
            ]);

            // Create payment record
            Payment::create([
                'application_id' => $application->id,
                'amount' => $amount,
                'currency' => 'XAF',
                'payment_method' => 'notchpay_' . $channel,
                'transaction_id' => $paymentResult['reference'],
                'status' => 'pending',
                'payment_details' => [
                    'channel' => $channel,
                    'authorization_url' => $paymentResult['authorization_url']
                ]
            ]);

            DB::commit();

            // Send payment pending notification
            try {
                Mail::to($student->user->email)
                    ->send(new PaymentPending($application));
            } catch (\Exception $e) {
                Log::error('Failed to send payment pending email: ' . $e->getMessage());
            }

            // Redirect to payment processing page
            return redirect()->route('payment.processing', [
                'reference' => $paymentResult['reference']
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Application submission failed: ' . $e->getMessage());
            
            return back()->with('error', 'Application submission failed: ' . $e->getMessage())
                        ->withInput();
        }
    }

    /**
     * Display the specified application.
     *
     * @param  \App\Models\Application  $application
     * @return \Illuminate\View\View
     */
    public function show(Application $application)
    {
        try {
            $this->authorize('view', $application);
            
            $application->load(['student', 'university', 'payment', 'documents']);
            
            // Check payment status via Notch Pay if pending
            if ($application->payment_status === 'pending' && $application->transaction_reference) {
                $status = $this->notchPayService->getPaymentStatus($application->transaction_reference);
                
                if ($status['success'] && isset($status['transaction'])) {
                    $transaction = $status['transaction'];
                    $transactionStatus = is_array($transaction) ? ($transaction['status'] ?? '') : ($transaction->status ?? '');
                    
                    if ($transactionStatus === 'complete' || $transactionStatus === 'completed') {
                        $application->update([
                            'payment_status' => 'verified',
                            'payment_confirmed_at' => now(),
                            'status' => 'processing'
                        ]);
                    }
                }
            }
            
            return view('student.applications.show', compact('application'));

        } catch (\Exception $e) {
            Log::error('Application show error: ' . $e->getMessage());
            return redirect()->route('student.applications.index')
                ->with('error', 'Unable to load application details.');
        }
    }

    /**
     * Check payment status via AJAX.
     *
     * @param  \App\Models\Application  $application
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkPaymentStatus(Application $application)
    {
        try {
            $this->authorize('view', $application);
            
            // Verify with Notch Pay if payment is pending
            if ($application->payment_status === 'pending' && $application->transaction_reference) {
                $status = $this->notchPayService->getPaymentStatus($application->transaction_reference);
                
                if ($status['success'] && isset($status['transaction'])) {
                    $transaction = $status['transaction'];
                    $transactionStatus = is_array($transaction) ? ($transaction['status'] ?? '') : ($transaction->status ?? '');
                    
                    if ($transactionStatus === 'complete' || $transactionStatus === 'completed') {
                        $application->update([
                            'payment_status' => 'verified',
                            'payment_confirmed_at' => now(),
                            'status' => 'processing'
                        ]);
                        
                        // Update payment record
                        Payment::where('application_id', $application->id)
                            ->update([
                                'status' => 'completed',
                                'paid_at' => now()
                            ]);
                        
                        // Send confirmation email
                        try {
                            Mail::to($application->student->user->email)
                                ->send(new ApplicationConfirmation($application));
                        } catch (\Exception $e) {
                            Log::error('Failed to send confirmation email: ' . $e->getMessage());
                        }
                    }
                }
            }
            
            return response()->json([
                'payment_status' => $application->payment_status,
                'transaction_reference' => $application->transaction_reference,
                'payment_confirmed_at' => $application->payment_confirmed_at,
                'status' => $application->status,
                'message' => $application->payment_status === 'verified' 
                    ? 'Payment verified on ' . ($application->payment_confirmed_at ? $application->payment_confirmed_at->format('F d, Y H:i') : '')
                    : ($application->payment_status === 'pending' ? 'Payment pending verification' : 'Payment failed')
            ]);

        } catch (\Exception $e) {
            Log::error('Payment status check error: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to check payment status'], 500);
        }
    }

    /**
     * Show the form for editing the specified application.
     *
     * @param  \App\Models\Application  $application
     * @return \Illuminate\View\View
     */
    public function edit(Application $application)
    {
        try {
            $this->authorize('update', $application);
            
            if (!in_array($application->status, ['draft', 'pending_payment'])) {
                return back()->with('error', 'Cannot edit application at this stage.');
            }

            $universities = University::with('user', 'courses')
                ->whereHas('user', function($q) {
                    $q->where('is_active', true);
                })
                ->get();
            
            $courses = Course::where('is_active', true)->get();
            $countries = Country::where('is_active', true)->get();

            return view('student.applications.edit', compact('application', 'universities', 'courses', 'countries'));

        } catch (\Exception $e) {
            Log::error('Application edit error: ' . $e->getMessage());
            return redirect()->route('student.applications.index')
                ->with('error', 'Unable to edit application.');
        }
    }

    /**
     * Update the specified application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Application  $application
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Application $application)
    {
        try {
            $this->authorize('update', $application);

            if (!in_array($application->status, ['draft', 'pending_payment'])) {
                return back()->with('error', 'Cannot update application at this stage.');
            }

            $validator = $this->validateApplication($request, true);
            
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            DB::beginTransaction();

            // Update student profile
            $student = $application->student;
            $student->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'date_of_birth' => $request->date_of_birth,
                'nationality' => $request->nationality,
                'country_of_residence' => $request->country_of_residence,
                'phone_number' => $request->phone_number,
                'address' => $request->address,
                'academic_level' => $request->academic_level,
                'field_of_study' => $request->field_of_study,
                'institution_name' => $request->institution_name,
                'gpa' => $request->gpa,
                'academic_achievements' => $request->academic_achievements,
                'professional_experience' => $request->professional_experience,
                'motivation_letter' => $request->motivation_letter,
                'languages_spoken' => $request->languages_spoken,
                'preferred_countries' => $request->preferred_countries
            ]);

            // Single select values need to be wrapped in arrays for JSON column casting
            $selectedCourses = $request->selected_courses;
            if ($selectedCourses && !is_array($selectedCourses)) {
                $selectedCourses = [$selectedCourses];
            }
            
            $preferredCountries = $request->preferred_countries;
            if ($preferredCountries && !is_array($preferredCountries)) {
                $preferredCountries = [$preferredCountries];
            }

            // Update application
            $application->update([
                'university_id' => $request->university_id,
                'selected_courses' => $selectedCourses ?: [],
                'preferred_countries' => $preferredCountries ?: [],
                'is_priority' => $request->is_priority ?? false,
                'additional_requirements' => $request->additional_requirements,
                'is_anonymous' => $request->is_anonymous ?? false,
                'additional_notes' => $request->additional_notes,
            ]);

            // Handle new documents
            if ($request->hasFile('documents')) {
                $this->uploadDocuments($request, $application);
            }

            DB::commit();

            return redirect()->route('student.applications.show', $application)
                ->with('success', 'Application updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Application update failed: ' . $e->getMessage());
            
            return back()->with('error', 'Update failed: ' . $e->getMessage())
                        ->withInput();
        }
    }

    /**
     * Remove the specified application.
     *
     * @param  \App\Models\Application  $application
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Application $application)
    {
        try {
            $this->authorize('delete', $application);

            if (!in_array($application->status, ['draft', 'pending_payment', 'rejected'])) {
                return back()->with('error', 'Cannot delete this application.');
            }

            DB::beginTransaction();

            // Delete documents
            foreach ($application->documents as $document) {
                $this->fileUploadService->deleteFile($document->path);
                $document->delete();
            }

            // Delete associated payment record
            if ($application->payment) {
                $application->payment->delete();
            }

            $application->delete();

            DB::commit();

            return redirect()->route('student.applications.index')
                ->with('success', 'Application deleted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Application deletion failed: ' . $e->getMessage());
            
            return back()->with('error', 'Deletion failed: ' . $e->getMessage());
        }
    }

    /**
     * Download a document.
     *
     * @param  \App\Models\Document  $document
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadDocument(Document $document)
    {
        try {
            $this->authorize('view', $document->application);
            
            $path = storage_path('app/public/' . $document->path);
            
            if (!file_exists($path)) {
                return back()->with('error', 'File not found.');
            }

            return response()->download($path, $document->name . '.' . pathinfo($document->path, PATHINFO_EXTENSION));

        } catch (\Exception $e) {
            Log::error('Document download error: ' . $e->getMessage());
            return back()->with('error', 'Unable to download document.');
        }
    }

    /**
     * Retry payment for an application.
     *
     * @param  \App\Models\Application  $application
     * @return \Illuminate\Http\RedirectResponse
     */
    public function retryPayment(Application $application)
    {
        try {
            $this->authorize('update', $application);

            if ($application->payment_status !== 'failed' && $application->status !== 'pending_payment') {
                return back()->with('error', 'Cannot retry payment for this application.');
            }

            // Get application fee
            $fee = \App\Models\Setting::where('key', 'application_fee')->first();
            $amount = $fee ? (float) $fee->value : 50;

            if ($application->is_priority) {
                $amount += 10;
            }

            // Get payment method
            $paymentMethod = $application->payment_method ?? 'cm.mobile';
            $mobileNumber = $application->mobile_number;

            $channel = $this->getPaymentChannel($paymentMethod);
            
            $paymentOptions = [];
            if (in_array($paymentMethod, ['cm.mobile', 'cm.ussd', 'orange_money', 'mtn_money']) && $mobileNumber) {
                $paymentOptions['phone_number'] = $mobileNumber;
            }
            $paymentOptions['return_url'] = route('payment.callback');

            $paymentResult = $this->notchPayService->initializePayment(
                $application,
                $amount,
                $channel,
                $paymentOptions
            );

            if (!$paymentResult['success']) {
                throw new \Exception('Payment initialization failed: ' . ($paymentResult['error'] ?? 'Unknown error'));
            }

            $application->update([
                'transaction_reference' => $paymentResult['reference'],
                'payment_status' => 'pending',
                'status' => 'pending_payment'
            ]);

            Payment::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'amount' => $amount,
                    'currency' => 'XAF',
                    'payment_method' => 'notchpay_' . $channel,
                    'transaction_id' => $paymentResult['reference'],
                    'status' => 'pending',
                    'payment_details' => [
                        'channel' => $channel,
                        'authorization_url' => $paymentResult['authorization_url']
                    ]
                ]
            );

            return redirect()->route('payment.processing', [
                'reference' => $paymentResult['reference']
            ])->with('authorization_url', $paymentResult['authorization_url']);

        } catch (\Exception $e) {
            Log::error('Payment retry failed: ' . $e->getMessage());
            return back()->with('error', 'Payment retry failed: ' . $e->getMessage());
        }
    }

    /**
     * Validate the application request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  bool  $isUpdate
     * @return \Illuminate\Contracts\Validation\Validator
     */
    private function validateApplication(Request $request, $isUpdate = false)
    {
        $rules = [
            // Personal Information - Required
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'nationality' => 'required|string|max:255',
            'country_of_residence' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string',
            
            // Academic Information - Required
            'academic_level' => 'required|string|in:bachelor,master,phd,postdoc',
            'field_of_study' => 'required|string|max:255',
            'institution_name' => 'required|string|max:255',
            
            // Academic Information - Optional
            'gpa' => 'nullable|numeric|min:0|max:4.0',
            'academic_achievements' => 'nullable|string',
            'professional_experience' => 'nullable|string',
            'motivation_letter' => 'nullable|string',
            
            // Program Selection
            'languages_spoken' => 'nullable|string',
            'preferred_countries' => 'nullable|string',
            'selected_courses' => 'nullable|string',
            'selected_courses.*' => 'exists:courses,id',
            
            // University - Optional
            'university_id' => 'nullable|exists:universities,id',
            
            // Additional Options
            'additional_notes' => 'nullable|string',
            'additional_requirements' => 'nullable|string',
            'is_priority' => 'nullable|boolean',
            'is_anonymous' => 'nullable|boolean',
            
            // Payment Fields
            'transaction_reference' => 'nullable|string|max:255',
            'mobile_number' => 'nullable|string|max:20',
            'payment_method' => 'nullable|string|in:cm.mobile,cm.card,cm.ussd,orange_money,mtn_money,mobile_money,card,ussd',
        ];

        // Document validation only for new applications
        if (!$isUpdate) {
            $rules['documents'] = 'array';
            $rules['documents.transcript'] = 'required|file|mimes:pdf,doc,docx,jpg,png|max:5120';
            $rules['documents.cv'] = 'required|file|mimes:pdf,doc,docx|max:5120';
            $rules['documents.recommendations'] = 'nullable|file|mimes:pdf,doc,docx|max:5120';
            $rules['documents.passport'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
        }

        return Validator::make($request->all(), $rules);
    }

    /**
     * Get or create a student profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \App\Models\Student
     */
    private function getOrCreateStudent(Request $request)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            $student = Student::create([
                'user_id' => Auth::id(),
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'date_of_birth' => $request->date_of_birth,
                'nationality' => $request->nationality,
                'country_of_residence' => $request->country_of_residence,
                'phone_number' => $request->phone_number,
                'address' => $request->address,
                'academic_level' => $request->academic_level,
                'field_of_study' => $request->field_of_study,
                'institution_name' => $request->institution_name,
                'gpa' => $request->gpa,
                'academic_achievements' => $request->academic_achievements,
                'professional_experience' => $request->professional_experience,
                'motivation_letter' => $request->motivation_letter,
                'languages_spoken' => $request->languages_spoken,
                'preferred_countries' => $request->preferred_countries
            ]);
        } else {
            $student->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'date_of_birth' => $request->date_of_birth,
                'nationality' => $request->nationality,
                'country_of_residence' => $request->country_of_residence,
                'phone_number' => $request->phone_number,
                'address' => $request->address,
                'academic_level' => $request->academic_level,
                'field_of_study' => $request->field_of_study,
                'institution_name' => $request->institution_name,
                'gpa' => $request->gpa,
                'academic_achievements' => $request->academic_achievements,
                'professional_experience' => $request->professional_experience,
                'motivation_letter' => $request->motivation_letter,
                'languages_spoken' => $request->languages_spoken,
                'preferred_countries' => $request->preferred_countries
            ]);
        }
        
        return $student;
    }

    /**
     * Create a new application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Student  $student
     * @return \App\Models\Application
     */
private function createApplication(Request $request, Student $student)
    {
        // Single select values need to be wrapped in arrays for JSON column casting
        $selectedCourses = $request->selected_courses;
        if ($selectedCourses && !is_array($selectedCourses)) {
            $selectedCourses = [$selectedCourses];
        }
        
        $preferredCountries = $request->preferred_countries;
        if ($preferredCountries && !is_array($preferredCountries)) {
            $preferredCountries = [$preferredCountries];
        }
        
        return Application::create([
            'student_id' => $student->id,
            'university_id' => $request->university_id,
            'selected_courses' => $selectedCourses ?: [],
            'preferred_countries' => $preferredCountries ?: [],
            'is_priority' => $request->is_priority ?? false,
            'additional_requirements' => $request->additional_requirements,
            'is_anonymous' => $request->is_anonymous ?? false,
            'additional_notes' => $request->additional_notes,
            'submitted_at' => now()
        ]);
    }

    /**
     * Upload documents for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Application  $application
     * @return void
     */
    private function uploadDocuments(Request $request, Application $application)
    {
        foreach ($request->file('documents') as $key => $file) {
            $path = $this->fileUploadService->uploadDocument(
                $file,
                'applications/' . $application->id . '/documents',
                $application->student->user_id
            );
            
            Document::create([
                'student_id' => $application->student_id,
                'application_id' => $application->id,
                'name' => $key,
                'type' => $key,
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'status' => 'pending',
                'uploaded_at' => now()
            ]);
        }
    }

    /**
     * Get Notch Pay channel based on payment method.
     *
     * @param  string  $paymentMethod
     * @return string
     */
    private function getPaymentChannel($paymentMethod)
    {
        $channels = [
            'card' => 'cm.card',
            'cm.card' => 'cm.card',
            'orange_money' => 'cm.orange',
            'cm.orange' => 'cm.orange',
            'mtn_money' => 'cm.mtn',
            'cm.mtn' => 'cm.mtn',
            'mobile_money' => 'cm.mobile',
            'cm.mobile' => 'cm.mobile',
            'ussd' => 'cm.ussd',
            'cm.ussd' => 'cm.ussd',
            'all' => 'all'
        ];

        return $channels[$paymentMethod] ?? 'cm.mobile';
    }
}