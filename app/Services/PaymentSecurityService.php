<?php
// app/Services/PaymentSecurityService.php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentSecurityService
{
    /**
     * Validate payment request
     *
     * @param  array  $paymentData
     * @return array
     */
    public function validatePaymentRequest($paymentData)
    {
        $errors = [];

        // Validate amount
        if (!isset($paymentData['amount']) || $paymentData['amount'] < 1) {
            $errors[] = 'Invalid payment amount';
        }

        // Validate phone number format
        if (isset($paymentData['phone_number'])) {
            if (!$this->validatePhoneNumber($paymentData['phone_number'])) {
                $errors[] = 'Invalid phone number format';
            }
        }

        // Validate email
        if (isset($paymentData['email']) && !filter_var($paymentData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format';
        }

        // Validate IP address
        $ip = request()->ip();
        if ($this->isSuspiciousIP($ip)) {
            $errors[] = 'Suspicious IP address detected';
            Log::warning('Suspicious IP detected', ['ip' => $ip]);
        }

        // Validate rate limiting
        if ($this->isRateLimited($ip, 'payment')) {
            $errors[] = 'Too many payment attempts. Please try again later.';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Validate phone number
     *
     * @param  string  $phoneNumber
     * @return bool
     */
    protected function validatePhoneNumber($phoneNumber)
    {
        // Cameroon phone number format: +237 6XX XXX XXX
        $pattern = '/^(\+237|237)?[6-9][0-9]{8}$/';
        return preg_match($pattern, $phoneNumber) === 1;
    }

    /**
     * Check if IP is suspicious
     *
     * @param  string  $ip
     * @return bool
     */
    protected function isSuspiciousIP($ip)
    {
        // Check against known malicious IPs (could use a service)
        $suspiciousIPs = config('security.suspicious_ips', []);
        return in_array($ip, $suspiciousIPs);
    }

    /**
     * Check rate limiting
     *
     * @param  string  $ip
     * @param  string  $action
     * @return bool
     */
    protected function isRateLimited($ip, $action)
    {
        $key = "rate_limit:{$ip}:{$action}";
        $attempts = cache()->get($key, 0);
        $maxAttempts = config('security.max_attempts', 5);

        if ($attempts >= $maxAttempts) {
            return true;
        }

        cache()->increment($key);
        cache()->expire($key, 3600); // 1 hour

        return false;
    }

    /**
     * Generate secure transaction reference
     *
     * @param  string  $prefix
     * @return string
     */
    public function generateTransactionReference($prefix = 'TXN')
    {
        return $prefix . '-' . strtoupper(Str::random(12)) . '-' . time();
    }

    /**
     * Encrypt sensitive data
     *
     * @param  string  $data
     * @return string
     */
    public function encryptData($data)
    {
        return encrypt($data);
    }

    /**
     * Decrypt sensitive data
     *
     * @param  string  $encryptedData
     * @return string
     */
    public function decryptData($encryptedData)
    {
        return decrypt($encryptedData);
    }
}