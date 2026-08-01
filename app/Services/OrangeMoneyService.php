<?php
// app/Services/OrangeMoneyService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrangeMoneyService
{
    protected $apiUrl;
    protected $merchantId;
    protected $apiKey;
    protected $secretKey;
    protected $webhookUrl;

    public function __construct()
    {
        $this->apiUrl = config('services.orange_money.api_url', 'https://api.orange.com/orange-money/');
        $this->merchantId = config('services.orange_money.merchant_id');
        $this->apiKey = config('services.orange_money.api_key');
        $this->secretKey = config('services.orange_money.secret_key');
        $this->webhookUrl = config('services.orange_money.webhook_url');
    }

    /**
     * Initialize Orange Money Payment
     *
     * @param  array  $paymentData
     * @return array
     */
    public function initiatePayment($paymentData)
    {
        try {
            // Generate unique transaction ID
            $transactionId = 'OM-' . strtoupper(Str::random(12));
            
            // Prepare payment data
            $payload = [
                'merchant_id' => $this->merchantId,
                'transaction_id' => $transactionId,
                'amount' => $paymentData['amount'],
                'currency' => $paymentData['currency'] ?? 'XAF',
                'customer_phone' => $paymentData['phone_number'],
                'customer_email' => $paymentData['email'] ?? null,
                'description' => $paymentData['description'] ?? 'Scholarship Application Fee',
                'callback_url' => $this->webhookUrl,
                'return_url' => $paymentData['return_url'] ?? null,
            ];

            // Send request to Orange Money API
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->getAccessToken(),
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->apiUrl . 'payments', $payload);

            if ($response->successful()) {
                $result = $response->json();
                
                return [
                    'success' => true,
                    'transaction_id' => $transactionId,
                    'payment_id' => $result['payment_id'] ?? null,
                    'status' => $result['status'] ?? 'pending',
                    'message' => 'Payment initiated successfully',
                ];
            }

            Log::error('Orange Money Payment Initiation Failed', [
                'response' => $response->body(),
                'payload' => $payload
            ]);

            return [
                'success' => false,
                'error' => $response->json()['message'] ?? 'Payment initiation failed',
            ];

        } catch (\Exception $e) {
            Log::error('Orange Money Service Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Check Payment Status
     *
     * @param  string  $transactionId
     * @return array
     */
    public function checkPaymentStatus($transactionId)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->getAccessToken(),
                'Content-Type' => 'application/json',
            ])->get($this->apiUrl . 'payments/' . $transactionId);

            if ($response->successful()) {
                $result = $response->json();
                
                return [
                    'success' => true,
                    'status' => $result['status'] ?? 'pending',
                    'payment' => $result,
                ];
            }

            return [
                'success' => false,
                'error' => 'Payment status check failed',
            ];

        } catch (\Exception $e) {
            Log::error('Orange Money Status Check Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get Access Token
     *
     * @return string
     */
    protected function getAccessToken()
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])->post($this->apiUrl . 'token', [
                'grant_type' => 'client_credentials',
                'client_id' => $this->apiKey,
                'client_secret' => $this->secretKey,
            ]);

            if ($response->successful()) {
                return $response->json()['access_token'];
            }

            throw new \Exception('Failed to get Orange Money access token');

        } catch (\Exception $e) {
            Log::error('Orange Money Token Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Handle Webhook
     *
     * @param  array  $payload
     * @return array
     */
    public function handleWebhook($payload)
    {
        try {
            // Verify webhook signature
            if (!$this->verifyWebhookSignature($payload)) {
                return ['success' => false, 'error' => 'Invalid signature'];
            }

            $event = $payload['event'] ?? null;
            $transactionId = $payload['transaction_id'] ?? null;

            if (!$event || !$transactionId) {
                return ['success' => false, 'error' => 'Missing required fields'];
            }

            switch ($event) {
                case 'payment.success':
                    return $this->handlePaymentSuccess($transactionId, $payload);
                case 'payment.failed':
                    return $this->handlePaymentFailed($transactionId, $payload);
                case 'payment.canceled':
                    return $this->handlePaymentCanceled($transactionId, $payload);
                default:
                    Log::info('Unhandled Orange Money webhook event: ' . $event);
                    return ['success' => true, 'message' => 'Unhandled event'];
            }

        } catch (\Exception $e) {
            Log::error('Orange Money Webhook Error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Verify Webhook Signature
     *
     * @param  array  $payload
     * @return bool
     */
    protected function verifyWebhookSignature($payload)
    {
        $signature = $payload['signature'] ?? null;
        $data = $payload['data'] ?? null;

        if (!$signature || !$data) {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', json_encode($data), $this->secretKey);

        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Handle Successful Payment
     *
     * @param  string  $transactionId
     * @param  array  $payload
     * @return array
     */
    protected function handlePaymentSuccess($transactionId, $payload)
    {
        // Find application by transaction reference
        $application = \App\Models\Application::where('transaction_reference', $transactionId)->first();

        if (!$application) {
            Log::warning('Orange Money: Application not found for transaction', ['transaction_id' => $transactionId]);
            return ['success' => false, 'error' => 'Application not found'];
        }

        // Update application payment status
        $application->update([
            'payment_status' => 'verified',
            'payment_verified_at' => now(),
            'payment_confirmed_at' => now(),
            'status' => 'processing',
            'transaction_reference' => $transactionId,
        ]);

        // Update payment record
        $payment = \App\Models\Payment::updateOrCreate(
            ['application_id' => $application->id],
            [
                'amount' => $payload['amount'] ?? 50,
                'currency' => $payload['currency'] ?? 'XAF',
                'payment_method' => 'orange_money',
                'transaction_id' => $transactionId,
                'status' => 'completed',
                'paid_at' => now(),
                'payment_details' => $payload,
            ]
        );

        // Send confirmation email
        try {
            \Mail::to($application->student->user->email)
                ->send(new \App\Mail\ApplicationConfirmation($application));
        } catch (\Exception $e) {
            Log::error('Failed to send confirmation email: ' . $e->getMessage());
        }

        // Send notification to student
        \App\Models\Notification::send(
            $application->student->user_id,
            'Payment Verified',
            'Your Orange Money payment for application ' . $application->application_reference . ' has been verified.',
            'payment',
            ['application_id' => $application->id]
        );

        Log::info('Orange Money Payment Verified', [
            'transaction_id' => $transactionId,
            'application_id' => $application->id,
        ]);

        return [
            'success' => true,
            'message' => 'Payment verified successfully',
            'application_id' => $application->id,
        ];
    }

    /**
     * Handle Failed Payment
     *
     * @param  string  $transactionId
     * @param  array  $payload
     * @return array
     */
    protected function handlePaymentFailed($transactionId, $payload)
    {
        $application = \App\Models\Application::where('transaction_reference', $transactionId)->first();

        if ($application) {
            $application->update([
                'payment_status' => 'failed',
                'status' => 'rejected',
            ]);
        }

        return ['success' => true, 'message' => 'Payment marked as failed'];
    }

    /**
     * Handle Canceled Payment
     *
     * @param  string  $transactionId
     * @param  array  $payload
     * @return array
     */
    protected function handlePaymentCanceled($transactionId, $payload)
    {
        $application = \App\Models\Application::where('transaction_reference', $transactionId)->first();

        if ($application) {
            $application->update([
                'payment_status' => 'pending',
                'status' => 'pending_payment',
            ]);
        }

        return ['success' => true, 'message' => 'Payment canceled'];
    }
}