<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromotionsController extends Controller
{
    // ── Sliders ────────────────────────────────────────────────

    public function sliders(): JsonResponse
    {
        $rows = DB::table('sliders')
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json(['data' => $rows]);
    }

    public function storeSlider(Request $request): JsonResponse
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'valid_until' => 'nullable|string|max:100',
            'is_status'   => 'boolean',
        ]);

        $id = DB::table('sliders')->insertGetId([
            'slider_name'        => $request->name,
            'slider_desc'        => '',
            'slider_description' => $request->description ?? '',
            'slider_image'       => '',
            'slider_valid_until' => $request->valid_until ?? '',
            'is_status'          => $request->boolean('is_status', true),
            'is_active'          => true,
            'is_deleted'         => false,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        return response()->json(['message' => 'Slider created.', 'data' => DB::table('sliders')->find($id)], 201);
    }

    public function updateSlider(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'name'        => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'valid_until' => 'nullable|string|max:100',
            'is_status'   => 'sometimes|boolean',
        ]);

        $fill = array_filter([
            'slider_name'        => $request->name,
            'slider_description' => $request->description,
            'slider_valid_until' => $request->valid_until,
            'is_status'          => $request->has('is_status') ? (int) $request->boolean('is_status') : null,
            'updated_at'         => now(),
        ], fn($v) => $v !== null);

        DB::table('sliders')->where('id', $id)->update($fill);

        return response()->json(['message' => 'Slider updated.', 'data' => DB::table('sliders')->find($id)]);
    }

    public function destroySlider(int $id): JsonResponse
    {
        DB::table('sliders')->where('id', $id)->update(['is_deleted' => true, 'updated_at' => now()]);
        return response()->json(['message' => 'Slider removed.']);
    }

    public function uploadSlider(Request $request, int $id): JsonResponse
    {
        $request->validate(['image' => 'required|image|max:4096']);

        $path = $request->file('image')->store("sliders/{$id}", 'public');
        DB::table('sliders')->where('id', $id)->update(['slider_image' => "/storage/{$path}", 'updated_at' => now()]);

        return response()->json(['message' => 'Image uploaded.', 'image' => "/storage/{$path}"]);
    }

    // ── Email blasts ────────────────────────────────────────────

    public function emailBlasts(): JsonResponse
    {
        $rows = DB::table('email_blasts')
            ->where('is_deleted', false)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json(['data' => $rows]);
    }

    public function storeEmailBlast(Request $request): JsonResponse
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $id = DB::table('email_blasts')->insertGetId([
            'email_title' => $request->title,
            'email_desc'  => $request->description ?? '',
            'email_image' => '',
            'is_active'   => $request->boolean('is_active', true),
            'is_deleted'  => false,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return response()->json(['message' => 'Email blast created.', 'data' => DB::table('email_blasts')->find($id)], 201);
    }

    public function updateEmailBlast(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'is_active'   => 'sometimes|boolean',
        ]);

        $fill = array_filter([
            'email_title' => $request->title,
            'email_desc'  => $request->description,
            'is_active'   => $request->has('is_active') ? (int) $request->boolean('is_active') : null,
            'updated_at'  => now(),
        ], fn($v) => $v !== null);

        DB::table('email_blasts')->where('id', $id)->update($fill);

        return response()->json(['message' => 'Email blast updated.', 'data' => DB::table('email_blasts')->find($id)]);
    }

    public function destroyEmailBlast(int $id): JsonResponse
    {
        DB::table('email_blasts')->where('id', $id)->update(['is_deleted' => true, 'updated_at' => now()]);
        return response()->json(['message' => 'Email blast removed.']);
    }
}
