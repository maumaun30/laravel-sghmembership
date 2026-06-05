<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\ListsOfPrivileges;
use App\Models\Promos;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MembershipCardController extends Controller
{
    public function durations(): JsonResponse
    {
        $rows = DB::table('durations')->where('is_active', true)->where('is_deleted', false)
            ->orderBy('id')->get(['id', 'duration']);
        return response()->json(['data' => $rows]);
    }

    public function index(): JsonResponse
    {
        $issuedCounts = DB::table('members_promo')
            ->selectRaw('promo_id, COUNT(*) as issued, SUM(is_expired) as expired')
            ->where('is_paid', true)
            ->groupBy('promo_id')
            ->pluck('issued', 'promo_id')
            ->toArray();

        $expiredCounts = DB::table('members_promo')
            ->selectRaw('promo_id, SUM(is_expired) as expired')
            ->where('is_paid', true)
            ->groupBy('promo_id')
            ->pluck('expired', 'promo_id')
            ->toArray();

        $cards = Promos::active()
            ->with(['duration:id,duration', 'cardpoints'])
            ->orderBy('promo_amount', 'asc')
            ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id'])
            ->map(fn($c) => array_merge($c->toArray(), [
                'issued'  => $issuedCounts[$c->id]  ?? 0,
                'expired' => $expiredCounts[$c->id] ?? 0,
            ]));

        return response()->json(['data' => $cards]);
    }

    public function show(int $id): JsonResponse
    {
        $card = Promos::with(['duration:id,duration', 'cardpoints'])
            ->where('id', $id)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->firstOrFail();

        $privileges = ListsOfPrivileges::with(['typeOfPrivilege:id,type_of_privilege', 'coverImage'])
            ->where('promo_id', $id)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->orderBy('top_id')
            ->get();

        return response()->json(['data' => array_merge($card->toArray(), ['privileges' => $privileges])]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:promos,promo_code',
            'amount'      => 'required|numeric|min:0',
            'duration_id' => 'required|integer',
            'is_active'   => 'boolean',
        ]);

        $card = Promos::create([
            'promo_code'   => strtoupper($request->name),
            'promo_amount' => $request->amount,
            'duration_id'  => $request->duration_id,
            'is_status'    => $request->input('is_active', true),
            'promo_image'  => 'assets/images/default/default-card.png',
        ]);

        return response()->json(['message' => 'Card created.', 'data' => $card], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $card = Promos::where('id', $id)->where('is_active', true)->where('is_deleted', false)->firstOrFail();

        $request->validate([
            'name'        => 'sometimes|string|max:100',
            'amount'      => 'sometimes|numeric|min:0',
            'duration_id' => 'sometimes|integer',
            'is_active'   => 'sometimes|boolean',
        ]);

        $card->fill(array_filter([
            'promo_code'   => $request->name ? strtoupper($request->name) : null,
            'promo_amount' => $request->amount,
            'duration_id'  => $request->duration_id,
            'is_status'    => $request->is_active,
        ], fn($v) => $v !== null))->save();

        return response()->json(['message' => 'Card updated.', 'data' => $card->fresh()]);
    }

    public function destroy(int $id): JsonResponse
    {
        Promos::where('id', $id)->update(['is_deleted' => true]);
        return response()->json(['message' => 'Card deleted.']);
    }

    public function upload(Request $request, int $id): JsonResponse
    {
        $request->validate(['image' => 'required|image|max:4096']);

        $card = Promos::findOrFail($id);
        $path = $request->file('image')->store("cards/{$id}", 'public');

        $card->update(['promo_image' => "/storage/{$path}"]);

        return response()->json(['message' => 'Artwork uploaded.', 'image' => "/storage/{$path}"]);
    }
}
