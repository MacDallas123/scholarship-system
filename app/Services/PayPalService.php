<?php

namespace App\Services;

use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Api\Amount;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\PaymentExecution;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Webhook;
use PayPal\Api\WebhookEvent;
use Illuminate\Support\Facades\Log;
use App\Models\Payment as PaymentModel;
use App\Models\Application;
use App\Mail\ApplicationConfirmation;
use Illuminate\Support\Facades\Mail;

class PayPalService
{
    private $apiContext;
    
    public function __construct()
    {
        $this->apiContext = new ApiContext(
            new OAuthTokenCredential(
                config('paypal.client_id'),
                config('paypal.secret')
            )
        );
        $this->apiContext->setConfig([
            'mode' => config('paypal.mode'),
            'log.LogEnabled' => true,
            'log.FileName' => storage_path('logs/paypal.log'),
            'log.LogLevel' => 'DEBUG'
        ]);
    }
    
    public function createPayment(Application $application, $amount, $description = 'Scholarship Application Fee')
    {
        $payer = new Payer();
        $payer->setPaymentMethod('paypal');
        
        $item = new Item();
        $item->setName($description)
             ->setCurrency(config('paypal.currency'))
             ->setQuantity(1)
             ->setPrice($amount)
             ->setSku($application->application_reference);
             
        $itemList = new ItemList();
        $itemList->setItems([$item]);
        
        $amountObj = new Amount();
        $amountObj->setCurrency(config('paypal.currency'))
                  ->setTotal($amount);
                  
        $transaction = new Transaction();
        $transaction->setAmount($amountObj)
                   ->setItemList($itemList)
                   ->setDescription("Scholarship Application Payment: {$application->application_reference}")
                   ->setInvoiceNumber(uniqid());
                   
        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl(route('payment.success', ['application' => $application->id]))
                    ->setCancelUrl(route('payment.cancel', ['application' => $application->id]));
                    
        $payment = new Payment();
        $payment->setIntent('sale')
               ->setPayer($payer)
               ->setRedirectUrls($redirectUrls)
               ->setTransactions([$transaction]);
               
        try {
            $payment->create($this->apiContext);
            
            // Store payment details
            $paymentRecord = PaymentModel::create([
                'application_id' => $application->id,
                'amount' => $amount,
                'currency' => config('paypal.currency'),
                'payment_method' => 'paypal',
                'transaction_id' => $payment->getId(),
                'status' => 'pending',
                'payment_details' => [
                    'paypal_payment_id' => $payment->getId(),
                    'state' => $payment->getState(),
                    'create_time' => $payment->getCreateTime()
                ]
            ]);
            
            return [
                'success' => true,
                'payment_id' => $payment->getId(),
                'approval_url' => $payment->getApprovalLink(),
                'payment_record' => $paymentRecord
            ];
            
        } catch (\Exception $e) {
            Log::error('PayPal Payment Creation Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    public function executePayment($paymentId, $payerId)
    {
        $payment = Payment::get($paymentId, $this->apiContext);
        
        $execution = new PaymentExecution();
        $execution->setPayerId($payerId);
        
        try {
            $result = $payment->execute($execution, $this->apiContext);
            
            // Update payment record
            $paymentRecord = PaymentModel::where('transaction_id', $paymentId)->first();
            if ($paymentRecord) {
                $paymentRecord->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                    'payment_details' => array_merge(
                        $paymentRecord->payment_details ?? [],
                        ['execution_result' => json_encode($result)]
                    )
                ]);
                
                // Update application status
                $application = $paymentRecord->application;
                $application->update([
                    'status' => 'processing',
                    'payment_verified_at' => now()
                ]);
                
                // Send confirmation email
                Mail::to($application->student->user->email)
                    ->send(new ApplicationConfirmation($application));
                    
                return [
                    'success' => true,
                    'payment' => $paymentRecord,
                    'application' => $application
                ];
            }
            
            return [
                'success' => false,
                'error' => 'Payment record not found'
            ];
            
        } catch (\Exception $e) {
            Log::error('PayPal Payment Execution Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    public function handleWebhook($payload)
    {
        try {
            $event = WebhookEvent::get($payload['id'], $this->apiContext);
            
            switch ($event->getEventType()) {
                case 'PAYMENT.SALE.COMPLETED':
                    $this->handlePaymentCompleted($event);
                    break;
                case 'PAYMENT.SALE.DENIED':
                    $this->handlePaymentDenied($event);
                    break;
                case 'PAYMENT.SALE.REFUNDED':
                    $this->handlePaymentRefunded($event);
                    break;
                default:
                    Log::info('Unhandled PayPal webhook event: ' . $event->getEventType());
            }
            
            return ['success' => true];
            
        } catch (\Exception $e) {
            Log::error('PayPal Webhook Error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    private function handlePaymentCompleted($event)
    {
        $resource = $event->getResource();
        $paymentId = $resource->getParentPayment();
        
        $paymentRecord = PaymentModel::where('transaction_id', $paymentId)->first();
        if ($paymentRecord && $paymentRecord->status !== 'completed') {
            $paymentRecord->update([
                'status' => 'completed',
                'paid_at' => now()
            ]);
            
            $application = $paymentRecord->application;
            $application->update([
                'status' => 'processing',
                'payment_verified_at' => now()
            ]);
            
            Mail::to($application->student->user->email)
                ->send(new ApplicationConfirmation($application));
        }
    }
    
    private function handlePaymentDenied($event)
    {
        // Handle denied payment
        $resource = $event->getResource();
        $paymentId = $resource->getParentPayment();
        
        $paymentRecord = PaymentModel::where('transaction_id', $paymentId)->first();
        if ($paymentRecord) {
            $paymentRecord->update(['status' => 'failed']);
        }
    }
    
    private function handlePaymentRefunded($event)
    {
        // Handle refunded payment
        $resource = $event->getResource();
        $paymentId = $resource->getParentPayment();
        
        $paymentRecord = PaymentModel::where('transaction_id', $paymentId)->first();
        if ($paymentRecord) {
            $paymentRecord->update(['status' => 'refunded']);
            
            $application = $paymentRecord->application;
            $application->update(['status' => 'rejected']);
        }
    }
}