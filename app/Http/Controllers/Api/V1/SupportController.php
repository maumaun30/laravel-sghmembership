<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class SupportController extends Controller
{
    /// GET /api/v1/support/faqs
    public function faqs(): JsonResponse
    {
        $rows = DB::table('faqs')
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->orderBy('id')
            ->get(['id', 'question', 'answer']);

        return response()->json([
            'data' => $rows->map(fn($f) => [
                'id'       => $f->id,
                'question' => $f->question,
                'answer'   => strip_tags((string) $f->answer),
            ]),
        ]);
    }
}
