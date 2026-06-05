<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/// Customer-facing promotions feed, backed by the `sliders` table.
class PromotionController extends Controller
{
    /// GET /api/v1/promotions/feed — published slider banners.
    public function feed(): JsonResponse
    {
        $rows = DB::table('sliders')
            ->where('is_status', true)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->orderByDesc('id')
            ->get(['id', 'slider_name', 'slider_description', 'slider_image', 'slider_valid_until']);

        return response()->json([
            'data' => $rows->map(fn($s) => $this->transform($s)),
        ]);
    }

    /// GET /api/v1/promotions/{id}
    public function show(int $id): JsonResponse
    {
        $s = DB::table('sliders')
            ->where('id', $id)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->first(['id', 'slider_name', 'slider_description', 'slider_image', 'slider_valid_until']);

        abort_if(! $s, 404, 'Promotion not found.');

        return response()->json(['data' => $this->transform($s, full: true)]);
    }

    private function transform($s, bool $full = false): array
    {
        $desc = strip_tags((string) $s->slider_description);
        $desc = trim(preg_replace('/\s+/', ' ', $desc));

        return [
            'id'          => $s->id,
            'title'       => $s->slider_name,
            'image'       => $s->slider_image,
            'valid_until' => $s->slider_valid_until,
            'description' => $full ? $desc : \Illuminate\Support\Str::limit($desc, 140),
        ];
    }
}
