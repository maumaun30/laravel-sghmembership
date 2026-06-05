<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // The users table uses user_email, not email
        if (! Auth::guard('web')->attempt(['user_email' => $request->email, 'password' => $request->password])) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        $user = Auth::guard('web')->user();

        $this->writeLoginLog($request, $user);

        $token = $user->createToken('web-portal')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'    => $user->id,
                'name'  => trim("{$user->user_fname} {$user->user_lname}"),
                'email' => $user->user_email,
                'role'  => optional($user->roles->first())->name,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out.']);
    }

    private function writeLoginLog(Request $request, User $user): void
    {
        Logs::create([
            'user_id'      => $user->id,
            'date_created' => now(),
            'logs'         => "{$user->user_fname} {$user->user_lname} logged-in via API",
            'content_logs' => 'Logged-In via API<br>IP Address: ' . $request->getClientIp()
                              . '<br>Browser: ' . $request->header('User-Agent'),
        ]);
    }
}
