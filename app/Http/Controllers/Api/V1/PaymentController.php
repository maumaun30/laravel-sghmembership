<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Memberspromo;
use App\Models\Promos;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function options(): JsonResponse
    {
        $data = $this->altPayRequest('GET', '/options', []);

        if (! $data) {
            return response()->json(['message' => 'Could not fetch payment options.'], 502);
        }

        return response()->json(['data' => $data]);
    }

    public function checkout(Request $request): JsonResponse
    {
        $request->validate([
            'member_promo_id' => 'required|string',
            'payment_option'  => 'required|string',
        ]);

        try {
            $memberPromoId = Crypt::decrypt($request->member_promo_id);
        } catch (\Exception) {
            return response()->json(['message' => 'Invalid payment reference.'], 422);
        }

        $memberPromo = Memberspromo::findOrFail($memberPromoId);

        $member = DB::table('members as a')
            ->select('a.*', 'b.name as country_name', 'b.iso2 as country_code',
                     'c.name as province_name', 'd.name as city_name')
            ->leftJoin('countries as b', 'a.country_id', '=', 'b.id')
            ->leftJoin('states as c',   'a.province_id', '=', 'c.id')
            ->leftJoin('cities as d',   'a.city_id',     '=', 'd.id')
            ->where('a.id', $memberPromo->member_id)
            ->first();

        $promo = Promos::findOrFail($memberPromo->promo_id);

        $merchantReferenceId = $this->generateUniqueMerchantReferenceId();

        $payloadData = [
            'data' => [
                'customer' => [
                    'first_name' => $member->member_fname,
                    'last_name'  => $member->member_lname,
                    'billing_address' => [
                        'line1'                  => $member->member_address,
                        'line2'                  => '',
                        'city_municipality'      => $member->city_name,
                        'zip'                    => $member->zip_code,
                        'state_province_region'  => $member->province_name,
                        'country_code'           => $member->country_code,
                    ],
                    'shipping_address' => [
                        'line1'                  => $member->member_address,
                        'line2'                  => '',
                        'city_municipality'      => $member->city_name,
                        'zip'                    => $member->zip_code,
                        'state_province_region'  => $member->province_name,
                        'country_code'           => $member->country_code,
                    ],
                    'contact' => [
                        'email'  => $member->member_email,
                        'mobile' => $member->member_contactno,
                    ],
                ],
                'payment' => [
                    'description'           => 'Payment for ' . $promo->promo_code,
                    'amount'                => $memberPromo->member_promo_amount,
                    'currency'              => 'PHP',
                    'option'                => $request->payment_option,
                    'merchant_reference_id' => $merchantReferenceId,
                    'other_references'      => [$memberPromoId, 'membership'],
                ],
                'route' => [
                    'callback_url' => url('/') . '/success-payment?m=' . $request->member_promo_id,
                    'notify_user'  => true,
                ],
                'time_offset' => '+08:00',
            ],
        ];

        $jwt = JWT::encode($payloadData, env('ALT_PAY_SECRET_KEY'), 'HS256');

        $response = $this->altPayRequest('POST', '/checkout', ['payload' => $jwt]);

        if (! $response || ($response['status'] ?? null) !== 200) {
            return response()->json([
                'message' => 'Payment gateway error.',
                'details' => $response['messages'] ?? null,
            ], 502);
        }

        Memberspromo::where('id', $memberPromoId)->update([
            'payment_method'           => $request->payment_option,
            'merchant_reference_id'    => $merchantReferenceId,
            'transaction_reference_id' => $response['data']['transaction_id'],
        ]);

        return response()->json([
            'transaction_id'      => $response['data']['transaction_id'],
            'merchant_reference'  => $merchantReferenceId,
            'gateway_response'    => $response['data'],
        ]);
    }

    public function status(string $memberPromoId): JsonResponse
    {
        try {
            $id = Crypt::decrypt($memberPromoId);
        } catch (\Exception) {
            return response()->json(['message' => 'Invalid payment reference.'], 422);
        }

        $memberPromo = Memberspromo::select('id', 'is_paid', 'membership_status_id', 'payment_date', 'payment_method')
            ->findOrFail($id);

        return response()->json([
            'data' => [
                'is_paid'    => (bool) $memberPromo->is_paid,
                'status'     => $memberPromo->membership_status_id,
                'paid_at'    => $memberPromo->payment_date,
                'method'     => $memberPromo->payment_method,
            ],
        ]);
    }

    private function generateUniqueMerchantReferenceId(int $length = 21): string
    {
        do {
            $code = strtoupper(Str::random($length));
        } while (Memberspromo::where('merchant_reference_id', $code)->exists());

        return $code;
    }

    private function altPayRequest(string $method, string $path, array $body): ?array
    {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => env('ALT_PAY_URL') . $path,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_POSTFIELDS     => json_encode($body),
            CURLOPT_HTTPHEADER     => [
                'Authorization: ' . env('ALT_PAY_BEARER_TOKEN'),
                'Content-Type: application/json',
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return $response ? json_decode($response, true) : null;
    }
}
