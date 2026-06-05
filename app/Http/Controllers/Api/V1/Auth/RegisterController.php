<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Helper\MyHelper;
use App\Http\Controllers\Controller;
use App\Models\Members;
use App\Services\MemberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function __construct(private MemberService $memberService) {}

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'email'         => 'required|email|max:150',
            'phone'         => 'required|string|max:20',
            'birthdate'     => 'nullable|date',
            'country_id'    => 'required|integer',
            'province_id'   => 'required|integer',
            'city_id'       => 'required|integer',
            'address'       => 'required|string|max:255',
            'zip_code'      => 'required|string|max:10',
            'card_id'       => 'required|integer',
            'referral_code' => 'nullable|string|max:50',
        ]);

        DB::beginTransaction();
        try {
            $pass = MyHelper::getRandomString(6);

            $member = Members::create([
                'member_username'      => str_replace(' ', '', strtoupper($request->first_name . $request->last_name)),
                'password'             => bcrypt($pass),
                'member_password'      => $pass,
                'member_fname'         => $request->first_name,
                'member_mname'         => '',
                'member_lname'         => $request->last_name,
                'member_email'         => $request->email,
                'member_contactno'     => $request->phone,
                'country_id'           => $request->country_id,
                'province_id'          => $request->province_id,
                'city_id'              => $request->city_id,
                'member_address'       => $request->address,
                'zip_code'             => $request->zip_code,
                'member_photo'         => 'assets/images/default/default-user.png',
                'member_status_id'     => 3, // pending (mobile signup)
                'added_by_referral_id' => 34,
            ]);

            $encryptedMemberPromoId = $this->memberService->assignPromoToMember($member->id, $request->card_id);

            DB::commit();

            return response()->json([
                'message'        => 'Registration successful. Please complete payment.',
                'member_promo_id' => $encryptedMemberPromoId,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Registration failed.', 'error' => $e->getMessage()], 500);
        }
    }
}
