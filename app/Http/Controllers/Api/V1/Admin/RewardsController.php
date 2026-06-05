<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rewards;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RewardsController extends Controller
{
    public function index(): JsonResponse
    {
        $rewards = Rewards::where('is_deleted', false)
            ->withCount(['redemptions as redemption_count'])
            ->orderBy('total_points')
            ->get();

        $settings = DB::table('settings')->first();

        return response()->json([
            'data'     => $rewards,
            'settings' => ['points_per_spend' => $settings?->every_spent ?? 100],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'reward'       => 'required|string|max:255',
            'total_points' => 'required|integer|min:1',
            'is_employee'  => 'boolean',
        ]);

        $reward = Rewards::create([
            'reward'       => $request->reward,
            'total_points' => $request->total_points,
            'is_employee'  => $request->boolean('is_employee', true),
            'is_active'    => true,
        ]);

        return response()->json(['message' => 'Reward created.', 'data' => $reward], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $reward = Rewards::findOrFail($id);

        $request->validate([
            'reward'       => 'sometimes|string|max:255',
            'total_points' => 'sometimes|integer|min:1',
            'is_active'    => 'sometimes|boolean',
            'is_employee'  => 'sometimes|boolean',
        ]);

        $reward->fill(array_filter([
            'reward'       => $request->reward,
            'total_points' => $request->total_points,
            'is_active'    => $request->has('is_active') ? $request->boolean('is_active') : null,
            'is_employee'  => $request->has('is_employee') ? $request->boolean('is_employee') : null,
        ], fn($v) => $v !== null))->save();

        return response()->json(['message' => 'Reward updated.', 'data' => $reward->fresh()]);
    }

    public function destroy(int $id): JsonResponse
    {
        Rewards::where('id', $id)->update(['is_deleted' => true]);
        return response()->json(['message' => 'Reward removed.']);
    }

    public function updateSettings(Request $request): JsonResponse
    {
        $request->validate(['points_per_spend' => 'required|integer|min:1']);
        DB::table('settings')->update(['every_spent' => $request->points_per_spend]);
        return response()->json(['message' => 'Settings saved.']);
    }
}
