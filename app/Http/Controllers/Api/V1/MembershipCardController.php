<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ListsOfPrivileges;
use App\Models\Promos;
use Illuminate\Http\JsonResponse;

class MembershipCardController extends Controller
{
    public function index(): JsonResponse
    {
        $cards = Promos::active()
            ->where('is_status', true)
            ->with([
                'duration:id,duration',
                'cardpoints' => fn($q) => $q->select('id', 'promo_id', 'description', 'points', 'amount'),
            ])
            ->orderBy('promo_amount', 'asc')
            ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'duration_id']);

        return response()->json([
            'data' => $cards->map(fn($card) => [
                'id'             => $card->id,
                'name'           => $card->promo_code,
                'price'          => $card->promo_amount,
                'image'          => $card->promo_image,
                'duration'       => optional($card->duration)->duration,
                'points_config'  => $card->cardpoints->map(fn($p) => [
                    'description' => $p->description,
                    'points'      => $p->points,
                    'per_amount'  => $p->amount,
                ]),
            ]),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $privileges = ListsOfPrivileges::with(['typeOfPrivilege:id,type_of_privilege', 'coverImage'])
            ->where('promo_id', $id)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->orderBy('top_id', 'asc')
            ->get(['id', 'promo_id', 'top_id', 'privilege_name', 'lop_description', 'is_once_used', 'number_of_usage']);

        return response()->json([
            'data' => $privileges->map(fn($p) => [
                'id'              => $p->id,
                'name'            => $p->privilege_name,
                'description'     => $p->lop_description,
                'type'            => optional($p->typeOfPrivilege)->type_of_privilege,
                'is_once_used'    => (bool) $p->is_once_used,
                'number_of_usage' => $p->number_of_usage,
                'cover_image'     => optional($p->coverImage)->privilege_photo,
            ]),
        ]);
    }
}
