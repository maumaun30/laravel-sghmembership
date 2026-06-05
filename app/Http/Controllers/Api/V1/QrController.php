<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Firebase\JWT\JWT;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QrController extends Controller
{
    // QR token is valid for 60 seconds — short enough to prevent replay attacks
    private const TTL_SECONDS = 60;

    public function token(Request $request): JsonResponse
    {
        $member = $request->user();

        $now = time();

        $payload = [
            'member_id'  => $member->id,
            'account_no' => $member->account_no,
            'iat'        => $now,
            'exp'        => $now + self::TTL_SECONDS,
        ];

        $token = JWT::encode($payload, env('APP_KEY'), 'HS256');

        return response()->json([
            'data' => [
                'token'      => $token,
                'expires_in' => self::TTL_SECONDS,
            ],
        ]);
    }
}
