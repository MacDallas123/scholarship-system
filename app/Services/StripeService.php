<?php
// app/Services/StripeService.php

namespace App\Services;

use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Customer;
use Stripe\Webhook;
use Stripe\PaymentMethod;
use Stripe\Exception\SignatureVerificationException;
use App\Models\Application;
use App\Models\Payment;
use App\Mail\ApplicationConfirmation;
use App\Mail\PaymentPending;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;


class StripeService
{
    protected $secretKey;
    protected $publicKey;
    protected $webhookSecret;
    protected $currency;

    public function __construct()
    {
        $this->secretKey = config('services.stripe.secret');
        $this->publicKey = config('services.stripe.key');
        $this->webhookSecret = config('services.stripe.webhook_secret');
        $this->currency = config('services.stripe.currency', 'usd');
        
        Stripe::setApiKey($this->secretKey);
    }

    /**
     * Create a payment intent for an application.
     *
     * @param  Application  $application
     * @param  float  $amount
     * @param  string  $paymentMethodType
     * @param  string  $currency
     * @return array
     */
    public function createPaymentIntent(Application $application, $amount = 50.00, $paymentMethodType = 'card', $currency = 'usd')
    {
        try {
            // Create or get customer
            $customer = $this->getOrCreateCustomer($application->student->user);

            // Calculate amount in cents
            $amountCents = $amount * 100;

            // Determine payment method types based on selection
            $paymentMethodTypes = $this->getPaymentMethodTypes($paymentMethodType);

            // Create payment intent
            $paymentIntent = PaymentIntent::create([
                'amount' => $amountCents,
                'currency' => $currency,
                'customer' => $customer->id,
                'metadata' => [
                    'application_id' => $application->id,
                    'application_reference' => $application->application_reference,
                    'student_email' => $application->student->user->email,
                    'student_name' => $application->student->first_name . ' ' . $application->student->last_name,
                    'payment_method_type' => $paymentMethodType,
                ],
                'description' => 'Scholarship Application Fee - ' . $application->application_reference,
                'receipt_email' => $application->student->user->email,
                'payment_method_types' => $paymentMethodTypes,
                'payment_method_options' => $this->getPaymentMethodOptions($paymentMethodType),
            ]);

            // Update application with payment intent ID
            $application->update([
                'transaction_reference' => $paymentIntent->id,
                'payment_method' => $paymentMethodType,
                'payment_status' => 'pending',
                'status' => 'pending_payment'
            ]);

            // Send payment pending notification
            try {
                Mail::to($application->student->user->email)
                    ->send(new PaymentPending($application));
            } catch (\Exception $e) {
                Log::error('Failed to send payment pending email: ' . $e->getMessage());
            }

            return [
                'success' => true,
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
                'amount' => $amount,
                'currency' => $currency,
                'payment_method_types' => $paymentMethodTypes,
            ];

        } catch (\Exception $e) {
            Log::error('Stripe Payment Intent Creation Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get payment method types based on selection.
     *
     * @param  string  $paymentMethodType
     * @return array
     */
    protected function getPaymentMethodTypes($paymentMethodType)
    {
        switch ($paymentMethodType) {
            case 'mobile_money':
            case 'orange_money':
            case 'mtn_money':
                // For African mobile money, we use a combination approach
                // Stripe doesn't directly support Orange Money/MTN in all regions
                // We'll use card as fallback or use Stripe Connect
                return ['card'];
                
            case 'bancontact':
                return ['bancontact'];
                
            case 'ideal':
                return ['ideal'];
                
            case 'sofort':
                return ['sofort'];
                
            default:
                return ['card'];
        }
    }

    /**
     * Get payment method options.
     *
     * @param  string  $paymentMethodType
     * @return array
     */
    protected function getPaymentMethodOptions($paymentMethodType)
    {
        $options = [];

        switch ($paymentMethodType) {
            case 'mobile_money':
            case 'orange_money':
            case 'mtn_money':
                // For mobile money, we'll use card options as fallback
                $options['card'] = [
                    'request_three_d_secure' => 'automatic',
                ];
                break;
                
            default:
                $options['card'] = [
                    'request_three_d_secure' => 'automatic',
                ];
        }

        return $options;
    }

    /**
     * Process mobile money payment manually (for regions without Stripe support).
     *
     * @param  Application  $application
     * @param  string  $provider
     * @param  string  $phoneNumber
     * @param  float  $amount
     * @return array
     */
    public function processMobileMoneyPayment(Application $application, $provider, $phoneNumber, $amount = 50.00)
    {
        try {
            // Generate a unique transaction reference
            $transactionRef = 'MM-' . strtoupper(Str::random(12));
            
            // Update application with mobile money details
            $application->update([
                'transaction_reference' => $transactionRef,
                'payment_method' => $provider . '_money',
                'mobile_number' => $phoneNumber,
                'payment_status' => 'pending',
                'status' => 'pending_payment'
            ]);

            // Create a pending payment record
            Payment::create([
                'application_id' => $application->id,
                'amount' => $amount,
                'currency' => $this->currency,
                'payment_method' => $provider . '_money',
                'transaction_id' => $transactionRef,
                'status' => 'pending',
                'payment_details' => [
                    'provider' => $provider,
                    'phone_number' => $phoneNumber,
                    'amount' => $amount,
                    'currency' => $this->currency,
                ]
            ]);

            // Send payment pending notification
            Mail::to($application->student->user->email)
                ->send(new PaymentPending($application));

            return [
                'success' => true,
                'transaction_reference' => $transactionRef,
                'message' => 'Mobile money payment initiated. Please complete the payment on your phone.',
                'provider' => $provider,
                'phone_number' => $phoneNumber,
            ];

        } catch (\Exception $e) {
            Log::error('Mobile Money Payment Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Handle payment confirmation for mobile money.
     *
     * @param  string  $transactionReference
     * @param  string  $status
     * @return array
     */
    public function confirmMobileMoneyPayment($transactionReference, $status = 'verified')
    {
        try {
            $application = Application::where('transaction_reference', $transactionReference)->first();
            
            if (!$application) {
                return [
                    'success' => false,
                    'error' => 'Application not found',
                ];
            }

            if ($status === 'verified') {
                $application->update([
                    'payment_status' => 'verified',
                    'payment_verified_at' => now(),
                    'payment_confirmed_at' => now(),
                    'status' => 'processing',
                ]);

                // Update payment record
                $payment = Payment::where('application_id', $application->id)->first();
                if ($payment) {
                    $payment->update([
                        'status' => 'completed',
                        'paid_at' => now(),
                    ]);
                }

                // Send confirmation email
                Mail::to($application->student->user->email)
                    ->send(new ApplicationConfirmation($application));

                return [
                    'success' => true,
                    'message' => 'Payment verified successfully',
                ];
            } else {
                $application->update([
                    'payment_status' => 'failed',
                    'status' => 'rejected',
                ]);

                return [
                    'success' => true,
                    'message' => 'Payment failed',
                ];
            }

        } catch (\Exception $e) {
            Log::error('Mobile Money Confirmation Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }


    /**
     * Get or create a Stripe customer.
     *
     * @param  \App\Models\User  $user
     * @return \Stripe\Customer
     */
    protected function getOrCreateCustomer($user)
    {
        try {
            // Check if user already has a Stripe customer ID
            if ($user->stripe_customer_id) {
                return Customer::retrieve($user->stripe_customer_id);
            }

            // Create new customer
            $customer = Customer::create([
                'email' => $user->email,
                'name' => $user->name,
                'metadata' => [
                    'user_id' => $user->id,
                ],
            ]);

            // Save customer ID to user
            $user->update(['stripe_customer_id' => $customer->id]);

            return $customer;

        } catch (\Exception $e) {
            Log::error('Stripe Customer Creation Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Confirm a payment intent.
     *
     * @param  string  $paymentIntentId
     * @return array
     */
    public function confirmPayment($paymentIntentId)
    {
        try {
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
            
            return [
                'success' => true,
                'status' => $paymentIntent->status,
                'payment_intent' => $paymentIntent,
            ];

        } catch (\Exception $e) {
            Log::error('Stripe Payment Confirmation Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Handle Stripe webhook events.
     *
     * @param  string  $payload
     * @param  string  $signature
     * @return array
     */
    public function handleWebhook($payload, $signature)
    {
        try {
            // Verify webhook signature
            $event = Webhook::constructEvent(
                $payload,
                $signature,
                $this->webhookSecret
            );

            Log::info('Stripe Webhook Received', ['type' => $event->type]);

            // Handle different event types
            switch ($event->type) {
                case 'payment_intent.succeeded':
                    return $this->handlePaymentSucceeded($event->data->object);
                
                case 'payment_intent.payment_failed':
                    return $this->handlePaymentFailed($event->data->object);
                
                case 'payment_intent.canceled':
                    return $this->handlePaymentCanceled($event->data->object);
                
                case 'charge.refunded':
                    return $this->handleChargeRefunded($event->data->object);
                
                default:
                    Log::info('Unhandled Stripe webhook event: ' . $event->type);
                    return ['handled' => false, 'message' => 'Unhandled event type'];
            }

        } catch (SignatureVerificationException $e) {
            Log::error('Stripe Webhook Signature Verification Failed: ' . $e->getMessage());
            return ['handled' => false, 'error' => 'Invalid signature'];
        } catch (\Exception $e) {
            Log::error('Stripe Webhook Error: ' . $e->getMessage());
            return ['handled' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Handle payment succeeded event.
     *
     * @param  \Stripe\PaymentIntent  $paymentIntent
     * @return array
     */
    protected function handlePaymentSucceeded($paymentIntent)
    {
        try {
            $applicationId = $paymentIntent->metadata->application_id ?? null;
            
            if (!$applicationId) {
                Log::warning('Payment succeeded but no application ID in metadata');
                return ['handled' => true, 'message' => 'No application ID'];
            }

            $application = Application::find($applicationId);
            
            if (!$application) {
                Log::warning('Application not found for payment: ' . $applicationId);
                return ['handled' => true, 'message' => 'Application not found'];
            }

            // Update application payment status
            $application->update([
                'payment_status' => 'verified',
                'payment_verified_at' => now(),
                'payment_confirmed_at' => now(),
                'status' => 'processing',
                'transaction_reference' => $paymentIntent->id,
            ]);

            // Create payment record
            Payment::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'amount' => $paymentIntent->amount / 100,
                    'currency' => $paymentIntent->currency,
                    'payment_method' => 'stripe',
                    'transaction_id' => $paymentIntent->id,
                    'status' => 'completed',
                    'paid_at' => now(),
                    'payment_details' => [
                        'stripe_payment_intent' => $paymentIntent->id,
                        'payment_method_types' => $paymentIntent->payment_method_types,
                    ]
                ]
            );

            // Send confirmation email
            try {
                Mail::to($application->student->user->email)
                    ->send(new ApplicationConfirmation($application));
            } catch (\Exception $e) {
                Log::error('Failed to send confirmation email: ' . $e->getMessage());
            }

            Log::info('Payment verified for application: ' . $application->application_reference);

            return [
                'handled' => true,
                'message' => 'Payment verified successfully',
                'application_id' => $applicationId,
            ];

        } catch (\Exception $e) {
            Log::error('Payment succeeded handler error: ' . $e->getMessage());
            return ['handled' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Handle payment failed event.
     *
     * @param  \Stripe\PaymentIntent  $paymentIntent
     * @return array
     */
    protected function handlePaymentFailed($paymentIntent)
    {
        try {
            $applicationId = $paymentIntent->metadata->application_id ?? null;
            
            if ($applicationId) {
                $application = Application::find($applicationId);
                if ($application) {
                    $application->update([
                        'payment_status' => 'failed',
                        'status' => 'rejected',
                    ]);
                }
            }

            Log::info('Payment failed for application: ' . ($applicationId ?? 'unknown'));

            return [
                'handled' => true,
                'message' => 'Payment marked as failed',
            ];

        } catch (\Exception $e) {
            Log::error('Payment failed handler error: ' . $e->getMessage());
            return ['handled' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Handle payment canceled event.
     *
     * @param  \Stripe\PaymentIntent  $paymentIntent
     * @return array
     */
    protected function handlePaymentCanceled($paymentIntent)
    {
        try {
            $applicationId = $paymentIntent->metadata->application_id ?? null;
            
            if ($applicationId) {
                $application = Application::find($applicationId);
                if ($application && $application->payment_status === 'pending') {
                    $application->update([
                        'payment_status' => 'pending',
                        'status' => 'pending_payment',
                    ]);
                }
            }

            return [
                'handled' => true,
                'message' => 'Payment marked as pending',
            ];

        } catch (\Exception $e) {
            Log::error('Payment canceled handler error: ' . $e->getMessage());
            return ['handled' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Handle charge refunded event.
     *
     * @param  \Stripe\Charge  $charge
     * @return array
     */
    protected function handleChargeRefunded($charge)
    {
        try {
            $paymentIntentId = $charge->payment_intent;
            $payment = Payment::where('transaction_id', $paymentIntentId)->first();
            
            if ($payment) {
                $payment->update([
                    'status' => 'refunded',
                ]);

                $application = $payment->application;
                if ($application) {
                    $application->update([
                        'payment_status' => 'failed',
                        'status' => 'rejected',
                    ]);
                }
            }

            return [
                'handled' => true,
                'message' => 'Payment refunded',
            ];

        } catch (\Exception $e) {
            Log::error('Charge refunded handler error: ' . $e->getMessage());
            return ['handled' => false, 'error' => $e->getMessage()];
        }
    }
}