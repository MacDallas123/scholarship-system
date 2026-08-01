<?php
// app/Http/Controllers/PaymentController.php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Payment;
use App\Mail\ApplicationConfirmation;
use App\Services\NotchPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    protected $notchPayService;

    public function __construct(NotchPayService $notchPayService)
    {
        $this->notchPayService = $notchPayService;
    }

    /**
     * Handle payment callback from Notch Pay.
     * This is the main return URL after user completes payment on Notch Pay.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function callback(Request $request)
    {
        $reference = $request->input('reference');

        if (!$reference) {
            return redirect()->route('student.applications.index')
                ->with('error', 'Invalid payment reference. No reference provided.');
        }

        // Verify the payment with NotchPay API
        $result = $this->notchPayService->verifyPayment($reference);

        if (!$result['success']) {
            Log::error('Payment callback verification failed', [
                'reference' => $reference,
                'error' => $result['error'] ?? 'Unknown error'
            ]);
            return redirect()->route('student.applications.index')
                ->with('error', 'Payment verification failed. Please contact support with reference: ' . $reference);
        }

        $application = Application::where('transaction_reference', $reference)->first();

        if (!$application) {
            Log::error('Payment callback - application not found', ['reference' => $reference]);
            return redirect()->route('student.applications.index')
                ->with('error', 'Application not found for this payment. Please contact support.');
        }

        $transactionStatus = $result['status'] ?? '';

        // Check if payment is completed (NotchPay returns 'complete' as the status)
        if ($transactionStatus === 'complete' || $transactionStatus === 'completed') {
            // Update application payment status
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
                Log::info('Confirmation email sent', [
                    'application' => $application->application_reference,
                    'email' => $application->student->user->email
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send confirmation email: ' . $e->getMessage());
            }

            // Redirect to applications index with success
            return redirect()->route('student.applications.index')
                ->with('success', 'Payment successful! Your application (' . $application->application_reference . ') has been submitted and is now being processed. A confirmation email has been sent.');
        }

        // Payment is still pending or failed
        if ($transactionStatus === 'failed') {
            $application->update([
                'payment_status' => 'failed',
                'status' => 'pending_payment'
            ]);

            Payment::where('application_id', $application->id)
                ->update(['status' => 'failed']);

            return redirect()->route('student.applications.index')
                ->with('error', 'Payment failed. Please try again or use a different payment method.');
        }

        // Payment is pending (user may still be completing it)
        return redirect()->route('student.applications.index')
            ->with('info', 'Payment is being processed. Your application will be updated once payment is confirmed. Reference: ' . $reference);
    }

    /**
     * Handle payment cancellation.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancel(Request $request)
    {
        $reference = $request->input('reference');

        if ($reference) {
            $application = Application::where('transaction_reference', $reference)->first();
            
            if ($application) {
                $application->update([
                    'payment_status' => 'pending',
                    'status' => 'pending_payment'
                ]);
            }
        }

        return redirect()->route('student.applications.index')
            ->with('warning', 'Payment cancelled. You can try again later. Your application is saved as draft.');
    }

    /**
     * Handle successful payment redirect.
     * Second-chance verification endpoint for when the callback may have been missed.
     *
     * @param  Request  $request
     * @param  string|null  $reference
     * @return \Illuminate\Http\RedirectResponse
     */
    public function success(Request $request, $reference = null)
    {
        $reference = $reference ?: $request->input('reference');

        if (!$reference) {
            return redirect()->route('student.applications.index')
                ->with('info', 'Payment completed successfully! Check your applications for the latest status.');
        }

        $application = Application::where('transaction_reference', $reference)->first();

        if (!$application) {
            return redirect()->route('student.applications.index')
                ->with('info', 'Payment completed successfully! Your application will appear in your list shortly.');
        }

        // Check if already verified to avoid duplicate processing
        if ($application->payment_status === 'verified') {
            return redirect()->route('student.applications.index')
                ->with('success', 'Payment already verified! Application (' . $application->application_reference . ') is being processed.');
        }

        // Verify the payment with NotchPay
        $result = $this->notchPayService->verifyPayment($reference);

        $status = $result['status'] ?? '';
        if ($result['success'] && ($status === 'complete' || $status === 'completed')) {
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
                Log::error('Failed to send confirmation email from success: ' . $e->getMessage());
            }

            return redirect()->route('student.applications.index')
                ->with('success', 'Payment successful! Application (' . $application->application_reference . ') is now being processed. A confirmation email has been sent.');
        }

        // Payment not yet confirmed - show status on index page
        return redirect()->route('student.applications.index')
            ->with('info', 'Payment is pending verification. Your application will update automatically once confirmed.');
    }

    /**
     * Show payment processing page with 5-minute countdown.
     * This is shown after the user is redirected from Notch Pay.
     *
     * @param  string  $reference
     * @return \Illuminate\View\View
     */
    public function processing($reference)
    {
        $application = Application::where('transaction_reference', $reference)->first();
        
        if (!$application) {
            return redirect()->route('student.applications.index')
                ->with('error', 'Application not found for this payment reference.');
        }

        $amount = optional($application->payment)->amount ?? 50;
        
        // Check initial status
        $initialStatus = $application->payment_status;
        
        $statusCheckUrl = route('payment.api.status', $reference);
        
        // Determine if this is a new payment or returning from Notch Pay
        // New payments come with authorization_url in session
        $isNewPayment = session()->has('authorization_url');

        return view('payment.processing', compact(
            'reference',
            'amount',
            'initialStatus',
            'statusCheckUrl',
            'isNewPayment'
        ));
    }

    /**
     * Show payment result page (success/failed/pending).
     *
     * @param  string  $status
     * @param  string|null  $reference
     * @return \Illuminate\View\View
     */
    public function result($status, $reference = null)
    {
        $error = null;

        if ($reference) {
            $application = Application::where('transaction_reference', $reference)->first();
            if ($application && $status === 'failed') {
                $error = $application->payment_status === 'failed' 
                    ? 'Transaction was declined by the payment provider.'
                    : 'Payment verification could not be completed.';
            }
        }

        return view('payment.result', compact('status', 'reference', 'error'));
    }

    /**
     * Check payment status via API.
     *
     * @param  string  $reference
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiStatus($reference)
    {
        try {
            $application = Application::where('transaction_reference', $reference)->first();

            if (!$application) {
                return response()->json(['error' => 'Application not found'], 404);
            }

            return response()->json([
                'transaction_reference' => $application->transaction_reference,
                'payment_status' => $application->payment_status,
                'status' => $application->status,
                'payment_confirmed_at' => $application->payment_confirmed_at,
                'application_reference' => $application->application_reference
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Payment API status error: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to check payment status'], 500);
        }
    }

/**
     * Check payment status (for web routes).
     *
     * @param  string  $reference
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkStatus($reference)
    {
        return $this->apiStatus($reference);
    }

    /**
     * Show payment failed page.
     *
     * @param  string|null  $reference
     * @return \Illuminate\View\View
     */
    public function failed($reference = null)
    {
        $error = null;
        $application = null;

        if ($reference) {
            $application = Application::where('transaction_reference', $reference)->first();

            if ($application) {
                $error = 'Transaction was declined by the payment provider. Please try again.';
                $application->update([
                    'payment_status' => 'failed',
                    'status' => 'pending_payment'
                ]);
            }
        }

        return view('payment.result', [
            'status' => 'failed',
            'reference' => $reference,
            'error' => $error ?: 'Payment could not be completed. Please try again.',
            'application' => $application
        ]);
    }
}
