<?php
// app/Services/MTNMoneyService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MTNMoneyService
{
    protected $apiUrl;
    protected $apiKey;
    protected $secretKey;
    protected $webhookUrl;

    public function __construct()
    {
        $this->apiUrl = config('services.mtn_money.api_url', 'https://api.mtn.com/momo/');
        $this->apiKey = config('services.mtn_money.api_key');
        $this->secretKey = config('services.mtn_money.secret_key');
        $this->webhookUrl = config('services.mtn_money.webhook_url');
    }

    /**
     * Initialize MTN Mobile Money Payment
     *
     * @param  array  $paymentData
     * @return array
     */
    public function initiatePayment($paymentData)
    {
        try {
            $transactionId = 'MTN-' . strtoupper(Str::random(12));

            $payload = [
                'api_key' => $this->apiKey,
                'transaction_id' => $transactionId,
                'amount' => $paymentData['amount'],
                'currency' => $paymentData['currency'] ?? 'XAF',
                'phone_number' => $paymentData['phone_number'],
                'email' => $paymentData['email'] ?? null,
                'description' => $paymentData['description'] ?? 'Scholarship Application Fee',
                'callback_url' => $this->webhookUrl,
                'return_url' => $paymentData['return_url'] ?? null,
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->getAccessToken(),
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl . 'payment/request', $payload);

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

            Log::error('MTN Payment Initiation Failed', [
                'response' => $response->body(),
                'payload' => $payload
            ]);

            return [
                'success' => false,
                'error' => $response->json()['message'] ?? 'Payment initiation failed',
            ];

        } catch (\Exception $e) {
            Log::error('MTN Money Service Error: ' . $e->getMessage());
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
            ])->get($this->apiUrl . 'payment/status/' . $transactionId);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'status' => $response->json()['status'] ?? 'pending',
                    'payment' => $response->json(),
                ];
            }

            return ['success' => false, 'error' => 'Status check failed'];

        } catch (\Exception $e) {
            Log::error('MTN Status Check Error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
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

            throw new \Exception('Failed to get MTN access token');

        } catch (\Exception $e) {
            Log::error('MTN Token Error: ' . $e->getMessage());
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
            // Verify signature
            if (!$this->verifyWebhookSignature($payload)) {
                return ['success' => false, 'error' => 'Invalid signature'];
            }

            $event = $payload['event'] ?? null;
            $transactionId = $payload['transaction_id'] ?? null;

            if (!$event || !$transactionId) {
                return ['success' => false, 'error' => 'Missing required fields'];
            }

            switch ($event) {
                case 'payment.successful':
                    return $this->handlePaymentSuccess($transactionId, $payload);
                case 'payment.failed':
                    return $this->handlePaymentFailed($transactionId, $payload);
                case 'payment.cancelled':
                    return $this->handlePaymentCanceled($transactionId, $payload);
                default:
                    Log::info('Unhandled MTN webhook event: ' . $event);
                    return ['success' => true, 'message' => 'Unhandled event'];
            }

        } catch (\Exception $e) {
            Log::error('MTN Webhook Error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // ... (similar webhook handler methods as Orange Money)
}