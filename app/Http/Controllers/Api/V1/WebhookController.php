<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Members;
use App\Models\Memberspromo;
use Carbon\Carbon;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->input('payload');

        if (! $payload) {
            return response()->json(['error' => 'No payload found'], 400);
        }

        try {
            $decoded = JWT::decode($payload, new Key(env('ALT_PAY_SECRET_KEY'), 'HS256'));
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid payload', 'message' => $e->getMessage()], 400);
        }

        if (($decoded->data->result->status_code ?? null) !== 'OK.00.00') {
            return response()->json(['error' => 'Transaction unsuccessful'], 400);
        }

        $paymentFor       = $decoded->data->payment->other_references[1];
        $memberPromoId    = $decoded->data->payment->other_references[0];

        if ($paymentFor !== 'membership') {
            // Future: handle booking payments here
            return response()->json(['message' => 'Unhandled payment type'], 200);
        }

        $memberPromo = Memberspromo::select(
            'members_promo.id',
            'members_promo.member_id',
            'members_promo.member_duration_id',
            'durations.duration'
        )
        ->join('durations', 'members_promo.member_duration_id', '=', 'durations.id')
        ->where('members_promo.id', $memberPromoId)
        ->firstOrFail();

        Memberspromo::where('id', $memberPromoId)->update([
            'membership_status_id' => 1,
            'date_reg'             => now()->toDateString(),
            'date_exp'             => Carbon::now()
                                        ->add(\Carbon\CarbonInterval::createFromDateString($memberPromo->duration))
                                        ->toDateString(),
            'is_paid'              => true,
            'payment_date'         => Carbon::now(),
        ]);

        Members::where('id', $memberPromo->member_id)->update([
            'member_status_id' => 8,
        ]);

        return response()->json(['message' => 'Payment processed.']);
    }
}
