<?php
// app/Http/Controllers/WebhookController.php

namespace App\Http\Controllers;

use App\Services\NotchPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    protected $notchPayService;

    public function __construct(NotchPayService $notchPayService)
    {
        $this->notchPayService = $notchPayService;
    }

    /**
     * Handle Notch Pay webhook.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handleNotchPayWebhook(Request $request)
    {
        $payload = $request->all();

        Log::info('Notch Pay Webhook Received', $payload);

        $result = $this->notchPayService->handleWebhook($payload);

        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'] ?? 'Webhook handled'
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'error' => $result['error'] ?? 'Webhook processing failed'
        ], 500);
    }
}