<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/// Broadcast notifications shown in the customer app. The `notifications`
/// table is broadcast-style (is_display_to_all); there is no per-member read
/// ledger wired yet, so everything is returned as a simple feed.
class NotificationController extends Controller
{
    /// GET /api/v1/me/notifications
    public function index(): JsonResponse
    {
        $rows = DB::table('notifications')
            ->where('is_status', true)     // published
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->orderByDesc('id')
            ->get(['id', 'notification_title', 'notification_desc', 'notification_text', 'notification_image', 'created_at']);

        return response()->json([
            'data' => $rows->map(fn($n) => [
                'id'         => $n->id,
                'title'      => $n->notification_title,
                'body'       => strip_tags((string) ($n->notification_desc ?? $n->notification_text)),
                'image'      => $n->notification_image,
                'created_at' => $n->created_at,
            ]),
            'unread_count' => $rows->count(),
        ]);
    }
}
