<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendOtpRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Models\Otp;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    /**
     * Send OTP to email
     */
    public function send(SendOtpRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $email = $validated['email'];
        $nik = $validated['nik'] ?? null;

        // Check if this is a testing mode (Google Play testing)
        $isTestingMode = $nik === '0000000000000000';

        // Invalidate previous OTPs for this email (optional but recommended)
        Otp::where('email', $email)
            ->whereNull('verified_at')
            ->where('expires_at', '>', Carbon::now())
            ->delete();

        // Generate OTP code (use fixed code for testing mode)
        $otpCode = $isTestingMode ? '034765' : Otp::generateCode();

        // Create new OTP record
        $otp = Otp::create([
            'email' => $email,
            'otp_code' => $otpCode,
            'expires_at' => Carbon::now()->addMinutes(10), // OTP valid for 10 minutes
        ]);

        // Send OTP via email (skip for testing mode)
        if (!$isTestingMode) {
            try {
                Mail::raw(
                    "Your OTP code is: {$otpCode}\n\nThis code will expire in 10 minutes.",
                    function ($message) use ($email) {
                        $message->to($email)
                            ->subject('Your OTP Code');
                    }
                );
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send OTP email',
                    'error' => $e->getMessage(),
                ], 500);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully',
            'data' => [
                'email' => $email,
                'expires_at' => $otp->expires_at->toIso8601String(),
            ],
        ], 200);
    }

    /**
     * Verify OTP code
     */
    public function verify(VerifyOtpRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $email = $validated['email'];
        $otpCode = $validated['otp_code'];

        // Find the most recent unverified OTP for this email
        $otp = Otp::where('email', $email)
            ->where('otp_code', $otpCode)
            ->whereNull('verified_at')
            ->orderBy('created_at', 'desc')
            ->first();

        // Check if OTP exists
        if (!$otp) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP code',
            ], 400);
        }

        // Check if OTP is expired
        if ($otp->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'OTP code has expired',
            ], 400);
        }

        // Mark OTP as verified
        $otp->markAsVerified();

        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully',
            'data' => [
                'email' => $email,
                'verified_at' => $otp->verified_at->toIso8601String(),
            ],
        ], 200);
    }
}
