<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class TwoFactorAuthController extends Controller
{
    /**
     * Show the 2FA verification form.
     */
    public function show()
    {
        return view('auth.two-factor.verify');
    }

    /**
     * Verify the 2FA code.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();

        if (!$user->two_factor_secret) {
            return redirect()->route('dashboard')
                ->with('error', 'Two-factor authentication is not enabled.');
        }

        // Verify the code against the stored secret
        $valid = $this->verifyCode($request->code, $user->two_factor_secret);

        if ($valid) {
            session()->put('2fa_verified', true);
            session()->put('2fa_verified_at', now());
            
            return redirect()->route('dashboard')
                ->with('success', 'Two-factor authentication verified successfully.');
        }

        return back()->withErrors(['code' => 'Invalid verification code. Please try again.']);
    }

    /**
     * Resend the 2FA code.
     */
    public function resend(Request $request)
    {
        $user = Auth::user();

        if (!$user->two_factor_secret) {
            return back()->with('error', 'Two-factor authentication is not enabled.');
        }

        // Generate and send new code
        $code = $this->generateCode();
        $user->update(['two_factor_secret' => Hash::make($code)]);

        try {
            \Mail::raw("Your two-factor authentication code is: {$code}", function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Two-Factor Authentication Code');
            });
        } catch (\Exception $e) {
            Log::error('Failed to send 2FA code: ' . $e->getMessage());
        }

        return back()->with('success', 'A new verification code has been sent to your email.');
    }

    /**
     * Show 2FA setup form.
     */
    public function setup()
    {
        $user = Auth::user();
        
        if ($user->two_factor_enabled) {
            return redirect()->route('dashboard')
                ->with('info', 'Two-factor authentication is already enabled.');
        }

        $secret = $this->generateSecret();
        $qrCodeUrl = $this->getQRCodeUrl($user->email, $secret);

        return view('auth.two-factor.setup', compact('secret', 'qrCodeUrl'));
    }

    /**
     * Enable 2FA.
     */
    public function enable(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
            'secret' => 'required|string'
        ]);

        $user = Auth::user();

        $valid = $this->verifyCode($request->code, $request->secret);

        if (!$valid) {
            return back()->withErrors(['code' => 'Invalid verification code. Please try again.']);
        }

        $user->update([
            'two_factor_enabled' => true,
            'two_factor_secret' => encrypt($request->secret),
            'two_factor_confirmed_at' => now(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Two-factor authentication has been enabled successfully.');
    }

    /**
     * Disable 2FA.
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|string'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Invalid password.']);
        }

        $user->update([
            'two_factor_enabled' => false,
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);

        session()->forget('2fa_verified');

        return redirect()->route('dashboard')
            ->with('success', 'Two-factor authentication has been disabled.');
    }

    /**
     * Verify the 2FA code.
     */
    protected function verifyCode($code, $secret)
    {
        // Simple TOTP-like verification
        // In production, use a proper library like 'pragmarx/google2fa'
        $validCodes = [
            $this->generateTOTP($secret, 0),
            $this->generateTOTP($secret, -1),
            $this->generateTOTP($secret, 1),
        ];

        return in_array($code, $validCodes);
    }

    /**
     * Generate a TOTP code.
     */
    protected function generateTOTP($secret, $offset = 0)
    {
        $counter = floor(time() / 30) + $offset;
        $hash = hash_hmac('sha1', pack('N*', 0, $counter), $secret, true);
        $offset = ord($hash[19]) & 0xf;
        $code = (
            ((ord($hash[$offset]) & 0x7f) << 24) |
            ((ord($hash[$offset + 1]) & 0xff) << 16) |
            ((ord($hash[$offset + 2]) & 0xff) << 8) |
            (ord($hash[$offset + 3]) & 0xff)
        ) % 1000000;

        return str_pad($code, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Generate a random secret.
     */
    protected function generateSecret()
    {
        return Str::random(16);
    }

    /**
     * Generate a random code.
     */
    protected function generateCode()
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Get QR code URL for authenticator app.
     */
    protected function getQRCodeUrl($email, $secret)
    {
        $issuer = config('app.name');
        return "otpauth://totp/{$issuer}:{$email}?secret={$secret}&issuer={$issuer}";
    }
}

