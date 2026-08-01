<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Payment;
use App\Mail\ApplicationConfirmation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class NotchPayService
{
    protected $secretKey;
    protected $publicKey;
    protected $currency;
    protected $baseUrl;
    protected $isTestMode;

    public function __construct()
    {
        $this->secretKey = config('services.notchpay.secret_key', '');
        $this->publicKey = config('services.notchpay.public_key', '');
        $this->currency = config('services.notchpay.currency', 'XAF');
        $this->baseUrl = config('services.notchpay.base_url', 'https://api.notchpay.co');
        $this->isTestMode = config('services.notchpay.test_mode', true);

        // Ensure base URL has no trailing slash
        $this->baseUrl = rtrim($this->baseUrl, '/');
    }

    /**
     * Initialize a payment with Notch Pay.
     *
     * @param \App\Models\Application $application
     * @param float $amount
     * @param string $channel Payment channel (cm.mobile, cm.card, cm.ussd, etc.)
     * @param array $options Additional options (phone_number, etc.)
     * @return array
     */
    public function initializePayment($application, $amount, $channel = 'cm.mobile', $options = [])
    {
        try {
            // Generate unique reference
            $reference = 'APP-' . strtoupper(Str::random(12)) . '-' . time();

            // Prepare callback URL - NotchPay will redirect user here after payment
            $callbackUrl = route('payment.callback', ['reference' => $reference]);

            if ($this->isTestMode) {
                // Simulated payment for development/testing
                $authorizationUrl = $callbackUrl;
                
                Log::info('NotchPay [TEST MODE]: Payment initialized', [
                    'reference' => $reference,
                    'amount' => $amount,
                    'channel' => $channel
                ]);
            } else {
                // Real API call to Notch Pay using public key for authorization
                $payload = [
                    'amount' => $amount,
                    'currency' => $this->currency,
                    'reference' => $reference,
                    'description' => "Scholarship application fee - {$application->application_reference}",
                    'callback_url' => $callbackUrl,
                    'channels' => [$channel],
                ];

                if (isset($options['phone_number'])) {
                    $payload['phone_number'] = $options['phone_number'];
                }

                // Notch Pay uses the public key for initializing payments
                $response = Http::withHeaders([
                    'Authorization' => $this->publicKey,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])->post("{$this->baseUrl}/payments/initialize", $payload);

                if (!$response->successful()) {
                    throw new \Exception('Notch Pay API error: ' . $response->body());
                }

                $result = $response->json();
                // Notch Pay returns authorization_url in the response data
                $authorizationUrl = $result['data']['authorization_url'] ?? $callbackUrl;
                
                Log::info('NotchPay [LIVE]: Payment initialized', [
                    'reference' => $reference,
                    'response' => $result
                ]);
            }

            // Update application with transaction reference
            $application->update([
                'transaction_reference' => $reference,
                'payment_method' => $channel,
                'payment_status' => 'pending',
                'status' => 'pending_payment'
            ]);

            // Create payment record
            Payment::create([
                'application_id' => $application->id,
                'amount' => $amount,
                'currency' => $this->currency,
                'payment_method' => 'notchpay_' . $channel,
                'transaction_id' => $reference,
                'status' => 'pending',
                'payment_details' => [
                    'reference' => $reference,
                    'channel' => $channel,
                    'options' => $options,
                    'mode' => $this->isTestMode ? 'test' : 'live'
                ]
            ]);

            return [
                'success' => true,
                'reference' => $reference,
                'authorization_url' => $authorizationUrl,
                'message' => 'Payment initialized successfully'
            ];

        } catch (\Exception $e) {
            Log::error('Notch Pay init error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Verify a payment with Notch Pay.
     *
     * Uses the public key and checks transaction status at:
     * GET {$baseUrl}/payments/{$reference}
     *
     * Response format:
     * {
     *   "transaction": {
     *     "status": "complete" | "failed" | "pending",
     *     ...
     *   }
     * }
     */
    public function verifyPayment($reference)
    {
        if ($this->isTestMode) {
            // Simulated verification for development
            Log::info('NotchPay [TEST MODE]: Payment verified', ['reference' => $reference]);
            
            return [
                'success' => true,
                'status' => 'complete',
                'transaction' => [
                    'status' => 'complete',
                    'reference' => $reference,
                    'amount' => 5000,
                    'currency' => 'XAF'
                ]
            ];
        }

        try {
            // Notch Pay API uses PUBLIC key for verification and endpoint without /v1/
            $response = Http::withHeaders([
                'Authorization' => $this->publicKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->get("{$this->baseUrl}/payments/{$reference}");

            if (!$response->successful()) {
                throw new \Exception('Notch Pay verification failed: ' . $response->body());
            }

            $result = $response->json();

            Log::info('NotchPay [LIVE]: Payment verified', [
                'reference' => $reference,
                'response' => $result
            ]);

            // Notch Pay returns { "transaction": { "status": "complete", ... } }
            $transaction = $result['transaction'] ?? [];
            $status = $transaction['status'] ?? 'unknown';

            return [
                'success' => true,
                'status' => $status,
                'transaction' => $transaction
            ];

        } catch (\Exception $e) {
            Log::error('Notch Pay verification error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get payment status from Notch Pay.
     */
    public function getPaymentStatus($reference)
    {
        return $this->verifyPayment($reference);
    }

    /**
     * Handle Notch Pay webhook.
     */
    public function handleWebhook($payload)
    {
        Log::info('NotchPay webhook received', ['payload' => $payload]);

        // Verify webhook signature
        if (!$this->verifyWebhookSignature($payload)) {
            Log::warning('Invalid webhook signature');
            return ['success' => false, 'error' => 'Invalid signature'];
        }

        $event = $payload['event'] ?? '';
        $data = $payload['data'] ?? [];
        $reference = $data['reference'] ?? '';

        if (!$reference) {
            return ['success' => false, 'error' => 'No reference provided'];
        }

        $application = Application::where('transaction_reference', $reference)->first();

        if (!$application) {
            Log::warning('Application not found for webhook', ['reference' => $reference]);
            return ['success' => false, 'error' => 'Application not found'];
        }

        switch ($event) {
            case 'payment.completed':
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

                // Send confirmation
                try {
                    Mail::to($application->student->user->email)
                        ->send(new ApplicationConfirmation($application));
                } catch (\Exception $e) {
                    Log::error('Failed to send confirmation: ' . $e->getMessage());
                }

                return ['success' => true, 'message' => 'Payment completed'];

            case 'payment.failed':
                $application->update([
                    'payment_status' => 'failed',
                    'status' => 'pending_payment'
                ]);

                Payment::where('application_id', $application->id)
                    ->update(['status' => 'failed']);

                return ['success' => true, 'message' => 'Payment failed'];

            default:
                Log::info('Unhandled webhook event', ['event' => $event]);
                return ['success' => true, 'message' => 'Event received but not handled'];
        }
    }

    /**
     * Verify webhook signature.
     */
    protected function verifyWebhookSignature($payload)
    {
        $signature = request()->header('X-NotchPay-Signature');
        
        if (!$signature || !$this->secretKey) {
            // In test mode, skip signature verification
            return $this->isTestMode;
        }

        $computed = hash_hmac('sha256', json_encode($payload), $this->secretKey);
        return hash_equals($computed, $signature);
    }
}

