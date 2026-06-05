<?php

namespace App\Services;

use App\Contracts\SmsServiceInterface;
use Illuminate\Support\Facades\Log;

// TODO: Replace with real provider (Semaphore, Twilio, etc.) before go-live.
class StubSmsService implements SmsServiceInterface
{
    public function send(string $phone, string $message): bool
    {
        Log::channel('single')->info('[SMS STUB]', [
            'to'      => $phone,
            'message' => $message,
        ]);

        return true;
    }
}
