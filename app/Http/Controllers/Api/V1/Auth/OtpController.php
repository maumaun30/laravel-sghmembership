<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Contracts\SmsServiceInterface;
use App\Http\Controllers\Controller;
use App\Models\Members;
use App\Models\OtpCode;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class OtpController extends Controller
{
    public function __construct(private SmsServiceInterface $sms) {}

    public function request(Request $request): JsonResponse
    {
        $request->validate(['phone' => 'required|string|max:20']);

        $phone = $request->phone;
        $key   = 'otp-request:' . $phone;

        // Rate-limit: max 3 OTP requests per phone per minute
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'message' => "Too many attempts. Try again in {$seconds} seconds.",
            ], 429);
        }

        RateLimiter::hit($key, 60);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::create([
            'phone'      => $phone,
            'code'       => $code,
            'expires_at' => Carbon::now()->addSeconds(60),
        ]);

        $this->sms->send($phone, "Your verification code is: {$code}");

        return response()->json(['message' => 'OTP sent.']);
    }

    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required|string|max:20',
            'code'  => 'required|string|size:6',
        ]);

        $otp = OtpCode::where('phone', $request->phone)
            ->where('code', $request->code)
            ->latest()
            ->first();

        if (! $otp || ! $otp->isValid()) {
            return response()->json(['message' => 'Invalid or expired code.'], 422);
        }

        $otp->markUsed();

        $member = Members::where('member_contactno', $request->phone)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->first();

        if (! $member) {
            return response()->json(['message' => 'No member found for this phone number.'], 404);
        }

        $token = $member->createToken('mobile')->plainTextToken;

        return response()->json([
            'token'  => $token,
            'member' => [
                'id'         => $member->id,
                'name'       => trim("{$member->member_fname} {$member->member_lname}"),
                'phone'      => $member->member_contactno,
                'email'      => $member->member_email,
                'account_no' => $member->account_no,
            ],
        ]);
    }
}
